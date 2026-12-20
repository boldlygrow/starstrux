{{--
    <x-strux::flow.script> — Registers what <x-strux::flow> needs in the browser: the `struxFlow` Alpine component for the
    frame, and the `$struxFlowConfig` magic the canvas reads its config through. Diagrams are opt-in, page by page: an
    explore or edit <x-strux::flow> includes this itself, so a page that renders a diagram needs nothing more. A page
    whose diagram first arrives in a Livewire update (a tab, a filter, a modal) includes it once in its first render,
    because an inline script inside morphed content doesn't run:

        <x-strux::flow.script />

    Registering twice is harmless: the `window.__struxFlow` guard keeps it to one.

    It draws with AlpineFlow (@getartisanflow/alpineflow), which the app provides: `window.struxAlpineFlow` is a function
    returning the module or a promise of it, usually a dynamic import, so only pages that show a diagram download the
    engine. Without it, the static SVG and the List stay, after one console warning.

    Why it's built this way (the strict CSP):
      - The canvas's x-data is `flowCanvas($struxFlowConfig)`: a registered data provider called with a magic's value,
        which the CSP-safe Alpine build can evaluate. The magic returns a plain object parsed from the figure's JSON
        <script>, never the element (the CSP build refuses script elements in expressions).
      - AlpineFlow is registered with Alpine.plugin() once the import resolves, after Alpine has started; the canvas
        is then cloned from a <template>, and Alpine initializes the clone.
      - Node templates use dot access only (node.data.label), so there's nothing for the CSP parser to refuse.
--}}
<script @cspNonce>
    (() => {
        if (window.__struxFlowScript) {
            return;
        }
        window.__struxFlowScript = true;

        const VIEW_KEY = 'strux-flow-view';
        const ITEM_TYPE = 'application/x-strux-flow-item';
        const configs = new WeakMap();
        const frames = new WeakMap();
        let engine = null;
        let plugged = false;
        let warned = false;

        const loadEngine = () => {
            if (!engine) {
                const source = typeof window.struxAlpineFlow === 'function' ? window.struxAlpineFlow() : null;
                engine = Promise.resolve(source).catch(() => null);
            }
            return engine;
        };

        const readView = () => {
            try {
                const view = window.sessionStorage.getItem(VIEW_KEY);
                return view === 'graph' || view === 'list' ? view : null;
            } catch (e) {
                return null;
            }
        };
        const writeView = (view) => {
            try {
                window.sessionStorage.setItem(VIEW_KEY, view);
            } catch (e) {
                // Private windows and blocked storage: the choice just isn't remembered
            }
        };

        // The figure's config, parsed once and cached per figure
        const configFor = (figure) => {
            if (!configs.has(figure)) {
                const script = figure.querySelector('script[data-flow-config]');
                let config = {};
                try {
                    config = script ? JSON.parse(script.textContent) : {};
                } catch (e) {
                    config = {};
                }
                configs.set(figure, config);
            }
            return configs.get(figure);
        };

        const register = () => {
            if (window.__struxFlow) {
                return;
            }
            window.__struxFlow = true;

            // `x-data="flowCanvas($struxFlowConfig)"`: a fresh copy each time, so the engine can mutate its own state
            window.Alpine.magic('struxFlowConfig', (el) => {
                const figure = el.closest('[data-slot="flow"]');
                return figure ? structuredClone(configFor(figure)) : {};
            });

            // The flow palette: an item dragged onto an edit-mode diagram carries its key
            window.Alpine.data('struxFlowPaletteItem', () => ({
                start(event) {
                    if (event.dataTransfer) {
                        event.dataTransfer.setData(ITEM_TYPE, this.$el.dataset.flowItem || '');
                        event.dataTransfer.effectAllowed = 'copy';
                    }
                },
            }));

            window.Alpine.data('struxFlow', () => ({
                view: 'graph',
                ready: false,
                live: false,

                get graphShown() {
                    return !this.ready || this.view === 'graph';
                },
                get listShown() {
                    return !this.ready || this.view === 'list';
                },
                get staticShown() {
                    return !this.live;
                },
                get switchHidden() {
                    return !this.ready;
                },
                get controlsHidden() {
                    return !this.live;
                },
                get graphPressed() {
                    return this.view === 'graph' ? 'true' : 'false';
                },
                get listPressed() {
                    return this.view === 'list' ? 'true' : 'false';
                },

                init() {
                    frames.set(this.$el, { mounted: false, destroyed: false, canvas: null, observer: null });
                    const wide = window.matchMedia('(min-width: 1024px)').matches;
                    this.view = readView() || (wide ? 'graph' : 'list');
                    this.ready = true;
                    if (this.view === 'graph') {
                        this.mount();
                    }
                },

                destroy() {
                    const state = frames.get(this.$el);
                    if (state) {
                        state.destroyed = true;
                        if (state.observer) {
                            state.observer.disconnect();
                        }
                    }
                    frames.delete(this.$el);
                },

                showGraph() {
                    this.view = 'graph';
                    writeView('graph');
                    this.mount();
                },

                showList() {
                    this.view = 'list';
                    writeView('list');
                },

                async mount() {
                    const state = frames.get(this.$el);
                    if (!state || state.mounted) {
                        return;
                    }
                    state.mounted = true;
                    const module = await loadEngine();
                    if (!module || !module.default) {
                        if (!warned) {
                            warned = true;
                            console.warn('[strux-flow] AlpineFlow isn\'t registered: set window.struxAlpineFlow in the app\'s JavaScript. Diagrams stay static.');
                        }
                        return;
                    }
                    if (!plugged) {
                        plugged = true;
                        window.Alpine.plugin(module.default);
                    }
                    if (state.destroyed) {
                        return;
                    }

                    const figure = this.$el;
                    const frame = figure.querySelector('[data-slot="flow-frame"]');
                    const host = figure.querySelector('[data-flow-canvas-host]');
                    const template = figure.querySelector('template[data-flow-template]');
                    if (!frame || !host || !template) {
                        return;
                    }

                    // Open on the same scale and place as the static SVG: fitted, centred, never enlarged. The frame
                    // is measured, not the host, which has no size until the canvas is in it.
                    const config = configFor(figure);
                    const bounds = config.bounds || { width: 0, height: 0 };
                    const width = frame.clientWidth;
                    const height = frame.clientHeight;
                    if (bounds.width > 0 && bounds.height > 0 && width > 0 && height > 0) {
                        const zoom = Math.min(1, width / bounds.width, height / bounds.height);
                        config.viewport = {
                            x: Math.round((width - bounds.width * zoom) / 2),
                            y: Math.round((height - bounds.height * zoom) / 2),
                            zoom: zoom,
                        };
                    }

                    figure.addEventListener('flow-init', () => {
                        this.live = true;
                    }, { once: true });
                    figure.addEventListener('flow-node-click', (event) => this.activate(event.detail && event.detail.node));

                    host.appendChild(template.content.cloneNode(true));
                    state.canvas = host.querySelector('.flow-container');
                    if (state.canvas) {
                        // AlpineFlow marks every node and edge aria-selected, which role="group" (and an edge's
                        // role-less <g>) doesn't allow (axe: aria-allowed-attr). Selection is shown by the focus
                        // ring and announced by AlpineFlow's live region, so the attribute goes.
                        const strip = (el) => {
                            if (el.hasAttribute && el.hasAttribute('aria-selected') && (el.classList.contains('flow-node') || el.hasAttribute('data-flow-edge-id'))) {
                                el.removeAttribute('aria-selected');
                            }
                        };
                        state.observer = new MutationObserver((records) => records.forEach((record) => strip(record.target)));
                        state.observer.observe(state.canvas, { attributes: true, subtree: true, attributeFilter: ['aria-selected'] });
                        state.canvas.querySelectorAll('.flow-node, [data-flow-edge-id]').forEach(strip);

                        // Escape leaves the diagram: focus goes back to its frame
                        state.canvas.addEventListener('keydown', (event) => {
                            if (event.key === 'Escape') {
                                const frame = figure.querySelector('[data-slot="flow-frame"]');
                                if (frame) {
                                    frame.focus();
                                }
                            }
                        });
                        if (config.edit) {
                            this.wireEdit(figure, state, config);
                        }
                    }
                },

                // Edit mode. The canvas never changes the graph on its own: every move, removal and addition goes to
                // the page's Livewire method, which accepts it (the graph re-renders) or refuses it (it re-sends the
                // graph, or the move snaps back here).
                wireEdit(figure, state, config) {
                    const call = (method, ...args) => {
                        if (method && this.$wire && typeof this.$wire.$call === 'function') {
                            this.$wire.$call(method, ...args);
                        }
                    };
                    const nodeConfig = (id) => (config.nodes || []).find((node) => node.id === id) || null;
                    const lanes = () => (config.nodes || []).filter((node) => node.type === 'group');
                    // The lane under a point in diagram coordinates (lanes are top level, so their position is absolute)
                    const laneAt = (x, y) => {
                        const lane = lanes().find((node) => x >= node.position.x && x <= node.position.x + node.dimensions.width
                            && y >= node.position.y && y <= node.position.y + node.dimensions.height);
                        return lane ? lane.id : null;
                    };
                    const snapBack = () => {
                        const canvas = this.canvas();
                        if (canvas && typeof canvas.fromObject === 'function') {
                            canvas.fromObject({ nodes: structuredClone(config.nodes), edges: structuredClone(config.edges) });
                        }
                    };
                    const remove = (id) => {
                        const node = nodeConfig(id);
                        if (node && node.deletable) {
                            call(config.edit.delete, id);
                        }
                    };

                    // A block dropped on another lane moves there; anywhere else it snaps back
                    figure.addEventListener('flow-node-drag-end', (event) => {
                        const id = event.detail && event.detail.node && event.detail.node.id;
                        const node = nodeConfig(id);
                        const canvas = this.canvas();
                        if (!node || !canvas) {
                            return;
                        }
                        const live = canvas.getNode(id);
                        const at = live && live.parentId ? canvas.getAbsolutePosition(id) : (live ? live.position : null);
                        const to = at ? laneAt(at.x + node.dimensions.width / 2, at.y + node.dimensions.height / 2) : null;
                        if (to && to !== (node.parentId || null)) {
                            call(config.edit.reparent, id, node.parentId || null, to);
                        }
                        snapBack();
                    });

                    // Delete, or a node's Remove button, asks the page; the Remove button never also activates the node
                    state.canvas.addEventListener('keydown', (event) => {
                        const target = event.target;
                        if ((event.key === 'Delete' || event.key === 'Backspace') && target && target.dataset && target.dataset.flowNodeId) {
                            event.preventDefault();
                            remove(target.dataset.flowNodeId);
                        }
                    });
                    state.canvas.addEventListener('click', (event) => {
                        const button = event.target && event.target.closest ? event.target.closest('[data-flow-remove]') : null;
                        const host = button ? button.closest('[data-flow-node-id]') : null;
                        if (host) {
                            event.stopPropagation();
                            remove(host.dataset.flowNodeId);
                        }
                    }, true);

                    // A palette item dragged onto the diagram is added to the lane it lands on (or to none)
                    const frame = figure.querySelector('[data-slot="flow-frame"]');
                    frame.addEventListener('dragover', (event) => {
                        if (event.dataTransfer && Array.from(event.dataTransfer.types).includes(ITEM_TYPE)) {
                            event.preventDefault();
                            event.dataTransfer.dropEffect = 'copy';
                        }
                    });
                    frame.addEventListener('drop', (event) => {
                        const key = event.dataTransfer ? event.dataTransfer.getData(ITEM_TYPE) : '';
                        const canvas = this.canvas();
                        if (!key || !canvas) {
                            return;
                        }
                        event.preventDefault();
                        event.stopPropagation();
                        const rect = frame.getBoundingClientRect();
                        const viewport = canvas.viewport || { x: 0, y: 0, zoom: 1 };
                        const x = (event.clientX - rect.left - viewport.x) / viewport.zoom;
                        const y = (event.clientY - rect.top - viewport.y) / viewport.zoom;
                        call(config.edit.add, key, laneAt(x, y));
                    }, true);
                },

                canvas() {
                    const state = frames.get(this.$el);
                    return state && state.canvas ? window.Alpine.$data(state.canvas) : null;
                },

                zoomIn() {
                    const canvas = this.canvas();
                    if (canvas) {
                        canvas.zoomIn();
                    }
                },

                zoomOut() {
                    const canvas = this.canvas();
                    if (canvas) {
                        canvas.zoomOut();
                    }
                },

                fit() {
                    const canvas = this.canvas();
                    if (canvas) {
                        canvas.fitView({ padding: 0.1 });
                    }
                },

                // Enter or a click on a node: follow its link, or call the page's mapped Livewire method
                activate(node) {
                    if (!node) {
                        return;
                    }
                    const config = configFor(this.$el);
                    this.$dispatch('strux-flow-node-activate', { flowId: config.id, nodeId: node.id });
                    const href = node.data && node.data.href;
                    if (href) {
                        if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                            window.Livewire.navigate(href);
                        } else {
                            window.location.assign(href);
                        }
                        return;
                    }
                    if (config.activate && this.$wire && typeof this.$wire.$call === 'function') {
                        this.$wire.$call(config.activate, node.id);
                    }
                },
            }));
        };

        if (window.Alpine) {
            register();
        } else {
            document.addEventListener('alpine:init', register);
        }
    })();
</script>
