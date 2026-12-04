/**
 * R4 Keyboard Accessibility Pass across /, /struktur, /kontak (validation focus), and /pemilu.
 * Verifies skip link first Tab stop, visible focus rings (3px), mobile drawer focus trap + Escape,
 * and announcement ticker pause/resume via Enter/Space.
 *
 * Usage:
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/verify-r4-keyboard.mjs
 */
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const { chromium } = require('D:\\Pacoel_SystemVault\\DevCaches\\npm-cache\\_npx\\e41f203b7505f1fb\\node_modules\\playwright');

const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';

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

async function inspectActiveFocus(page) {
    return page.evaluate(() => {
        const el = document.activeElement;
        if (!el || el === document.body || el === document.documentElement) {
            return { tag: el?.tagName || null, visible: false, hasFocusRing: false };
        }
        const cs = getComputedStyle(el);
        const r = el.getBoundingClientRect();
        const outlinePx = parseFloat(cs.outlineWidth) || 0;
        const hasOutline = cs.outlineStyle !== 'none' && outlinePx >= 2;
        const hasShadow = cs.boxShadow && cs.boxShadow !== 'none';
        return {
            tag: el.tagName.toLowerCase(),
            id: el.id || null,
            href: el.getAttribute('href') || null,
            text: (el.getAttribute('aria-label') || el.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 50),
            width: Number(r.width.toFixed(1)),
            height: Number(r.height.toFixed(1)),
            outlineWidth: cs.outlineWidth,
            outlineStyle: cs.outlineStyle,
            outlineColor: cs.outlineColor,
            boxShadow: cs.boxShadow !== 'none',
            hasFocusRing: hasOutline || hasShadow,
            visibleOnScreen: r.width > 5 && r.height > 5 && parseFloat(cs.opacity) > 0,
        };
    });
}

const browser = await launchBrowser();
const report = { desktopRoutes: {}, mobileMenuAndTicker: null, kontakErrorFocus: null, failures: [] };

try {
    // 1. Desktop keyboard tab pass across /, /struktur, /kontak, /pemilu
    const dCtx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light' });
    const dPage = await dCtx.newPage();

    for (const routePath of ['/', '/struktur', '/kontak', '/pemilu']) {
        await dPage.goto(`${BASE_URL}${routePath}`, { waitUntil: 'networkidle' });
        await dPage.evaluate(() => {
            if (document.activeElement instanceof HTMLElement) document.activeElement.blur();
            window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
        });

        await dPage.keyboard.press('Tab');
        const firstStop = await inspectActiveFocus(dPage);
        const hasMainTarget = await dPage.evaluate(() => Boolean(document.getElementById('main-content')));
        const skipOk = firstStop.href === '#main-content' && hasMainTarget && firstStop.visibleOnScreen && firstStop.hasFocusRing;
        if (!skipOk) {
            report.failures.push(`Skip link failed on ${routePath}: ${JSON.stringify(firstStop)}`);
        }

        const tabStops = [firstStop];
        for (let i = 1; i < 12; i++) {
            await dPage.keyboard.press('Tab');
            const stop = await inspectActiveFocus(dPage);
            tabStops.push(stop);
            if (stop.tag && !stop.hasFocusRing) {
                report.failures.push(`Missing focus ring at stop ${i + 1} on ${routePath}: ${JSON.stringify(stop)}`);
            }
        }

        report.desktopRoutes[routePath] = {
            skipLinkFirstAndVisible: skipOk,
            sampledStops: tabStops.length,
            allSampledHaveFocusRing: tabStops.every((s) => s.hasFocusRing),
            outlineWidths: Array.from(new Set(tabStops.map((s) => s.outlineWidth))),
        };
    }

    // 2. /kontak keyboard validation error & focus redirect check
    await dPage.goto(`${BASE_URL}/kontak`, { waitUntil: 'networkidle' });
    await dPage.fill('#kontak-name', 'Budi Santoso');
    await dPage.fill('#kontak-email', 'budi@itats.ac.id');
    await dPage.fill('#kontak-subject', 'Hi');
    await dPage.fill('#kontak-message', 'Pendek');
    await dPage.focus('form[data-focus-first-error] button[type="submit"]');
    await Promise.all([
        dPage.waitForNavigation({ waitUntil: 'networkidle' }),
        dPage.keyboard.press('Enter'),
    ]);
    await dPage.waitForTimeout(150);

    const kFocus = await inspectActiveFocus(dPage);
    const kDetails = await dPage.evaluate(() => ({
        ariaInvalid: document.activeElement?.getAttribute('aria-invalid') || null,
        errorText: document.getElementById('kontak-subject-error')?.textContent?.trim() || null,
    }));
    const kontakOk = kFocus.id === 'kontak-subject' && kDetails.ariaInvalid === 'true' && Boolean(kDetails.errorText);
    if (!kontakOk) {
        report.failures.push(`/kontak keyboard validation failed: ${JSON.stringify({ kFocus, kDetails })}`);
    }
    report.kontakErrorFocus = { ...kFocus, ...kDetails, passed: kontakOk };
    await dCtx.close();

    // 3. Mobile (360px) mobile menu focus trap + Escape AND Ticker keyboard Enter/Space toggle
    const mCtx = await browser.newContext({ viewport: { width: 360, height: 800 }, colorScheme: 'light' });
    const mPage = await mCtx.newPage();
    await mPage.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });

    // Toggle mobile drawer via keyboard Enter
    const toggleSel = 'header button[aria-expanded][aria-controls]';
    await mPage.focus(toggleSel);
    await mPage.keyboard.press('Enter');
    await mPage.waitForTimeout(150);

    const drawerStateOpen = await mPage.evaluate((sel) => {
        const btn = document.querySelector(sel);
        const panelId = btn?.getAttribute('aria-controls');
        const panel = panelId ? document.getElementById(panelId) : null;
        return {
            expanded: btn?.getAttribute('aria-expanded') || null,
            panelVisible: panel ? getComputedStyle(panel).display !== 'none' : false,
            panelId,
        };
    }, toggleSel);

    // Tab 12 times while drawer is open and verify focus stays inside drawer (or toggle/close)
    const drawerFocusedIds = [];
    for (let i = 0; i < 12; i++) {
        await mPage.keyboard.press('Tab');
        const inside = await mPage.evaluate((panelId) => {
            const panel = document.getElementById(panelId);
            const active = document.activeElement;
            return {
                inDrawer: Boolean(panel && active && panel.contains(active)),
                tag: active?.tagName?.toLowerCase() || null,
                text: (active?.getAttribute('aria-label') || active?.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 30),
            };
        }, drawerStateOpen.panelId);
        drawerFocusedIds.push(inside);
    }

    await mPage.keyboard.press('Escape');
    await mPage.waitForTimeout(150);
    const drawerAfterEsc = await mPage.evaluate((sel) => {
        const btn = document.querySelector(sel);
        const panelId = btn?.getAttribute('aria-controls');
        const panel = panelId ? document.getElementById(panelId) : null;
        return {
            expanded: btn?.getAttribute('aria-expanded') || null,
            panelHidden: panel ? getComputedStyle(panel).display === 'none' || panel.classList.contains('hidden') : false,
            focusReturnedToToggle: document.activeElement === btn,
        };
    }, toggleSel);

    const trapOk = drawerStateOpen.expanded === 'true'
        && drawerStateOpen.panelVisible
        && drawerFocusedIds.every((item) => item.inDrawer)
        && drawerAfterEsc.expanded === 'false'
        && drawerAfterEsc.panelHidden
        && drawerAfterEsc.focusReturnedToToggle;

    if (!trapOk) {
        report.failures.push(`Mobile drawer trap/Esc failed: ${JSON.stringify({ drawerStateOpen, drawerFocusedIds, drawerAfterEsc })}`);
    }

    // Ticker toggle with Enter & Space
    const tickerBtnSel = 'button[data-ticker-toggle]';
    await mPage.focus(tickerBtnSel);
    const beforeTicker = await mPage.evaluate((sel) => {
        const b = document.querySelector(sel);
        return { exists: Boolean(b), pressed: b?.getAttribute('aria-pressed'), text: b?.textContent?.trim() };
    }, tickerBtnSel);
    await mPage.keyboard.press('Enter');
    await mPage.waitForTimeout(100);
    const afterEnterTicker = await mPage.evaluate((sel) => {
        const b = document.querySelector(sel);
        return { pressed: b?.getAttribute('aria-pressed'), text: b?.textContent?.trim() };
    }, tickerBtnSel);
    await mPage.keyboard.press('Space');
    await mPage.waitForTimeout(100);
    const afterSpaceTicker = await mPage.evaluate((sel) => {
        const b = document.querySelector(sel);
        return { pressed: b?.getAttribute('aria-pressed'), text: b?.textContent?.trim() };
    }, tickerBtnSel);

    const tickerOk = beforeTicker.exists
        && beforeTicker.pressed !== afterEnterTicker.pressed
        && afterEnterTicker.pressed !== afterSpaceTicker.pressed;

    if (!tickerOk) {
        report.failures.push(`Ticker keyboard toggle failed: ${JSON.stringify({ beforeTicker, afterEnterTicker, afterSpaceTicker })}`);
    }

    report.mobileMenuAndTicker = {
        drawerStateOpen,
        drawerTabLoopsInside: drawerFocusedIds.every((i) => i.inDrawer),
        drawerAfterEsc,
        trapPassed: trapOk,
        ticker: { before: beforeTicker, afterEnter: afterEnterTicker, afterSpace: afterSpaceTicker, passed: tickerOk },
    };

    await mCtx.close();

    console.log('R4 KEYBOARD AUDIT RESULT:');
    console.log(JSON.stringify(report, null, 2));
    if (report.failures.length > 0) {
        process.exitCode = 1;
    }
} finally {
    await browser.close();
}
