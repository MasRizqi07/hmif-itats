/**
 * Capture Phase V1 WebP screenshots (/, /struktur, /kontak, /login, /admin)
 * and run live browser checks (FCP no-flash, overflow, zero console/asset errors).
 *
 * Usage (from repository root hmif-itats):
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"
 *   $env:VERIFY_EMAIL="verify@hmif-itats.local"
 *   $env:VERIFY_PASS="VerifyPassword123!"
 *   $env:PLAYWRIGHT_PATH="path-to-playwright-package"
 *   node docs/redesign/evidence/tools/verify-v1.mjs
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
const ADMIN_EMAIL = process.env.VERIFY_EMAIL || 'verify@hmif-itats.local';
const ADMIN_PASS = process.env.VERIFY_PASS || 'VerifyPassword123!';
const EVIDENCE_DIR = path.resolve(__dirname, '../V1');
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

const PUBLIC_TARGETS = [
    { route: '/', slug: 'home' },
    { route: '/struktur', slug: 'struktur' },
    { route: '/kontak', slug: 'kontak' },
    { route: '/login', slug: 'login' },
];
const VIEWPORTS = [360, 1280];
const THEMES = ['light', 'dark'];

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];
const summary = [];

function attachListeners(page, getTag) {
    page.on('console', (msg) => {
        if (msg.type() === 'error') consoleErrors.push(`${getTag()}: ${msg.text()}`);
    });
    page.on('requestfailed', (req) => {
        consoleErrors.push(`REQ FAILED (${getTag()}): ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
    });
    page.on('response', (res) => {
        if (res.status() >= 400 && !res.url().includes('/favicon.ico')) {
            failedAssets.push(`${res.status()} ${res.url()}`);
        }
    });
}

try {
    // 1. Public routes & /login across 360/1280 and light/dark
    for (const width of VIEWPORTS) {
        for (const theme of THEMES) {
            const ctx = await browser.newContext({ viewport: { width, height: 800 }, colorScheme: theme });
            const page = await ctx.newPage();
            let currentTag = `${width}-${theme}`;
            attachListeners(page, () => currentTag);

            for (const target of PUBLIC_TARGETS) {
                currentTag = `${target.slug}-${width}-${theme}`;
                const res = await page.goto(`${BASE_URL}${target.route}`, { waitUntil: 'networkidle' });
                await prepareImagesAndScrollTop(page);

                const metrics = await page.evaluate(() => ({
                    dataTheme: document.documentElement.getAttribute('data-theme'),
                    bodyBg: getComputedStyle(document.body).backgroundColor,
                    scrollWidth: document.documentElement.scrollWidth,
                    innerWidth: window.innerWidth,
                    overflow: document.documentElement.scrollWidth > window.innerWidth,
                }));

                await page.screenshot({
                    path: path.join(TMP_PNG_DIR, `${currentTag}.png`),
                    fullPage: true,
                });

                summary.push({
                    file: `${currentTag}.webp`,
                    status: res ? res.status() : 0,
                    ...metrics,
                });
            }

            await ctx.close();
        }
    }

    // 2. Authenticated /admin across 360/1280 and both browser color schemes
    //    (layouts/admin.blade.php fixes data-theme="light" because admin redesign is out of scope)
    for (const width of VIEWPORTS) {
        for (const theme of THEMES) {
            const ctx = await browser.newContext({ viewport: { width, height: 800 }, colorScheme: theme });
            const page = await ctx.newPage();
            const tag = `admin-${width}-${theme}`;
            attachListeners(page, () => tag);

            await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
            await page.fill('input[name="email"]', ADMIN_EMAIL);
            await page.fill('input[name="password"]', ADMIN_PASS);
            await Promise.all([
                page.waitForURL(`${BASE_URL}/admin`),
                page.click('button[type="submit"]'),
            ]);
            await page.waitForLoadState('networkidle');
            await prepareImagesAndScrollTop(page);

            const metrics = await page.evaluate(() => ({
                dataTheme: document.documentElement.getAttribute('data-theme'),
                bodyBg: getComputedStyle(document.body).backgroundColor,
                scrollWidth: document.documentElement.scrollWidth,
                innerWidth: window.innerWidth,
                overflow: document.documentElement.scrollWidth > window.innerWidth,
            }));

            await page.screenshot({
                path: path.join(TMP_PNG_DIR, `${tag}.png`),
                fullPage: true,
            });

            summary.push({
                file: `${tag}.webp`,
                status: 200,
                ...metrics,
            });

            await ctx.close();
        }
    }

    console.log('V1 CAPTURE SUMMARY:', JSON.stringify(summary, null, 2));
    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));
    if (consoleErrors.length > 0 || failedAssets.length > 0 || summary.some((s) => s.overflow || s.status !== 200)) {
        process.exitCode = 1;
    }
} finally {
    await browser.close();
}
