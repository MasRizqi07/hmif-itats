document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const themeToggles = Array.from(document.querySelectorAll('[data-theme-toggle]'));

    const syncThemeUI = (theme) => {
        const isDark = theme === 'dark';
        const nextLabel = isDark ? 'Mode terang' : 'Mode gelap';
        const nextAriaLabel = isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';

        themeToggles.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', nextAriaLabel);

            const label = btn.querySelector('[data-theme-label]');
            if (label) {
                label.textContent = nextLabel;
            }

            const sunIcon = btn.querySelector('[data-theme-icon="sun"]');
            const moonIcon = btn.querySelector('[data-theme-icon="moon"]');
            if (sunIcon) sunIcon.classList.toggle('hidden', !isDark);
            if (moonIcon) moonIcon.classList.toggle('hidden', isDark);
        });
    };

    syncThemeUI(root.getAttribute('data-theme') || 'light');

    themeToggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try {
                window.localStorage.setItem('theme', next);
            } catch {
                // Storage might be disabled in restricted browsing modes.
            }
            syncThemeUI(next);
        });
    });

    const mobileBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobilePanel = document.querySelector('[data-mobile-menu]');
    const mobileClose = document.querySelector('[data-mobile-menu-close]');

    if (mobileBtn && mobilePanel) {
        const focusableSelector =
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

        const isPanelOpen = () => !mobilePanel.classList.contains('hidden');

        const openPanel = () => {
            mobilePanel.classList.remove('hidden');
            mobilePanel.setAttribute('aria-hidden', 'false');
            mobileBtn.setAttribute('aria-expanded', 'true');
            const firstTarget = mobileClose || mobilePanel.querySelector(focusableSelector);
            if (firstTarget instanceof HTMLElement) {
                firstTarget.focus();
            }
        };

        const closePanel = (restoreFocus = true) => {
            if (!isPanelOpen()) return;
            mobilePanel.classList.add('hidden');
            mobilePanel.setAttribute('aria-hidden', 'true');
            mobileBtn.setAttribute('aria-expanded', 'false');
            if (restoreFocus && mobileBtn instanceof HTMLElement) {
                mobileBtn.focus();
            }
        };

        mobileBtn.addEventListener('click', () => {
            if (isPanelOpen()) {
                closePanel(true);
            } else {
                openPanel();
            }
        });

        if (mobileClose) {
            mobileClose.addEventListener('click', () => closePanel(true));
        }

        mobilePanel.querySelectorAll('a[href]').forEach((link) => {
            link.addEventListener('click', () => closePanel(false));
        });

        mobilePanel.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                closePanel(true);
                return;
            }

            if (event.key !== 'Tab') return;

            const focusables = Array.from(mobilePanel.querySelectorAll(focusableSelector)).filter(
                (el) => el instanceof HTMLElement && el.offsetParent !== null,
            );
            if (focusables.length === 0) return;

            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });
    }

    const adminMenuBtn = document.querySelector('[data-admin-menu-toggle]');
    const adminMenuPanel = document.querySelector('[data-admin-menu-panel]');
    if (adminMenuBtn && adminMenuPanel) {
        const desktopMq = window.matchMedia('(min-width: 1024px)');
        const isAdminOpen = () => !adminMenuPanel.classList.contains('hidden') && !desktopMq.matches;

        const closeAdminMenu = (restoreFocus = true) => {
            if (desktopMq.matches) return;
            adminMenuPanel.classList.add('hidden');
            adminMenuBtn.setAttribute('aria-expanded', 'false');
            if (restoreFocus && adminMenuBtn instanceof HTMLElement) {
                adminMenuBtn.focus();
            }
        };

        const openAdminMenu = () => {
            if (desktopMq.matches) return;
            adminMenuPanel.classList.remove('hidden');
            adminMenuBtn.setAttribute('aria-expanded', 'true');
            const firstLink = adminMenuPanel.querySelector('a[href], button:not([disabled])');
            if (firstLink instanceof HTMLElement) {
                firstLink.focus();
            }
        };

        adminMenuBtn.addEventListener('click', () => {
            if (isAdminOpen()) {
                closeAdminMenu(true);
            } else {
                openAdminMenu();
            }
        });

        adminMenuPanel.querySelectorAll('a[href]').forEach((link) => {
            link.addEventListener('click', () => closeAdminMenu(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isAdminOpen()) {
                event.preventDefault();
                closeAdminMenu(true);
            }
        });

        desktopMq.addEventListener?.('change', (event) => {
            if (event.matches) {
                adminMenuPanel.classList.add('hidden');
                adminMenuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // WCAG 2.2.2 requires a pause/resume control for continuous ticker motion (>5s).
    document.querySelectorAll('[data-ticker]').forEach((ticker) => {
        const toggle = ticker.querySelector('[data-ticker-toggle]');
        if (!toggle) return;

        const syncTickerUI = (paused) => {
            ticker.setAttribute('data-paused', paused ? 'true' : 'false');
            toggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
            toggle.setAttribute('aria-label', paused ? 'Putar ticker pengumuman' : 'Jeda ticker pengumuman');

            const label = toggle.querySelector('[data-ticker-toggle-label]');
            if (label) {
                label.textContent = paused ? 'Putar' : 'Jeda';
            }

            const playIcon = toggle.querySelector('[data-ticker-icon="play"]');
            const pauseIcon = toggle.querySelector('[data-ticker-icon="pause"]');
            if (playIcon) playIcon.classList.toggle('hidden', !paused);
            if (pauseIcon) pauseIcon.classList.toggle('hidden', paused);
        };

        syncTickerUI(ticker.getAttribute('data-paused') === 'true');

        toggle.addEventListener('click', () => {
            const isPaused = ticker.getAttribute('data-paused') === 'true';
            syncTickerUI(!isPaused);
        });
    });

    const firstInvalidField = document.querySelector('[data-focus-first-error] [aria-invalid="true"]');
    if (firstInvalidField instanceof HTMLElement) {
        firstInvalidField.focus();
    }

    document.querySelectorAll('[data-dropdown-toggle]').forEach((trigger) => {
        const targetId = trigger.getAttribute('data-dropdown-toggle');
        const panel = targetId ? document.getElementById(targetId) : null;
        if (!panel) return;

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = panel.classList.contains('hidden');
            document.querySelectorAll('[data-dropdown-panel]').forEach((other) => {
                other.classList.add('hidden');
            });
            panel.classList.toggle('hidden', !isHidden);
            trigger.setAttribute('aria-expanded', String(isHidden));
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-panel]').forEach((panel) => {
            panel.classList.add('hidden');
        });
        document.querySelectorAll('[data-dropdown-toggle]').forEach((btn) => {
            btn.setAttribute('aria-expanded', 'false');
        });
    });

    let activeModalTrigger = null;
    const modalFocusableSelector =
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    const closeModal = (modal, restoreFocus = true) => {
        if (!modal || modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        if (restoreFocus && activeModalTrigger instanceof HTMLElement) {
            activeModalTrigger.focus();
        }
        activeModalTrigger = null;
    };

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.getAttribute('data-modal-open'));
            if (modal) {
                activeModalTrigger = btn;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                const firstFocus = modal.querySelector(modalFocusableSelector);
                if (firstFocus instanceof HTMLElement) {
                    firstFocus.focus();
                }
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            closeModal(btn.closest('[data-modal]'), true);
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modal, true);
            }
        });

        modal.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal(modal, true);
                return;
            }

            if (event.key !== 'Tab') return;

            const focusables = Array.from(modal.querySelectorAll(modalFocusableSelector)).filter(
                (el) => el instanceof HTMLElement && el.offsetParent !== null,
            );
            if (focusables.length === 0) return;

            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });
    });

    document.querySelectorAll('[data-tabs]').forEach((tablist) => {
        const tabs = Array.from(tablist.querySelectorAll('[data-tab-trigger]'));
        if (tabs.length === 0) return;

        const activeClasses = (tablist.getAttribute('data-active-class') || '').split(/\s+/).filter(Boolean);
        const inactiveClasses = (tablist.getAttribute('data-inactive-class') || '').split(/\s+/).filter(Boolean);

        const activateTab = (nextTab, moveFocus = false) => {
            tabs.forEach((tab) => {
                const isSelected = tab === nextTab;
                tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                tab.setAttribute('tabindex', isSelected ? '0' : '-1');

                inactiveClasses.forEach((cls) => tab.classList.toggle(cls, !isSelected));
                activeClasses.forEach((cls) => tab.classList.toggle(cls, isSelected));

                const panelId = tab.getAttribute('data-tab-target');
                if (panelId) {
                    const panel = document.getElementById(panelId);
                    if (panel) {
                        panel.classList.toggle('hidden', !isSelected);
                    }
                }
            });

            if (moveFocus && nextTab instanceof HTMLElement) {
                nextTab.focus();
            }
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab, false));
            tab.addEventListener('keydown', (event) => {
                let targetIndex = null;
                if (event.key === 'ArrowRight') targetIndex = (index + 1) % tabs.length;
                if (event.key === 'ArrowLeft') targetIndex = (index - 1 + tabs.length) % tabs.length;
                if (event.key === 'Home') targetIndex = 0;
                if (event.key === 'End') targetIndex = tabs.length - 1;

                if (targetIndex !== null) {
                    event.preventDefault();
                    activateTab(tabs[targetIndex], true);
                }
            });
        });
    });

    document.querySelectorAll('[role="tablist"]:not([data-tabs])').forEach((tablist) => {
        const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
        if (tabs.length < 2) return;

        tabs.forEach((tab, index) => {
            tab.addEventListener('keydown', (event) => {
                let targetIndex = null;
                if (event.key === 'ArrowRight') targetIndex = (index + 1) % tabs.length;
                if (event.key === 'ArrowLeft') targetIndex = (index - 1 + tabs.length) % tabs.length;
                if (event.key === 'Home') targetIndex = 0;
                if (event.key === 'End') targetIndex = tabs.length - 1;

                if (targetIndex !== null && tabs[targetIndex] instanceof HTMLElement) {
                    event.preventDefault();
                    tabs[targetIndex].focus();
                }
            });
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;

        form.addEventListener('submit', () => {
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn instanceof HTMLButtonElement && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.setAttribute('aria-busy', 'true');
            }
        });
    });
});
