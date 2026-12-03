/**
 * Usage (from repository root hmif-itats, with Playwright cached offline in npm npx cache and local PHP server running in production-fresh state):
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/verify-r2-1.mjs
 * Requires ad-hoc Playwright package (never add Playwright to package.json).
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('D:\\Pacoel_SystemVault\\DevCaches\\npm-cache\\_npx\\e41f203b7505f1fb\\node_modules\\playwright');

const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';
const EVIDENCE_DIR = path.resolve('d:/MY CODE/website-hmif-itats/hmif-itats/docs/redesign/evidence/R2.1');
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
    await page.waitForTimeout(450);
    await page.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
}

function attachListeners(page, consoleErrors, failedAssets) {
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

async function measureTouchTargets(page) {
    return page.evaluate(() => {
        const selector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
        const elements = Array.from(document.querySelectorAll(selector)).filter((el) => {
            if (!(el instanceof HTMLElement)) return false;
            if (el.closest('[aria-hidden="true"]')) return false;
            const style = getComputedStyle(el);
            if (style.display === 'none' || style.visibility === 'hidden') return false;
            const rect = el.getBoundingClientRect();
            // Skip sr-only skip link until focused, and off-layout empty boxes
            if (el.classList.contains('sr-only') && document.activeElement !== el) return false;
            return rect.width > 0 && rect.height > 0;
        });

        const targets = elements.map((el, idx) => {
            const r = el.getBoundingClientRect();
            const label = (el.getAttribute('aria-label') || el.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 60);
            return {
                idx,
                tag: el.tagName,
                label,
                width: Number(r.width.toFixed(1)),
                height: Number(r.height.toFixed(1)),
                left: Number((r.left + window.scrollX).toFixed(1)),
                top: Number((r.top + window.scrollY).toFixed(1)),
                right: Number((r.right + window.scrollX).toFixed(1)),
                bottom: Number((r.bottom + window.scrollY).toFixed(1)),
            };
        });

        const smallTargets = targets.filter((t) => t.width < 44 || t.height < 44);

        const gapViolations = [];
        for (let i = 0; i < targets.length; i++) {
            for (let j = i + 1; j < targets.length; j++) {
                const a = targets[i];
                const b = targets[j];
                const dx = Math.max(0, b.left - a.right, a.left - b.right);
                const dy = Math.max(0, b.top - a.bottom, a.top - b.bottom);
                // Measure gaps for visually neighboring targets within the same bar or stack
                if (dx === 0 && dy > 0 && dy < 8) {
                    gapViolations.push({ type: 'vertical', gap: Number(dy.toFixed(1)), a: a.label, b: b.label });
                } else if (dy === 0 && dx > 0 && dx < 8) {
                    gapViolations.push({ type: 'horizontal', gap: Number(dx.toFixed(1)), a: a.label, b: b.label });
                } else if (dx === 0 && dy === 0) {
                    gapViolations.push({ type: 'overlap', gap: 0, a: a.label, b: b.label });
                }
            }
        }

        return {
            totalInteractive: targets.length,
            minWidth: Math.min(...targets.map((t) => t.width)),
            minHeight: Math.min(...targets.map((t) => t.height)),
            smallTargets,
            gapViolations,
        };
    });
}

async function inspectTabOrder25(page) {
    await page.evaluate(() => {
        if (document.activeElement instanceof HTMLElement) {
            document.activeElement.blur();
        }
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    });

    const trace = [];
    for (let i = 1; i <= 25; i++) {
        await page.keyboard.press('Tab');
        const info = await page.evaluate((step) => {
            const el = document.activeElement;
            if (!el) return { step, tag: null };
            const s = getComputedStyle(el);
            const focusVisible = el.matches(':focus-visible');
            return {
                step,
                tag: el.tagName,
                text: (el.getAttribute('aria-label') || el.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 50),
                href: el.getAttribute('href') || null,
                focusVisible,
                outlineWidth: s.outlineWidth,
                outlineStyle: s.outlineStyle,
                outlineColor: s.outlineColor,
            };
        }, i);
        trace.push(info);
    }
    return trace;
}

const browser = await launchBrowser();
const consoleErrors = [];
const failedAssets = [];

try {
    // 1. Desktop 1280x800 production-fresh / (light & dark) + 25 Tab stops + Reduced Motion
    const dCtx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light' });
    const dPage = await dCtx.newPage();
    attachListeners(dPage, consoleErrors, failedAssets);
    await dPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(dPage);

    const homeDesktopMetrics = await dPage.evaluate(() => {
        const h1 = document.querySelector('h1');
        const lcpImg = document.querySelector('img[fetchpriority="high"]');
        return {
            scrollWidth: document.documentElement.scrollWidth,
            innerWidth: window.innerWidth,
            h1Text: h1?.textContent?.replace(/\s+/g, ' ').trim(),
            lcpCurrentSrc: lcpImg?.currentSrc || null,
            bodyTextSampleCheck: {
                hasKenaliCabinet: document.body.innerText.includes('Kenali Kabinet Asakusa'),
                hasProgramKerjaHeading: document.body.innerText.includes('Program kerja'),
                hasContoh: document.body.innerText.includes('[CONTOH]'),
            },
        };
    });
    console.log('HOME 1280 PRODUCTION-FRESH:', JSON.stringify(homeDesktopMetrics));

    const tabOrder25 = await inspectTabOrder25(dPage);
    console.log('HOME TAB ORDER (FIRST 25):', JSON.stringify(tabOrder25));

    await dPage.evaluate(() => {
        if (document.activeElement instanceof HTMLElement) document.activeElement.blur();
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    });
    await dPage.waitForTimeout(200);
    await dPage.screenshot({ path: path.join(TMP_PNG_DIR, 'home-1280-light.png'), fullPage: true });

    await dPage.click('[data-theme-toggle]');
    await dPage.waitForTimeout(300);
    await dPage.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
    await dPage.screenshot({ path: path.join(TMP_PNG_DIR, 'home-1280-dark.png'), fullPage: true });
    await dCtx.close();

    // 2. Reduced-motion emulation check on /
    const rmCtx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light', reducedMotion: 'reduce' });
    const rmPage = await rmCtx.newPage();
    attachListeners(rmPage, consoleErrors, failedAssets);
    await rmPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    const reducedMotion = await rmPage.evaluate(() => {
        const heroLine = document.querySelector('.hero-line');
        const tickerTrack = document.querySelector('.ticker-track');
        const clone = document.querySelector('[data-ticker-clone]');
        return {
            heroAnimationName: heroLine ? getComputedStyle(heroLine).animationName : null,
            heroOpacity: heroLine ? getComputedStyle(heroLine).opacity : null,
            tickerAnimationName: tickerTrack ? getComputedStyle(tickerTrack).animationName : null,
            cloneDisplay: clone ? getComputedStyle(clone).display : null,
        };
    });
    console.log('REDUCED MOTION HOME CHECK:', JSON.stringify(reducedMotion));
    await rmCtx.close();

    // 3. Mobile 360x800 production-fresh / (light & dark) + Touch Targets + Drawer Focus Trap
    const mCtx = await browser.newContext({ viewport: { width: 360, height: 800 }, colorScheme: 'light' });
    const mPage = await mCtx.newPage();
    attachListeners(mPage, consoleErrors, failedAssets);
    await mPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(mPage);

    const mobileTouch = await measureTouchTargets(mPage);
    console.log('HOME 360 TOUCH TARGETS:', JSON.stringify(mobileTouch));
    console.log('HOME 360 OVERFLOW:', JSON.stringify(await mPage.evaluate(() => ({ scrollWidth: document.documentElement.scrollWidth, innerWidth: window.innerWidth }))));

    await mPage.screenshot({ path: path.join(TMP_PNG_DIR, 'home-360-light.png'), fullPage: true });

    // Mobile drawer focus trap test
    await mPage.click('[data-mobile-menu-toggle]');
    await mPage.waitForTimeout(200);
    const drawerTrace = [];
    const focusableInPanel = await mPage.evaluate(() => {
        const panel = document.querySelector('[data-mobile-menu]');
        return panel ? panel.querySelectorAll('a[href], button:not([disabled])').length : 0;
    });
    for (let i = 1; i <= focusableInPanel + 3; i++) {
        await mPage.keyboard.press('Tab');
        drawerTrace.push(await mPage.evaluate((step) => {
            const panel = document.querySelector('[data-mobile-menu]');
            const el = document.activeElement;
            return {
                step,
                tag: el?.tagName,
                label: (el?.getAttribute('aria-label') || el?.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 40),
                insidePanel: panel ? panel.contains(el) : false,
            };
        }, i));
    }
    await mPage.keyboard.press('Shift+Tab');
    const afterShiftTab = await mPage.evaluate(() => {
        const panel = document.querySelector('[data-mobile-menu]');
        return { insidePanel: panel ? panel.contains(document.activeElement) : false, label: document.activeElement?.textContent?.trim() };
    });
    await mPage.keyboard.press('Escape');
    await mPage.waitForTimeout(150);
    const afterEscape = await mPage.evaluate(() => {
        const panel = document.querySelector('[data-mobile-menu]');
        return {
            panelHidden: panel ? panel.classList.contains('hidden') : null,
            activeTag: document.activeElement?.tagName,
            activeAriaLabel: document.activeElement?.getAttribute('aria-label'),
        };
    });
    console.log('HOME 360 DRAWER FOCUS TRAP:', JSON.stringify({ focusableInPanel, allStayedInside: drawerTrace.every((x) => x.insidePanel), afterShiftTab, afterEscape, sampleTrace: drawerTrace.slice(0, 5), wrappedEnd: drawerTrace.slice(-3) }));

    await mPage.click('[data-theme-toggle]');
    await mPage.waitForTimeout(300);
    await mPage.evaluate(() => window.scrollTo({ top: 0, left: 0, behavior: 'instant' }));
    await mPage.screenshot({ path: path.join(TMP_PNG_DIR, 'home-360-dark.png'), fullPage: true });
    await mCtx.close();

    // 4. /struktur screenshots in production-fresh state: 360 light & 1280 dark
    const s360Ctx = await browser.newContext({ viewport: { width: 360, height: 800 }, colorScheme: 'light' });
    const s360Page = await s360Ctx.newPage();
    attachListeners(s360Page, consoleErrors, failedAssets);
    await s360Page.goto(`${BASE_URL}/struktur`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(s360Page);
    await s360Page.screenshot({ path: path.join(TMP_PNG_DIR, 'struktur-360-light.png'), fullPage: true });
    await s360Ctx.close();

    const s1280Ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'dark' });
    const s1280Page = await s1280Ctx.newPage();
    attachListeners(s1280Page, consoleErrors, failedAssets);
    await s1280Page.goto(`${BASE_URL}/struktur`, { waitUntil: 'networkidle' });
    await prepareImagesAndScrollTop(s1280Page);
    await s1280Page.screenshot({ path: path.join(TMP_PNG_DIR, 'struktur-1280-dark.png'), fullPage: true });
    await s1280Ctx.close();

    console.log('CONSOLE ERRORS:', JSON.stringify(consoleErrors));
    console.log('FAILED ASSETS (>=400):', JSON.stringify(failedAssets));
} finally {
    await browser.close();
}
