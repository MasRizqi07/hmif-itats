/**
 * R4 Image & Asset Integrity Audit across all public routes.
 * Checks every <img> has alt, explicit width & height attributes, non-zero naturalWidth,
 * naturalWidth >= clientWidth, zero broken assets (>= 400), and zero console errors.
 *
 * Usage:
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/verify-r4-assets.mjs
 */
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const { chromium } = require('D:\\Pacoel_SystemVault\\DevCaches\\npm-cache\\_npx\\e41f203b7505f1fb\\node_modules\\playwright');

const BASE_URL = process.env.VERIFY_BASE_URL || 'http://127.0.0.1:8099';

const ROUTES = [
    { path: '/', expectedStatus: 200 },
    { path: '/about', expectedStatus: 200 },
    { path: '/struktur', expectedStatus: 200 },
    { path: '/divisi', expectedStatus: 200 },
    { path: '/divisi/psdm', expectedStatus: 200 },
    { path: '/proker', expectedStatus: 200 },
    { path: '/kegiatan', expectedStatus: 200 },
    { path: '/pengumuman', expectedStatus: 200 },
    { path: '/kontak', expectedStatus: 200 },
    { path: '/pemilu', expectedStatus: 200 },
    { path: '/halaman-tidak-ditemukan-404', expectedStatus: 404 },
];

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

const browser = await launchBrowser();
const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, colorScheme: 'light' });
const page = await ctx.newPage();

const consoleErrors = [];
const failedAssets = [];
const routeSummaries = [];
const imageIssues = [];
let allowed404Path = '';

page.on('console', (msg) => {
    if (msg.type() === 'error') {
        const txt = msg.text();
        if (!(allowed404Path && txt.includes('status of 404'))) {
            consoleErrors.push(txt);
        }
    }
});
page.on('requestfailed', (req) => {
    consoleErrors.push(`REQ FAILED: ${req.url()} -> ${req.failure()?.errorText || 'unknown'}`);
});
page.on('response', (res) => {
    const pathname = new URL(res.url()).pathname;
    if (res.status() >= 400 && pathname !== '/favicon.ico' && pathname !== allowed404Path) {
        failedAssets.push(`${res.status()} ${res.url()}`);
    }
});

try {
    for (const route of ROUTES) {
        allowed404Path = route.expectedStatus === 404 ? route.path : '';
        const res = await page.goto(`${BASE_URL}${route.path}`, { waitUntil: 'networkidle' });
        const status = res ? res.status() : 0;
        if (status !== route.expectedStatus) {
            imageIssues.push(`Unexpected HTTP ${status} on ${route.path}`);
        }

        // Force eager load on lazy images and decode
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
                }),
            );
        });

        const imgs = await page.evaluate(() => {
            return Array.from(document.querySelectorAll('img')).map((img) => {
                const cs = getComputedStyle(img);
                const hidden = cs.display === 'none' || cs.visibility === 'hidden';
                const rect = img.getBoundingClientRect();
                const hasAlt = img.hasAttribute('alt');
                const alt = img.getAttribute('alt') || '';
                const hasWidthAttr = img.hasAttribute('width');
                const hasHeightAttr = img.hasAttribute('height');
                return {
                    src: img.currentSrc || img.getAttribute('src') || '',
                    alt,
                    hasAlt,
                    hasWidthAttr,
                    hasHeightAttr,
                    naturalWidth: img.naturalWidth,
                    naturalHeight: img.naturalHeight,
                    clientWidth: Math.round(rect.width),
                    clientHeight: Math.round(rect.height),
                    hidden,
                    complete: img.complete,
                    ariaHidden: img.getAttribute('aria-hidden') === 'true',
                };
            });
        });

        for (const im of imgs) {
            if (!im.complete || im.naturalWidth === 0) {
                imageIssues.push(`Broken <img> on ${route.path}: ${im.src}`);
            }
            if (!im.hasAlt || (!im.ariaHidden && im.alt.trim() === '')) {
                imageIssues.push(`Missing/empty alt on ${route.path}: ${im.src}`);
            }
            if (!im.hasWidthAttr || !im.hasHeightAttr) {
                imageIssues.push(`Missing explicit width/height attr on ${route.path}: ${im.src}`);
            }
            if (!im.hidden && im.clientWidth > 0 && im.naturalWidth > 0 && im.naturalWidth < im.clientWidth) {
                imageIssues.push(`Upscaled <img> on ${route.path}: ${im.src} (${im.naturalWidth} < ${im.clientWidth})`);
            }
        }

        routeSummaries.push({
            route: route.path,
            status,
            imageCount: imgs.length,
            images: imgs,
        });
    }

    console.log('R4 IMAGE & ASSET AUDIT:');
    console.log(JSON.stringify({ routeSummaries, imageIssues, consoleErrors, failedAssets }, null, 2));
    if (imageIssues.length > 0 || consoleErrors.length > 0 || failedAssets.length > 0) {
        process.exitCode = 1;
    }
} finally {
    await browser.close();
}
