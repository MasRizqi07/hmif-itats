/**
 * Capture R3.1 verification PNGs (home & struktur at 360 light and 1280 dark)
 * against a local production-fresh server.
 *
 * Usage:
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/verify-r3-1.mjs
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('D:\\Pacoel_SystemVault\\DevCaches\\npm-cache\\_npx\\e41f203b7505f1fb\\node_modules\\playwright');

const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';
const EVIDENCE_DIR = path.resolve('d:/MY CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R3.1');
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

const TARGETS = [
    { route: '/', slug: 'home', width: 360, theme: 'light' },
    { route: '/', slug: 'home', width: 1280, theme: 'dark' },
    { route: '/struktur', slug: 'struktur', width: 360, theme: 'light' },
    { route: '/struktur', slug: 'struktur', width: 1280, theme: 'dark' },
];

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];
const summary = [];

try {
    for (const target of TARGETS) {
        const ctx = await browser.newContext({
            viewport: { width: target.width, height: 800 },
            colorScheme: target.theme,
        });
        const page = await ctx.newPage();

        page.on('console', (msg) => {
            if (msg.type() === 'error') consoleErrors.push(`${target.slug}-${target.width}-${target.theme}: ${msg.text()}`);
        });
        page.on('requestfailed', (req) => {
            consoleErrors.push(`REQ FAILED: ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
        });
        page.on('response', (res) => {
            if (res.status() >= 400 && !res.url().includes('/favicon.ico')) {
                failedAssets.push(`${res.status()} ${res.url()}`);
            }
        });

        const res = await page.goto(`${BASE_URL}${target.route}`, { waitUntil: 'networkidle' });
        await prepareImagesAndScrollTop(page);

        const metrics = await page.evaluate(() => ({
            scrollWidth: document.documentElement.scrollWidth,
            innerWidth: window.innerWidth,
            overflow: document.documentElement.scrollWidth > window.innerWidth,
            hasDivCode: /DIV-\d+/.test(document.body.innerText),
            hasEyebrowSlash: /\b0[1-9]\s*\/\//.test(document.body.innerText),
            heroPrimaryCta: document.querySelector('main section a[href]')?.textContent?.replace(/\s+/g, ' ').trim() || null,
        }));

        await page.screenshot({
            path: path.join(TMP_PNG_DIR, `${target.slug}-${target.width}-${target.theme}.png`),
            fullPage: true,
        });

        summary.push({
            file: `${target.slug}-${target.width}-${target.theme}.webp`,
            status: res ? res.status() : 0,
            ...metrics,
        });

        await ctx.close();
    }

    console.log('R3.1 CAPTURE SUMMARY:', JSON.stringify(summary, null, 2));
    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));
    if (consoleErrors.length > 0 || failedAssets.length > 0 || summary.some((s) => s.overflow || s.status !== 200 || s.hasDivCode || s.hasEyebrowSlash)) {
        process.exitCode = 1;
    }
} finally {
    await browser.close();
}
