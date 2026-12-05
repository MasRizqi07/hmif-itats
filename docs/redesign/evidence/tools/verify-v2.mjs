/**
 * Verify Phase V2 components and interactive /_styleguide in local environment
 * (light/dark themes, 360/1280 viewports, x-tabs keyboard & click behavior).
 *
 * Usage:
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"
 *   $env:PLAYWRIGHT_PATH="path-to-playwright"
 *   node docs/redesign/evidence/tools/verify-v2.mjs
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
const EVIDENCE_DIR = path.resolve(__dirname, '../V2');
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

const VIEWPORTS = [360, 1280];
const THEMES = ['light', 'dark'];

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];
const summary = [];
let tabsInteractionResult = null;

try {
    for (const width of VIEWPORTS) {
        for (const theme of THEMES) {
            const ctx = await browser.newContext({ viewport: { width, height: 800 }, colorScheme: theme });
            const page = await ctx.newPage();
            const tag = `styleguide-${width}-${theme}`;

            page.on('console', (msg) => {
                if (msg.type() === 'error') consoleErrors.push(`${tag}: ${msg.text()}`);
            });
            page.on('requestfailed', (req) => {
                consoleErrors.push(`REQ FAILED (${tag}): ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
            });
            page.on('response', (res) => {
                if (res.status() >= 400 && !res.url().includes('/favicon.ico')) {
                    failedAssets.push(`${res.status()} ${res.url()}`);
                }
            });

            const res = await page.goto(`${BASE_URL}/_styleguide`, { waitUntil: 'networkidle' });
            await prepareImagesAndScrollTop(page);

            const metrics = await page.evaluate(() => ({
                dataTheme: document.documentElement.getAttribute('data-theme'),
                bodyBg: getComputedStyle(document.body).backgroundColor,
                scrollWidth: document.documentElement.scrollWidth,
                innerWidth: window.innerWidth,
                overflow: document.documentElement.scrollWidth > window.innerWidth,
                brokenImages: Array.from(document.querySelectorAll('img')).filter((img) => !(img.complete && img.naturalWidth > 0)).length,
            }));

            await page.screenshot({
                path: path.join(TMP_PNG_DIR, `${tag}.png`),
                fullPage: true,
            });

            if (width === 1280 && theme === 'light') {
                const tabTriggers = page.locator('[data-tabs] [data-tab-trigger]');
                await tabTriggers.nth(1).click();
                const afterClick = await page.evaluate(() => ({
                    tab1Selected: document.querySelectorAll('[data-tabs] [data-tab-trigger]')[0]?.getAttribute('aria-selected'),
                    tab2Selected: document.querySelectorAll('[data-tabs] [data-tab-trigger]')[1]?.getAttribute('aria-selected'),
                    panel1Hidden: document.getElementById('sg-tab-aktif')?.classList.contains('hidden'),
                    panel2Hidden: document.getElementById('sg-tab-arsip')?.classList.contains('hidden'),
                }));

                await tabTriggers.nth(1).focus();
                await page.keyboard.press('ArrowLeft');
                const afterArrowLeft = await page.evaluate(() => ({
                    tab1Selected: document.querySelectorAll('[data-tabs] [data-tab-trigger]')[0]?.getAttribute('aria-selected'),
                    activeElementLabel: document.activeElement?.textContent?.replace(/\s+/g, ' ').trim(),
                    panel1Hidden: document.getElementById('sg-tab-aktif')?.classList.contains('hidden'),
                    panel2Hidden: document.getElementById('sg-tab-arsip')?.classList.contains('hidden'),
                }));

                tabsInteractionResult = { afterClick, afterArrowLeft };
            }

            summary.push({
                file: `${tag}.webp`,
                status: res ? res.status() : 0,
                ...metrics,
            });

            await ctx.close();
        }
    }

    console.log('V2 CAPTURE SUMMARY:', JSON.stringify(summary, null, 2));
    console.log('X-TABS INTERACTION CHECK:', JSON.stringify(tabsInteractionResult, null, 2));
    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));

    const tabsOk = tabsInteractionResult
        && tabsInteractionResult.afterClick.tab2Selected === 'true'
        && tabsInteractionResult.afterClick.panel1Hidden === true
        && tabsInteractionResult.afterClick.panel2Hidden === false
        && tabsInteractionResult.afterArrowLeft.tab1Selected === 'true'
        && tabsInteractionResult.afterArrowLeft.panel1Hidden === false;

    if (consoleErrors.length > 0 || failedAssets.length > 0 || !tabsOk || summary.some((s) => s.overflow || s.status !== 200 || s.brokenImages > 0)) {
        process.exitCode = 1;
    }
} finally {
    await browser.close();
}
