{{--
    <x-strux::app-sidebar.script> — Registers the Alpine components a section
    panel's tabs use, under the strict CSP: `struxNavTabs`
    (<x-strux::app-sidebar.tabs>) and `struxNavSearch`
    (<x-strux::app-sidebar.search-panel>). Loaded by <x-strux::layouts.app> on
    every page, since a panel can arrive in a Livewire update, and once by
    each component itself for other layouts. Registering twice is harmless:
    the guard keeps it to one.

    Every member is named navTabs… or navSearch… (`navTabsSelect`,
    `navSearchQuery`; Alpine's own `init` aside). Alpine merges nested scopes
    and the search sits inside the tabs, so a plain `show` or `select` could
    answer for a tooltip, menu or select inside a panel, or the other way
    round.
--}}
<script @cspNonce>
    (() => {
        const register = () => {
            if (window.__struxNavTabs) {
                return;
            }
            window.__struxNavTabs = true;

            const remembered = (key) => {
                try {
                    return window.sessionStorage.getItem(key);
                } catch (e) {
                    return null;
                }
            };
            const remember = (key, value) => {
                try {
                    window.sessionStorage.setItem(key, value);
                } catch (e) {
                    // Storage off: the tab just isn't remembered
                }
            };

            window.Alpine.data('struxNavTabs', () => ({
                init() {
                    const saved = remembered(this.navTabsKey(this.$el));
                    if (saved && this.navTabsList(this.$el).some((tab) => tab.dataset.tab === saved)) {
                        this.navTabsShow(this.$el, saved, false);
                    }
                },
                navTabsKey(root) {
                    return 'strux-nav-tab:' + (root.dataset.navTabs || 'nav');
                },
                navTabsList(root) {
                    return Array.from(root.querySelectorAll('[role="tab"]'));
                },
                navTabsShow(root, name, keep) {
                    this.navTabsList(root).forEach((tab) => {
                        const on = tab.dataset.tab === name;
                        tab.setAttribute('aria-selected', on ? 'true' : 'false');
                        tab.tabIndex = on ? 0 : -1;
                    });
                    root.querySelectorAll('[role="tabpanel"]').forEach((panel) => {
                        panel.hidden = panel.dataset.tabPanel !== name;
                    });
                    if (keep) {
                        remember(this.navTabsKey(root), name);
                    }
                },
                navTabsSelect(event) {
                    this.navTabsShow(event.currentTarget.closest('[data-nav-tabs]'), event.currentTarget.dataset.tab, true);
                },
                // Left and Right move to the next tab and show it; Home and End go to the ends
                navTabsMove(event) {
                    if (! ['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
                        return;
                    }
                    const root = event.currentTarget.closest('[data-nav-tabs]');
                    const tabs = this.navTabsList(root);
                    const at = tabs.indexOf(document.activeElement);
                    if (at < 0) {
                        return;
                    }
                    event.preventDefault();
                    const next = event.key === 'Home' ? 0
                        : event.key === 'End' ? tabs.length - 1
                        : (at + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
                    tabs[next].focus();
                    this.navTabsShow(root, tabs[next].dataset.tab, true);
                },
                // ⌘K or Ctrl+K: the Search tab, its field focused
                navTabsShortcut(event) {
                    if (! (event.metaKey || event.ctrlKey) || event.key.toLowerCase() !== 'k') {
                        return;
                    }
                    const root = this.$el;
                    if (! this.navTabsList(root).some((tab) => tab.dataset.tab === 'search')) {
                        return;
                    }
                    event.preventDefault();
                    // The panel may be hidden, or a closed drawer (layouts.app.nav-script)
                    if (root.getClientRects().length === 0) {
                        window.dispatchEvent(new CustomEvent('strux-show-nav'));
                    }
                    this.navTabsShow(root, 'search', true);
                    const field = root.querySelector('[data-nav-search-input]');
                    if (field) {
                        field.focus();
                        field.select();
                    }
                },
            }));

            window.Alpine.data('struxNavSearch', () => {
                // Per panel, outside Alpine's reactivity: the debounce timer and the running request
                let timer = null;
                let request = null;

                const parts = (root) => ({
                    field: root.querySelector('[data-nav-search-input]'),
                    status: root.querySelector('[data-nav-search-status]'),
                    results: root.querySelector('[data-nav-search-results]'),
                });
                const options = (root) => Array.from(root.querySelectorAll('[data-nav-search-results] [role="option"]'));
                const safeUrl = (url) => {
                    try {
                        const parsed = new URL(String(url), window.location.href);
                        return ['http:', 'https:'].includes(parsed.protocol) ? parsed.href : null;
                    } catch (e) {
                        return null;
                    }
                };

                return {
                    navSearchQuery(event) {
                        const root = event.currentTarget.closest('[data-url]');
                        const query = event.currentTarget.value.trim();
                        clearTimeout(timer);
                        if (query === '') {
                            this.navSearchReset(root);
                            return;
                        }
                        timer = setTimeout(() => this.navSearchFetch(root, query), 200);
                    },
                    navSearchReset(root) {
                        const { field, status, results } = parts(root);
                        if (request) {
                            request.abort();
                            request = null;
                        }
                        results.replaceChildren();
                        status.textContent = root.dataset.hint || '';
                        field.setAttribute('aria-expanded', 'false');
                        field.removeAttribute('aria-activedescendant');
                        root.removeAttribute('aria-busy');
                    },
                    navSearchFetch(root, query) {
                        const { status } = parts(root);
                        if (request) {
                            request.abort();
                        }
                        request = new AbortController();
                        const url = new URL(root.dataset.url, window.location.href);
                        url.searchParams.set('q', query);
                        status.textContent = 'Searching…';
                        root.setAttribute('aria-busy', 'true');
                        window.fetch(url, {
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                            signal: request.signal,
                        })
                            .then((response) => {
                                if (! response.ok) {
                                    throw new Error('Search failed: ' + response.status);
                                }
                                return response.json();
                            })
                            .then((data) => this.navSearchRender(root, query, Array.isArray(data && data.groups) ? data.groups : []))
                            .catch((error) => {
                                if (error.name === 'AbortError') {
                                    return;
                                }
                                root.removeAttribute('aria-busy');
                                parts(root).results.replaceChildren();
                                status.textContent = 'Search isn’t available right now. Try again in a moment.';
                            });
                    },
                    navSearchRender(root, query, groups) {
                        const { field, status, results } = parts(root);
                        const base = field.id || 'nav-search';
                        const icon = (name) => {
                            const template = Array.from(root.querySelectorAll('template[data-nav-search-icon]'))
                                .find((t) => t.dataset.navSearchIcon === name);
                            return template ? template.content.cloneNode(true) : null;
                        };
                        let count = 0;
                        results.replaceChildren(...groups.map((group, g) => {
                            const section = document.createElement('div');
                            section.setAttribute('role', 'group');
                            const heading = document.createElement('div');
                            heading.id = `${base}-group-${g}`;
                            heading.className = 'eyebrow mt-2 mb-1 block ps-3 text-xs';
                            heading.textContent = String(group.label || '');
                            section.setAttribute('aria-labelledby', heading.id);
                            section.append(heading);
                            (Array.isArray(group.items) ? group.items : []).forEach((item) => {
                                const href = safeUrl(item.url);
                                if (! href) {
                                    return;
                                }
                                const option = document.createElement('a');
                                option.id = `${base}-option-${count++}`;
                                option.href = href;
                                option.setAttribute('role', 'option');
                                option.setAttribute('aria-selected', 'false');
                                option.tabIndex = -1;
                                option.className = 'sidebar-item nav-search-option';
                                const glyph = item.icon ? icon(String(item.icon)) : null;
                                if (glyph) {
                                    option.append(glyph);
                                }
                                const text = document.createElement('span');
                                text.className = 'flex min-w-0 flex-1 flex-col gap-1 text-start';
                                const title = document.createElement('span');
                                title.className = 'text-default truncate';
                                title.textContent = String(item.title || '');
                                text.append(title);
                                if (item.subtitle) {
                                    const subtitle = document.createElement('span');
                                    subtitle.className = 'text-subtle truncate font-mono text-xs';
                                    subtitle.textContent = String(item.subtitle);
                                    text.append(subtitle);
                                }
                                option.append(text);
                                section.append(option);
                            });
                            return section;
                        }).filter((section) => section.querySelector('[role="option"]')));
                        root.removeAttribute('aria-busy');
                        field.setAttribute('aria-expanded', count > 0 ? 'true' : 'false');
                        field.removeAttribute('aria-activedescendant');
                        status.textContent = count === 0 ? `No results for “${query}”.`
                            : count === 1 ? '1 result.' : `${count} results.`;
                    },
                    // Down and Up through the results, Enter follows one, Escape clears
                    navSearchNavigate(event) {
                        const root = event.currentTarget.closest('[data-url]');
                        const field = event.currentTarget;
                        const list = options(root);
                        const at = list.findIndex((option) => option.getAttribute('aria-selected') === 'true');
                        if (event.key === 'Escape') {
                            if (field.value !== '') {
                                event.preventDefault();
                                field.value = '';
                                this.navSearchReset(root);
                            }
                            return;
                        }
                        if (event.key === 'Enter') {
                            if (at >= 0) {
                                event.preventDefault();
                                list[at].click();
                            }
                            return;
                        }
                        if (! ['ArrowDown', 'ArrowUp'].includes(event.key) || list.length === 0) {
                            return;
                        }
                        event.preventDefault();
                        const next = event.key === 'ArrowDown' ? Math.min(at + 1, list.length - 1) : Math.max(at - 1, 0);
                        list.forEach((option, i) => option.setAttribute('aria-selected', i === next ? 'true' : 'false'));
                        field.setAttribute('aria-activedescendant', list[next].id);
                        list[next].scrollIntoView({ block: 'nearest' });
                    },
                };
            });
        };

        if (window.Alpine) {
            register();
        } else {
            document.addEventListener('alpine:init', register);
        }
    })();
</script>
