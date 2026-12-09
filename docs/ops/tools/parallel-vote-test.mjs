#!/usr/bin/env node
/**
 * Ad-hoc E-Voting parallel submission test for HMIF ITATS Portal.
 *
 * Uses built-in Node.js 20+ fetch (zero npm dependencies; not added to package.json).
 * Follows the exact Laravel session + CSRF flow of ElectionController:
 *   1. Each virtual voter worker requests GET /pemilu/ballot/{token} to obtain its own
 *      session cookie and CSRF _token (or shares one session if --shared-session is set).
 *   2. All workers submit POST /pemilu/ballot/{token} simultaneously via Promise.all().
 *   3. Reports exact HTTP statuses, redirect destinations, and whether accepted === 1.
 *
 * IMPORTANT:
 *   - Route POST /pemilu/ballot/{token} has throttle:10,1 (max 10 req/min per IP).
 *     Keep --concurrency <= 10 (default 8) so requests reach DB::transaction + lockForUpdate()
 *     instead of being rejected by HTTP 429 rate limiting.
 *   - Running against local SQLite does NOT prove MySQL/MariaDB InnoDB locking because
 *     SQLite ignores SELECT ... FOR UPDATE (lockForUpdate()). Always re-run on staging
 *     MySQL/MariaDB before any live election.
 *
 * Usage:
 *   node docs/ops/tools/parallel-vote-test.mjs --base-url=http://127.0.0.1:8099 --token=<RAW_TOKEN> [--candidate-id=1] [--concurrency=8] [--shared-session]
 */

import process from 'node:process';

function parseArgs(argv) {
    const opts = {
        baseUrl: process.env.VOTE_TEST_BASE_URL || 'http://127.0.0.1:8000',
        token: process.env.VOTE_TEST_TOKEN || '',
        candidateId: process.env.VOTE_TEST_CANDIDATE_ID || '',
        concurrency: Number(process.env.VOTE_TEST_CONCURRENCY || 8),
        sharedSession: false,
    };

    for (const arg of argv.slice(2)) {
        if (arg === '--shared-session') {
            opts.sharedSession = true;
        } else if (arg === '--help' || arg === '-h') {
            opts.help = true;
        } else if (arg.startsWith('--base-url=')) {
            opts.baseUrl = arg.slice('--base-url='.length);
        } else if (arg.startsWith('--token=')) {
            opts.token = arg.slice('--token='.length);
        } else if (arg.startsWith('--candidate-id=')) {
            opts.candidateId = arg.slice('--candidate-id='.length);
        } else if (arg.startsWith('--concurrency=')) {
            opts.concurrency = Number(arg.slice('--concurrency='.length));
        } else {
            throw new Error(`Unknown argument: ${arg}`);
        }
    }

    return opts;
}

function extractCookieHeader(response) {
    const rawCookies = typeof response.headers.getSetCookie === 'function'
        ? response.headers.getSetCookie()
        : (response.headers.get('set-cookie') ? [response.headers.get('set-cookie')] : []);

    return rawCookies
        .map((line) => line.split(';')[0]?.trim())
        .filter(Boolean)
        .join('; ');
}

function extractCsrfToken(html) {
    const match = html.match(/<input[^>]*name=["']_token["'][^>]*value=["']([^"']+)["']/i)
        || html.match(/<input[^>]*value=["']([^"']+)["'][^>]*name=["']_token["']/i);
    return match ? match[1] : null;
}

function extractFirstCandidateId(html) {
    const match = html.match(/<input[^>]*name=["']candidate_id["'][^>]*value=["'](\d+)["']/i)
        || html.match(/<input[^>]*value=["'](\d+)["'][^>]*name=["']candidate_id["']/i);
    return match ? match[1] : null;
}

async function prepareWorkerSession(ballotUrl, requestedCandidateId) {
    const res = await fetch(ballotUrl, {
        method: 'GET',
        redirect: 'manual',
        headers: {
            Accept: 'text/html,application/xhtml+xml',
        },
    });

    if (res.status !== 200) {
        const location = res.headers.get('location') || '';
        throw new Error(`GET ${ballotUrl} returned HTTP ${res.status}${location ? ` (Location: ${location})` : ''}. Token may be invalid, expired, or already used.`);
    }

    const html = await res.text();
    const cookieHeader = extractCookieHeader(res);
    const csrfToken = extractCsrfToken(html);
    const candidateId = requestedCandidateId || extractFirstCandidateId(html);

    if (!cookieHeader) {
        throw new Error('No session Set-Cookie header returned from GET ballot page.');
    }
    if (!csrfToken) {
        throw new Error('Could not locate CSRF _token hidden input in ballot HTML.');
    }
    if (!candidateId) {
        throw new Error('Could not locate candidate_id radio input in ballot HTML. Pass --candidate-id=<id>.');
    }

    return { cookieHeader, csrfToken, candidateId };
}

async function castOnce(workerId, ballotUrl, baseUrl, session) {
    const body = new URLSearchParams({
        _token: session.csrfToken,
        candidate_id: String(session.candidateId),
    });

    const startedAt = Date.now();
    try {
        const res = await fetch(ballotUrl, {
            method: 'POST',
            redirect: 'manual',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                Accept: 'text/html,application/xhtml+xml',
                Cookie: session.cookieHeader,
                Origin: baseUrl,
                Referer: ballotUrl,
            },
            body: body.toString(),
        });

        const durationMs = Date.now() - startedAt;
        const location = res.headers.get('location') || '';
        let outcome = 'other';

        if (res.status === 302 && location.includes('/pemilu/receipt')) {
            outcome = 'accepted';
        } else if (res.status === 302 && location.includes('/pemilu')) {
            outcome = 'rejected_redirect';
        } else if (res.status === 429) {
            outcome = 'rate_limited';
        } else if (res.status === 419) {
            outcome = 'csrf_mismatch';
        } else if (res.status >= 500) {
            outcome = 'server_error';
        }

        return { workerId, status: res.status, location, outcome, durationMs };
    } catch (error) {
        return {
            workerId,
            status: 0,
            location: '',
            outcome: 'network_error',
            durationMs: Date.now() - startedAt,
            error: String(error?.message || error),
        };
    }
}

async function main() {
    const opts = parseArgs(process.argv);

    if (opts.help || !opts.token) {
        console.log('Usage: node docs/ops/tools/parallel-vote-test.mjs --base-url=<URL> --token=<RAW_TOKEN> [--candidate-id=<ID>] [--concurrency=8] [--shared-session]');
        process.exit(opts.help ? 0 : 2);
    }

    if (!Number.isInteger(opts.concurrency) || opts.concurrency < 2 || opts.concurrency > 50) {
        throw new Error('--concurrency must be an integer between 2 and 50 (recommended <= 10 due to throttle:10,1).');
    }

    const baseUrl = opts.baseUrl.replace(/\/+$/, '');
    const ballotUrl = `${baseUrl}/pemilu/ballot/${encodeURIComponent(opts.token)}`;

    const sessions = [];
    if (opts.sharedSession) {
        const shared = await prepareWorkerSession(ballotUrl, opts.candidateId);
        for (let i = 0; i < opts.concurrency; i++) {
            sessions.push(shared);
        }
    } else {
        for (let i = 0; i < opts.concurrency; i++) {
            sessions.push(await prepareWorkerSession(ballotUrl, opts.candidateId));
        }
    }

    const candidateId = sessions[0].candidateId;
    const t0 = Date.now();
    const responses = await Promise.all(
        sessions.map((session, idx) => castOnce(idx + 1, ballotUrl, baseUrl, session)),
    );
    const totalMs = Date.now() - t0;

    const counts = {
        accepted: responses.filter((r) => r.outcome === 'accepted').length,
        rejected_redirect: responses.filter((r) => r.outcome === 'rejected_redirect').length,
        rate_limited: responses.filter((r) => r.outcome === 'rate_limited').length,
        csrf_mismatch: responses.filter((r) => r.outcome === 'csrf_mismatch').length,
        server_error: responses.filter((r) => r.outcome === 'server_error').length,
        network_error: responses.filter((r) => r.outcome === 'network_error').length,
        other: responses.filter((r) => r.outcome === 'other').length,
    };

    const report = {
        baseUrl,
        mode: opts.sharedSession ? 'shared-session' : 'independent-sessions',
        concurrency: opts.concurrency,
        candidateId,
        totalMs,
        counts,
        passCriterionHttp: counts.accepted === 1 && counts.server_error === 0 && counts.network_error === 0 && counts.csrf_mismatch === 0,
        note: 'Verify in database that votes count increased by exactly +1, eligible_voters.has_voted = 1, and voter_tokens.used_at IS NOT NULL. SQLite ignores lockForUpdate(); production proof requires MySQL/MariaDB InnoDB.',
        responses,
    };

    console.log(JSON.stringify(report, null, 2));

    if (!report.passCriterionHttp) {
        process.exitCode = 1;
    }
}

main().catch((err) => {
    console.error('PARALLEL VOTE TEST ERROR:', err?.message || err);
    process.exit(1);
});
