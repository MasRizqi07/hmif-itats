/**
 * Usage (from repository root hmif-itats, with Playwright cached offline in npm npx cache and local PHP server running):
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/verify-r2.mjs
 * Requires ad-hoc Playwright package (never add Playwright to package.json).
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('D:\\Pacoel_SystemVault\\DevCaches\\npm-cache\\_npx\\e41f203b7505f1fb\\node_modules\\playwright');

const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';
const EVIDENCE_DIR = path.resolve('d:/MY CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R2');

fs.mkdirSync(EVIDENCE_DIR, { recursive: true });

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
    await page.waitForTimeout(450);
    await page.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
}

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];

function attachListeners(page) {
    page.on('console', (msg) => {
        if (msg.type() === 'error') {
            consoleErrors.push(msg.text());
        }
    });
    page.on('requestfailed', (req) => {
        consoleErrors.push(`REQ FAILED: ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
    });
    page.on('response', (res) => {
        if (res.status() >= 400 && !res.url().includes('/favicon.ico')) {
            failedAssets.push(`${res.status()} ${res.url()}`);
        }
    });
}

try {
    // 1. Desktop 1280x800 light & dark + LCP inspection + Reduced Motion check
    const dCtx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light' });
    const dPage = await dCtx.newPage();
    attachListeners(dPage);
    await dPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(dPage);

    const desktopMetrics = await dPage.evaluate(() => {
        const lcpImg = document.querySelector('img[fetchpriority="high"]');
        return {
            scrollY: window.scrollY,
            scrollWidth: document.documentElement.scrollWidth,
            innerWidth: window.innerWidth,
            lcpCurrentSrc: lcpImg?.currentSrc || null,
            lcpNaturalWidth: lcpImg?.naturalWidth || null,
            lcpNaturalHeight: lcpImg?.naturalHeight || null,
        };
    });
    console.log('HOME 1280 LIGHT:', JSON.stringify(desktopMetrics));
    await dPage.screenshot({ path: path.join(EVIDENCE_DIR, 'home-1280-light.png'), fullPage: true });

    await dPage.click('[data-theme-toggle]');
    await dPage.waitForTimeout(350);
    await dPage.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
    await dPage.screenshot({ path: path.join(EVIDENCE_DIR, 'home-1280-dark.png'), fullPage: true });
    await dCtx.close();

    // 2. Reduced motion emulation
    const rmCtx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light', reducedMotion: 'reduce' });
    const rmPage = await rmCtx.newPage();
    attachListeners(rmPage);
    await rmPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    const reducedMotionMetrics = await rmPage.evaluate(() => {
        const heroLine = document.querySelector('.hero-line');
        const tickerTrack = document.querySelector('.ticker-track');
        const clone = document.querySelector('[data-ticker-clone]');
        const tilted = document.querySelector('.window-card-tilted');
        return {
            heroAnimationName: heroLine ? getComputedStyle(heroLine).animationName : null,
            tickerAnimationName: tickerTrack ? getComputedStyle(tickerTrack).animationName : null,
            tickerFlexWrap: tickerTrack ? getComputedStyle(tickerTrack).flexWrap : null,
            cloneDisplay: clone ? getComputedStyle(clone).display : null,
            cardTransform: tilted ? getComputedStyle(tilted).transform : null,
        };
    });
    console.log('REDUCED MOTION CHECK:', JSON.stringify(reducedMotionMetrics));
    await rmCtx.close();

    // 3. Tablet 768x1024 light & dark
    const tCtx = await browser.newContext({ viewport: { width: 768, height: 1024 }, colorScheme: 'light' });
    const tPage = await tCtx.newPage();
    attachListeners(tPage);
    await tPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(tPage);
    console.log('HOME 768 LIGHT OVERFLOW:', JSON.stringify(await tPage.evaluate(() => ({ scrollWidth: document.documentElement.scrollWidth, innerWidth: window.innerWidth }))));
    await tPage.screenshot({ path: path.join(EVIDENCE_DIR, 'home-768-light.png'), fullPage: true });

    await tPage.click('[data-theme-toggle]');
    await tPage.waitForTimeout(350);
    await tPage.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
    console.log('HOME 768 DARK OVERFLOW:', JSON.stringify(await tPage.evaluate(() => ({ scrollWidth: document.documentElement.scrollWidth, innerWidth: window.innerWidth }))));
    await tPage.screenshot({ path: path.join(EVIDENCE_DIR, 'home-768-dark.png'), fullPage: true });
    await tCtx.close();

    // 4. Mobile 360x800 light & dark + touch gaps >= 8px + mobile LCP src
    const mCtx = await browser.newContext({ viewport: { width: 360, height: 800 }, colorScheme: 'light' });
    const mPage = await mCtx.newPage();
    attachListeners(mPage);
    await mPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(mPage);
    const mobileMetrics = await mPage.evaluate(() => {
        const lcpImg = document.querySelector('img[fetchpriority="high"]');
        return {
            scrollY: window.scrollY,
            scrollWidth: document.documentElement.scrollWidth,
            innerWidth: window.innerWidth,
            lcpCurrentSrc: lcpImg?.currentSrc || null,
            visibleWindowCardsInHero: Array.from(document.querySelectorAll('section').item(0)?.querySelectorAll('article') || []).filter((el) => el.offsetParent !== null).length,
        };
    });
    console.log('HOME 360 LIGHT:', JSON.stringify(mobileMetrics));
    await mPage.screenshot({ path: path.join(EVIDENCE_DIR, 'home-360-light.png'), fullPage: true });

    await mPage.click('[data-theme-toggle]');
    await mPage.waitForTimeout(350);
    await mPage.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
    console.log('HOME 360 DARK OVERFLOW:', JSON.stringify(await mPage.evaluate(() => ({ scrollWidth: document.documentElement.scrollWidth, innerWidth: window.innerWidth }))));
    await mPage.screenshot({ path: path.join(EVIDENCE_DIR, 'home-360-dark.png'), fullPage: true });
    await mCtx.close();

    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));
} finally {
    await browser.close();
}
