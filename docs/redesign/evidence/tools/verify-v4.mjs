/**
 * Verify Phase V4 pages across both data states (production-fresh & post legacy:import),
 * checking horizontal overflow, console/asset errors, broken images, and capturing screenshots
 * at 360px, 768px, and 1280px across light & dark themes.
 *
 * Usage:
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"
 *   $env:VERIFY_STATE="fresh" # or "legacy"
 *   $env:PLAYWRIGHT_PATH="path-to-playwright"
 *   node docs/redesign/evidence/tools/verify-v4.mjs
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const playwrightPkg = process.env.PLAYWRIGHT_PATH || 'playwright';
const { chromium } = require(playwrightPkg);

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';
const STATE = process.env.VERIFY_STATE || 'legacy';
const EVIDENCE_DIR = path.resolve(__dirname, '../V4');
const TMP_PNG_DIR = path.join(EVIDENCE_DIR, '_tmp_png');

fs.mkdirSync(TMP_PNG_DIR, { recursive: true });

async function launchBrowser() {
    try {
        return await chromium.launch({ headless: true });
    } catch {
        return await chromium.launch({
            headless: true,
            executablePath: process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
        });
    }
}

async function prepareImagesAndScrollTop(page) {
    await page.evaluate(async () => {
        const imgs = Array.from(document.querySelectorAll('img'));
        for (const img of imgs) {
            img.loading = 'eager';
            img.scrollIntoView({ behavior: 'instant', block: 'center' });
        }
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
        await Promise.all(
            imgs.map(async (img) => {
                if (!(img.complete && img.naturalWidth > 0)) {
                    await new Promise((resolve) => {
                        img.addEventListener('load', resolve, { once: true });
                        img.addEventListener('error', resolve, { once: true });
                        setTimeout(resolve, 4000);
                    });
                }
                if (typeof img.decode === 'function') {
                    await img.decode().catch(() => {});
                }
            }),
        );
    });
    await page.evaluate(() => document.fonts?.ready);
    await page.waitForTimeout(250);
    await page.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
}

const ROUTES = STATE === 'fresh'
    ? [
        { slug: 'home-fresh', url: '/' },
        { slug: 'about-fresh', url: '/about' },
        { slug: 'struktur-fresh', url: '/struktur' },
        { slug: 'kegiatan-fresh', url: '/kegiatan' },
        { slug: 'pengumuman-fresh', url: '/pengumuman' },
        { slug: 'merchandise-fresh', url: '/merchandise' },
    ]
    : [
        { slug: 'home-legacy', url: '/' },
        { slug: 'about-legacy', url: '/about' },
        { slug: 'struktur-asakusa', url: '/struktur' },
        { slug: 'struktur-reboot', url: '/struktur?periode=2025/2026' },
        { slug: 'proker-reboot', url: '/proker?periode=2025/2026' },
        { slug: 'kegiatan-legacy', url: '/kegiatan' },
        { slug: 'pengumuman-legacy', url: '/pengumuman' },
        { slug: 'pengumuman-detail-legacy', url: '/pengumuman/debat-calon-ketua-hmif-itats-2026' },
        { slug: 'merchandise-legacy', url: '/merchandise' },
        { slug: 'kontak-legacy', url: '/kontak' },
    ];

const SHOTS = [
    { width: 360, theme: 'light' },
    { width: 768, theme: 'dark' },
    { width: 1280, theme: 'light' },
    { width: 1280, theme: 'dark' },
];

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];
const summary = [];

try {
    for (const shot of SHOTS) {
        const ctx = await browser.newContext({ viewport: { width: shot.width, height: 800 }, colorScheme: shot.theme });
        const page = await ctx.newPage();

        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(`${STATE}-${shot.width}-${shot.theme}: ${msg.text()}`);
        });
        page.on('requestfailed', (req) => {
            consoleErrors.push(`REQ FAILED (${STATE}-${shot.width}-${shot.theme}): ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
        });
        page.on('response', (res) => {
            if (res.status() >= 400 && !res.url().includes('/favicon.ico')) {
                failedAssets.push(`${res.status()} ${res.url()}`);
            }
        });

        for (const r of ROUTES) {
            const res = await page.goto(`${BASE_URL}${r.url}`, { waitUntil: 'networkidle' });
            await prepareImagesAndScrollTop(page);

            const metrics = await page.evaluate(() => ({
                scrollWidth: document.documentElement.scrollWidth,
                innerWidth: window.innerWidth,
                overflow: document.documentElement.scrollWidth > window.innerWidth,
                brokenImages: Array.from(document.querySelectorAll('img')).filter((img) => !(img.complete && img.naturalWidth > 0)).length,
            }));

            // Capture key screenshots keeping total WebP count curated (~18 shots per full dual run)
            const shouldShoot = (shot.width === 360 && shot.theme === 'light')
                || (shot.width === 1280 && shot.theme === 'light')
                || (shot.width === 1280 && shot.theme === 'dark' && (r.slug === 'home-legacy' || r.slug === 'about-legacy' || r.slug === 'struktur-reboot'))
                || (shot.width === 768 && shot.theme === 'dark' && (r.slug === 'home-legacy' || r.slug === 'kegiatan-legacy' || r.slug === 'pengumuman-legacy'));

            let fileName = null;
            if (shouldShoot) {
                fileName = `${r.slug}-${shot.width}-${shot.theme}`;
                await page.screenshot({
                    path: path.join(TMP_PNG_DIR, `${fileName}.png`),
                    fullPage: true,
                });
            }

            summary.push({
                route: r.url,
                width: shot.width,
                theme: shot.theme,
                status: res ? res.status() : 0,
                shot: fileName ? `${fileName}.webp` : null,
                ...metrics,
            });
        }

        await ctx.close();
    }

    console.log(`V4 (${STATE}) SUMMARY:`, JSON.stringify(summary, null, 2));
    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));

    if (consoleErrors.length > 0 || failedAssets.length > 0 || summary.some((s) => s.overflow || s.status !== 200 || s.brokenImages > 0)) {
        process.exitCode = 1;
    }
} finally {
    await browser.close();
}
