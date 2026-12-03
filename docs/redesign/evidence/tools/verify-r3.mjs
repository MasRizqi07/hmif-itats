/**
 * Usage (from repository root hmif-itats, with Playwright cached offline in npm npx cache and local PHP server running in production-fresh state):
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/verify-r3.mjs
 * Requires ad-hoc Playwright package (never add Playwright to package.json).
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('D:\\Pacoel_SystemVault\\DevCaches\\npm-cache\\_npx\\e41f203b7505f1fb\\node_modules\\playwright');

const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';
const EVIDENCE_DIR = path.resolve('d:/MY CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3');
const TMP_PNG_DIR = path.join(EVIDENCE_DIR, '_tmp_png');

fs.mkdirSync(TMP_PNG_DIR, { recursive: true });

async function launchBrowser() {
    try {
        return await chromium.launch({ headless: true });
    } catch {
        return await chromium.launch({
            headless: true,
            executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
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
    await page.waitForTimeout(300);
    await page.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
}

function attachListeners(page, consoleErrors, failedAssets, allowed404Paths = new Set()) {
    page.on('console', (msg) => {
        if (msg.type() === 'error') {
            const txt = msg.text();
            if (!txt.includes('status of 404') || !allowed404Paths.size) {
                consoleErrors.push(txt);
            }
        }
    });
    page.on('requestfailed', (req) => {
        consoleErrors.push(`REQ FAILED: ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
    });
    page.on('response', (res) => {
        const u = new URL(res.url());
        if (res.status() >= 400 && !u.pathname.endsWith('/favicon.ico') && !allowed404Paths.has(u.pathname)) {
            failedAssets.push(`${res.status()} ${res.url()}`);
        }
    });
}

async function captureCombo(browser, routePath, slug, width, theme, consoleErrors, failedAssets, expectedStatus = 200) {
    const allowed404 = expectedStatus === 404 ? new Set([routePath]) : new Set();
    const ctx = await browser.newContext({ viewport: { width, height: 800 }, colorScheme: theme });
    const page = await ctx.newPage();
    attachListeners(page, consoleErrors, failedAssets, allowed404);

    const response = await page.goto(`${BASE_URL}${routePath}`, { waitUntil: 'networkidle' });
    const status = response ? response.status() : 0;
    await prepareImagesAndScrollTop(page);

    const telemetry = await page.evaluate(() => {
        const title = document.title;
        const metaDesc = document.querySelector('meta[name="description"]')?.getAttribute('content') || '';
        const ogTitle = document.querySelector('meta[property="og:title"]')?.getAttribute('content') || '';
        const ogImage = document.querySelector('meta[property="og:image"]')?.getAttribute('content') || '';
        const canonical = document.querySelector('link[rel="canonical"]')?.getAttribute('href') || '';
        const hasNpm = /06\.20\d{2}/.test(document.documentElement.outerHTML);

        return {
            scrollWidth: document.documentElement.scrollWidth,
            innerWidth: window.innerWidth,
            overflow: document.documentElement.scrollWidth > window.innerWidth,
            title,
            titleLen: title.length,
            metaDescLen: metaDesc.length,
            hasOgTitle: ogTitle.length > 0,
            hasOgImage: ogImage.length > 0,
            hasCanonical: canonical.length > 0,
            hasNpm,
        };
    });

    await page.screenshot({ path: path.join(TMP_PNG_DIR, `${slug}-${width}-${theme}.png`), fullPage: true });
    await ctx.close();

    return { routePath, status, width, theme, ...telemetry };
}

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];
const results = [];

try {
    // All 6 combinations for /struktur and /kontak
    for (const [routePath, slug] of [['/struktur', 'struktur'], ['/kontak', 'kontak']]) {
        for (const width of [360, 768, 1280]) {
            for (const theme of ['light', 'dark']) {
                results.push(await captureCombo(browser, routePath, slug, width, theme, consoleErrors, failedAssets, 200));
            }
        }
    }

    // Standard 360 dark and 1280 light for all remaining inner pages + 404
    const innerPages = [
        ['/about', 'about', 200],
        ['/divisi', 'divisi', 200],
        ['/divisi/psdm', 'divisi-psdm', 200],
        ['/proker', 'proker', 200],
        ['/kegiatan', 'kegiatan', 200],
        ['/pengumuman', 'pengumuman', 200],
        ['/pemilu', 'pemilu', 200],
        ['/halaman-tidak-ditemukan-404', '404', 404],
    ];

    for (const [routePath, slug, expectedStatus] of innerPages) {
        results.push(await captureCombo(browser, routePath, slug, 360, 'dark', consoleErrors, failedAssets, expectedStatus));
        results.push(await captureCombo(browser, routePath, slug, 1280, 'light', consoleErrors, failedAssets, expectedStatus));
    }

    // Live browser check for /kontak server validation focus-first-error (AC-7.2)
    const kCtx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light' });
    const kPage = await kCtx.newPage();
    attachListeners(kPage, consoleErrors, failedAssets);
    await kPage.goto(`${BASE_URL}/kontak`, { waitUntil: 'networkidle' });
    await kPage.fill('#kontak-name', 'Budi Santoso');
    await kPage.fill('#kontak-email', 'budi@itats.ac.id');
    await kPage.fill('#kontak-subject', 'Hi'); // invalid: min:4
    await kPage.fill('#kontak-message', 'Pendek'); // invalid: min:10
    await kPage.click('form[data-focus-first-error] button[type="submit"]');
    await kPage.waitForLoadState('networkidle');
    await kPage.waitForTimeout(150);

    const kontakFocusResult = await kPage.evaluate(() => {
        const active = document.activeElement;
        const subjectError = document.getElementById('kontak-subject-error')?.textContent?.trim() || null;
        return {
            activeId: active?.id || null,
            activeAriaInvalid: active?.getAttribute('aria-invalid') || null,
            activeDescribedBy: active?.getAttribute('aria-describedby') || null,
            subjectError,
        };
    });
    console.log('KONTAK FOCUS FIRST ERROR CHECK:', JSON.stringify(kontakFocusResult));
    await kCtx.close();

    console.log('R3 PAGE TELEMETRY:', JSON.stringify(results));
    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));
} finally {
    await browser.close();
}
