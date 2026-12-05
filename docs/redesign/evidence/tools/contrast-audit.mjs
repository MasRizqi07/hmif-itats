/**
 * DOM WCAG 2.2 Contrast Audit across all public routes (R3.1 / AC-10.6).
 * Walks ancestor backgrounds with alpha compositing for every visible text node
 * in both light and dark themes at 360px and 1280px viewports.
 *
 * Usage:
 *   $env:VERIFY_BASE_URL="http://127.0.0.1:8099"; node docs/redesign/evidence/tools/contrast-audit.mjs
 */
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const playwrightPkg = process.env.PLAYWRIGHT_PATH || 'playwright';
const { chromium } = require(playwrightPkg);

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
    { path: '/login', expectedStatus: 200 },
    { path: '/halaman-tidak-ditemukan-404', expectedStatus: 404 },
    ...(process.env.AUDIT_EXTRA_ROUTES
        ? process.env.AUDIT_EXTRA_ROUTES.split(',').map((p) => p.trim()).filter(Boolean).map((p) => ({ path: p, expectedStatus: 200 }))
        : []),
];

const VIEWPORTS = [360, 1280];
const THEMES = ['light', 'dark'];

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

async function auditPageContrast(page, routePath, width, theme) {
    return page.evaluate(({ routePath, width, theme }) => {
        function linearToSrgb255(c) {
            const clamped = Math.max(0, Math.min(1, c));
            const s = clamped <= 0.0031308 ? 12.92 * clamped : 1.055 * Math.pow(clamped, 1 / 2.4) - 0.055;
            return Math.max(0, Math.min(255, s * 255));
        }

        function oklabToRgb(L, a, b, alpha = 1) {
            const l_ = L + 0.3963377774 * a + 0.2158037573 * b;
            const m_ = L - 0.1055613458 * a - 0.0638541728 * b;
            const s_ = L - 0.0894841775 * a - 1.2914855480 * b;

            const l = l_ * l_ * l_;
            const m = m_ * m_ * m_;
            const s = s_ * s_ * s_;

            const rLin = +4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s;
            const gLin = -1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s;
            const bLin = -0.0041960863 * l - 0.7034186147 * m + 1.7076147010 * s;

            return {
                r: linearToSrgb255(rLin),
                g: linearToSrgb255(gLin),
                b: linearToSrgb255(bLin),
                a: alpha,
            };
        }

        function parseColor(raw) {
            if (!raw || raw === 'transparent') return { r: 0, g: 0, b: 0, a: 0 };

            const rgbMatch = raw.match(/^rgba?\(([^)]+)\)$/i);
            if (rgbMatch) {
                const parts = rgbMatch[1].split(/[,\s/]+/).filter(Boolean).map(Number);
                return {
                    r: parts[0] ?? 0,
                    g: parts[1] ?? 0,
                    b: parts[2] ?? 0,
                    a: parts.length >= 4 && !Number.isNaN(parts[3]) ? parts[3] : 1,
                };
            }

            const srgbMatch = raw.match(/^color\(srgb\s+([^)]+)\)$/i);
            if (srgbMatch) {
                const parts = srgbMatch[1].replace(/\//g, ' ').trim().split(/\s+/).map(Number);
                return {
                    r: (parts[0] ?? 0) * 255,
                    g: (parts[1] ?? 0) * 255,
                    b: (parts[2] ?? 0) * 255,
                    a: parts.length >= 4 && !Number.isNaN(parts[3]) ? parts[3] : 1,
                };
            }

            const oklabMatch = raw.match(/^oklab\(([^)]+)\)$/i);
            if (oklabMatch) {
                const parts = oklabMatch[1].replace(/\//g, ' ').trim().split(/\s+/).map((tok) => {
                    if (tok.endsWith('%')) return parseFloat(tok) / 100;
                    return Number(tok);
                });
                const L = parts[0] ?? 0;
                const a = parts[1] ?? 0;
                const b = parts[2] ?? 0;
                const alpha = parts.length >= 4 && !Number.isNaN(parts[3]) ? parts[3] : 1;
                return oklabToRgb(L, a, b, alpha);
            }

            const oklchMatch = raw.match(/^oklch\(([^)]+)\)$/i);
            if (oklchMatch) {
                const parts = oklchMatch[1].replace(/\//g, ' ').trim().split(/\s+/).map((tok) => {
                    if (tok.endsWith('%')) return parseFloat(tok) / 100;
                    if (tok.endsWith('deg')) return parseFloat(tok);
                    return Number(tok);
                });
                const L = parts[0] ?? 0;
                const C = parts[1] ?? 0;
                const hDeg = parts[2] ?? 0;
                const hRad = (hDeg * Math.PI) / 180;
                const alpha = parts.length >= 4 && !Number.isNaN(parts[3]) ? parts[3] : 1;
                return oklabToRgb(L, C * Math.cos(hRad), C * Math.sin(hRad), alpha);
            }

            return { r: 0, g: 0, b: 0, a: 0, unparsed: raw };
        }

        function composite(fg, bg) {
            const a = fg.a + bg.a * (1 - fg.a);
            if (a <= 0) return { r: 0, g: 0, b: 0, a: 0 };
            return {
                r: (fg.r * fg.a + bg.r * bg.a * (1 - fg.a)) / a,
                g: (fg.g * fg.a + bg.g * bg.a * (1 - fg.a)) / a,
                b: (fg.b * fg.a + bg.b * bg.a * (1 - fg.a)) / a,
                a,
            };
        }

        function srgbChannel(c) {
            const s = c / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        }

        function luminance(rgb) {
            return 0.2126 * srgbChannel(rgb.r) + 0.7152 * srgbChannel(rgb.g) + 0.0722 * srgbChannel(rgb.b);
        }

        function contrastRatio(c1, c2) {
            const l1 = luminance(c1);
            const l2 = luminance(c2);
            const bright = Math.max(l1, l2);
            const dark = Math.min(l1, l2);
            return (bright + 0.05) / (dark + 0.05);
        }

        function formatRgb(c) {
            return `rgb(${Math.round(c.r)}, ${Math.round(c.g)}, ${Math.round(c.b)}${c.a < 0.999 ? `, ${c.a.toFixed(2)}` : ''})`;
        }

        function describeEl(el) {
            const tag = el.tagName.toLowerCase();
            const id = el.id ? `#${el.id}` : '';
            const cls = typeof el.className === 'string' && el.className.trim()
                ? '.' + el.className.trim().split(/\s+/).slice(0, 3).join('.')
                : '';
            return `${tag}${id}${cls}`;
        }

        function isSrOnlyClipped(el, cs) {
            if (el.classList?.contains('sr-only')) return true;
            if (cs.position === 'absolute' && parseFloat(cs.width) <= 1 && parseFloat(cs.height) <= 1 && cs.overflow === 'hidden') {
                return true;
            }
            return false;
        }

        function isHidden(el) {
            let cur = el;
            while (cur && cur.nodeType === 1) {
                const cs = getComputedStyle(cur);
                if (cs.display === 'none' || cs.visibility === 'hidden' || parseFloat(cs.opacity) === 0) return true;
                if (cur.getAttribute('aria-hidden') === 'true' && cur.getAttribute('role') !== 'img') {
                    // Note: decorative spans inside role=img monograms are intentional visible visuals checked separately,
                    // while hidden menu panels use inert/hidden/display:none
                }
                if (isSrOnlyClipped(cur, cs)) return true;
                cur = cur.parentElement;
            }
            return false;
        }

        function findOverlappingImgBehind(el, rect) {
            // Walk ancestor containers up to section to see if a sibling <img> covers this text (e.g., overlay caption)
            let cur = el.parentElement;
            for (let depth = 0; cur && depth < 4; depth++, cur = cur.parentElement) {
                const cs = getComputedStyle(cur);
                if (cs.position === 'relative' || cs.position === 'sticky' || cs.tagName === 'ARTICLE') {
                    const imgs = cur.querySelectorAll('img');
                    for (const img of imgs) {
                        if (el.contains(img)) continue;
                        const ir = img.getBoundingClientRect();
                        const overlaps =
                            ir.width > 0 &&
                            ir.height > 0 &&
                            rect.left < ir.right &&
                            rect.right > ir.left &&
                            rect.top < ir.bottom &&
                            rect.bottom > ir.top;
                        if (overlaps) return img;
                    }
                }
            }
            return null;
        }

        const fallbackCanvas = theme === 'dark' ? { r: 15, g: 15, b: 16, a: 1 } : { r: 255, g: 255, b: 255, a: 1 };

        function isRgbClose(c, target, tol = 3) {
            return (
                Math.abs(c.r - target.r) <= tol &&
                Math.abs(c.g - target.g) <= tol &&
                Math.abs(c.b - target.b) <= tol
            );
        }

        function isPinkHue(c) {
            return c.r >= 150 && c.b >= 90 && c.g <= 115 && c.r > c.g * 1.4;
        }

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                if (!node.nodeValue || !node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
                const parent = node.parentElement;
                if (!parent) return NodeFilter.FILTER_REJECT;
                const tag = parent.tagName;
                if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || parent.closest('svg')) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            },
        });

        let checkedNodes = 0;
        let unknownCount = 0;
        const violations = [];
        const unknowns = [];
        const seenViolations = new Set();
        const seenUnknowns = new Set();

        let node;
        while ((node = walker.nextNode())) {
            const el = node.parentElement;
            if (!el || isHidden(el)) continue;

            const range = document.createRange();
            range.selectNodeContents(node);
            const rect = range.getBoundingClientRect();
            if (rect.width <= 0 || rect.height <= 0) continue;

            checkedNodes++;

            // Collect ancestors from element up to html
            const chain = [];
            let cur = el;
            while (cur && cur.nodeType === 1) {
                chain.push(cur);
                cur = cur.parentElement;
            }
            chain.reverse(); // html -> ... -> el

            let hasImageOrGradient = false;
            let bgReason = '';
            let bg = { ...fallbackCanvas };

            for (const anc of chain) {
                const cs = getComputedStyle(anc);
                const c = parseColor(cs.backgroundColor);
                if (cs.backgroundImage && cs.backgroundImage !== 'none') {
                    hasImageOrGradient = true;
                    bgReason = `background-image on ${describeEl(anc)}`;
                } else if (c.a >= 0.999) {
                    hasImageOrGradient = false;
                    bgReason = '';
                }
                if (c.a > 0) {
                    bg = composite(c, bg);
                }
            }

            if (!hasImageOrGradient) {
                const overlapImg = findOverlappingImgBehind(el, rect);
                if (overlapImg) {
                    hasImageOrGradient = true;
                    bgReason = `overlaps <img> (${overlapImg.getAttribute('alt') || overlapImg.src.split('/').pop()})`;
                }
            }

            const elStyle = getComputedStyle(el);
            const fontSize = parseFloat(elStyle.fontSize) || 16;
            const weightNum = Number(elStyle.fontWeight) || (elStyle.fontWeight === 'bold' ? 700 : 400);
            const isLarge = fontSize >= 24 || (fontSize >= 18.66 && weightNum >= 700);
            const threshold = isLarge ? 3.0 : 4.5;
            const snippet = node.nodeValue.replace(/\s+/g, ' ').trim().slice(0, 48);

            if (hasImageOrGradient) {
                unknownCount++;
                const uKey = `${describeEl(el)}|${bgReason}|${snippet}`;
                if (!seenUnknowns.has(uKey)) {
                    seenUnknowns.add(uKey);
                    unknowns.push({
                        route: routePath,
                        viewport: width,
                        theme,
                        selector: describeEl(el),
                        text: snippet,
                        reason: bgReason,
                        fg: elStyle.color,
                    });
                }
                continue;
            }

            const rawFg = parseColor(elStyle.color);
            const effFg = rawFg.a < 1 ? composite(rawFg, bg) : rawFg;
            const ratio = contrastRatio(effFg, bg);

            const isGray100Bg = isRgbClose(bg, { r: 236, g: 238, b: 238 }, 4);
            const isPinkText = isPinkHue(effFg);
            const isPink500Text = isRgbClose(effFg, { r: 232, g: 44, b: 152 }, 3);

            let violationRule = null;
            if (isPinkText && isGray100Bg) {
                violationRule = 'pink-on-gray-100-banned';
            } else if (isPink500Text && !isLarge) {
                violationRule = 'pink-500-body-text-banned';
            } else if (ratio < threshold) {
                violationRule = 'wcag-contrast';
            }

            if (violationRule) {
                const vKey = `${violationRule}|${describeEl(el)}|${formatRgb(effFg)}|${formatRgb(bg)}|${snippet}`;
                if (!seenViolations.has(vKey)) {
                    seenViolations.add(vKey);
                    violations.push({
                        rule: violationRule,
                        route: routePath,
                        viewport: width,
                        theme,
                        selector: describeEl(el),
                        text: snippet,
                        fg: formatRgb(effFg),
                        bg: formatRgb(bg),
                        fontSize: Number(fontSize.toFixed(1)),
                        fontWeight: weightNum,
                        isLarge,
                        ratio: Number(ratio.toFixed(2)),
                        required: threshold,
                    });
                }
            }
        }

        return { checkedNodes, unknownCount, violations, unknowns };
    }, { routePath, width, theme });
}

const browser = await launchBrowser();
const summaryRows = [];
const allViolations = [];
const allUnknowns = [];

try {
    for (const width of VIEWPORTS) {
        for (const theme of THEMES) {
            const ctx = await browser.newContext({ viewport: { width, height: 800 }, colorScheme: theme });
            const page = await ctx.newPage();

            for (const route of ROUTES) {
                const res = await page.goto(`${BASE_URL}${route.path}`, { waitUntil: 'networkidle' });
                const status = res ? res.status() : 0;
                if (status !== route.expectedStatus) {
                    throw new Error(`Unexpected status ${status} on ${route.path} (expected ${route.expectedStatus})`);
                }
                await page.evaluate(() => document.fonts?.ready);
                await page.waitForTimeout(100);

                const result = await auditPageContrast(page, route.path, width, theme);
                const bodyBg = route.path === '/' ? await page.evaluate(() => getComputedStyle(document.body).backgroundColor) : undefined;
                if (bodyBg) {
                    console.log(`THEME CHECK (${width}px ${theme}): body.backgroundColor = ${bodyBg}`);
                }
                summaryRows.push({
                    route: route.path,
                    viewport: width,
                    theme,
                    checkedNodes: result.checkedNodes,
                    violations: result.violations.length,
                    unknowns: result.unknowns.length,
                });
                allViolations.push(...result.violations);
                allUnknowns.push(...result.unknowns);
            }

            await ctx.close();
        }
    }

    console.log('SUMMARY TABLE (route x viewport x theme):');
    console.log(JSON.stringify(summaryRows, null, 2));
    console.log('TOTAL VIOLATIONS:', allViolations.length);
    if (allViolations.length > 0) {
        console.log('FIRST 10 VIOLATIONS:', JSON.stringify(allViolations.slice(0, 10), null, 2));
        process.exitCode = 1;
    }
    const uniqueUnknowns = Array.from(
        new Map(allUnknowns.map((u) => [`${u.route}|${u.theme}|${u.selector}|${u.reason}`, u])).values(),
    );
    console.log('UNIQUE UNKNOWN (gradient/image background) ITEMS:', uniqueUnknowns.length);
    console.log(JSON.stringify(uniqueUnknowns, null, 2));
} finally {
    await browser.close();
}
