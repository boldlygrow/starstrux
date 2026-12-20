{{--
    <x-strux::chart.script> — Registers the `struxChart` Alpine component that
    <x-strux::chart> uses. Loaded by <x-strux::layouts.app> on every page (so a
    chart rendered by a Livewire update works) and by the chart itself for
    other layouts. Registering twice is harmless: the guard keeps it to one.

    It draws with Chart.js, which the app provides: `window.struxChartJs` is a
    function returning the Chart class or a promise of it, usually a dynamic
    import so only pages with a chart download it. `window.Chart` works too.

    Colours are read off the chart element at draw time, from variables the
    theme always defines at runtime: the series tokens `--chart-primary` and
    `--chart-1` to `--chart-10` (theme-light.css, theme-dark.css), and the
    chart's own `--strux-chart-*` variables (components/chart.css), which hold
    the status series and the chrome. Never a Tailwind `--color-*` bridge:
    the theme declares those `@theme inline`, so Tailwind may never emit
    them. A variable that reads empty logs one warning and draws in the label
    colour, never black. tests/ChartTokensTest.php checks every name here
    against the theme, and every series colour's contrast on the surface.
--}}
<script @cspNonce>
    (() => {
        // Series take these in order when they don't name a colour. Each one
        // reaches 3:1 on the chart surface in both modes (WCAG 1.4.11). chart-1
        // and chart-2 are pale fills and chart-8 and chart-10 repeat chart-9's
        // neutral family, so a series only gets them by naming them.
        const PALETTE = ['chart-primary', 'chart-6', 'chart-5', 'chart-3', 'chart-7', 'chart-4', 'chart-9'];
        const STATUSES = ['success', 'warning', 'danger', 'info'];
        const warned = new Set();

        const charts = new WeakMap();
        let chartJs = null;
        const loadChartJs = () => {
            if (!chartJs) {
                const source = typeof window.struxChartJs === 'function' ? window.struxChartJs() : window.Chart;
                chartJs = Promise.resolve(source).catch(() => null);
            }
            return chartJs;
        };

        // Tokens can be any CSS colour (the palette is oklch), and Chart.js only
        // understands hex, rgb and hsl, so paint one pixel and read it back.
        const probe = document.createElement('canvas');
        probe.width = probe.height = 1;
        const probeContext = probe.getContext('2d', { willReadFrequently: true });
        const toRgb = (css, alpha) => {
            probeContext.clearRect(0, 0, 1, 1);
            probeContext.fillStyle = '#000';
            probeContext.fillStyle = css || '#000';
            probeContext.fillRect(0, 0, 1, 1);
            const [r, g, b] = probeContext.getImageData(0, 0, 1, 1).data;
            return alpha === undefined ? 'rgb(' + r + ',' + g + ',' + b + ')' : 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
        };

        const registerChart = () => {
            if (window.__struxChart) {
                return;
            }
            window.__struxChart = true;
            window.Alpine.data('struxChart', () => ({
                // The chart, its data and the theme observer live outside Alpine's
                // reactive state: Chart.js writes to its data arrays, and an Alpine
                // proxy around them makes every draw re-trigger itself.
                async init() {
                    const state = { config: JSON.parse(this.$refs.config.textContent), chart: null, observer: null };
                    charts.set(this.$el, state);
                    const Chart = await loadChartJs();
                    if (!Chart) {
                        console.warn('[strux-chart] Chart.js isn\'t registered: set window.struxChartJs in the app\'s JavaScript.');
                        return;
                    }
                    state.chart = new Chart(this.$refs.canvas, this.build(state.config));

                    // Redraw in the other mode's colours when the theme switches
                    state.observer = new MutationObserver(() => this.retheme());
                    state.observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
                },

                destroy() {
                    const state = charts.get(this.$el);
                    if (!state) {
                        return;
                    }
                    if (state.observer) {
                        state.observer.disconnect();
                    }
                    if (state.chart) {
                        state.chart.destroy();
                    }
                    charts.delete(this.$el);
                },

                update(detail) {
                    const data = Array.isArray(detail) ? detail[0] : detail;
                    const state = charts.get(this.$el);
                    if (!data || !state || !state.chart || data.id !== state.config.id) {
                        return;
                    }
                    if (data.labels) {
                        state.config.labels = data.labels;
                    }
                    if (data.series) {
                        state.config.series = data.series;
                    }
                    state.chart.data = this.build(state.config).data;
                    state.chart.update();
                },

                retheme() {
                    const state = charts.get(this.$el);
                    if (!state || !state.chart) {
                        return;
                    }
                    const built = this.build(state.config);
                    state.chart.data = built.data;
                    state.chart.options = built.options;
                    state.chart.update('none');
                },

                read(name) {
                    return getComputedStyle(this.$el).getPropertyValue(name).trim();
                },

                // A colour variable, or the label colour (with one warning per
                // name) when it reads empty, so a missing token never draws black
                paint(name) {
                    const value = this.read(name);
                    if (value) {
                        return value;
                    }
                    if (!warned.has(name)) {
                        warned.add(name);
                        console.warn('[strux-chart] token ' + name + ' is empty; drawing in the label colour.');
                    }
                    return this.read('--strux-chart-label');
                },

                color(token) {
                    if (STATUSES.includes(token)) {
                        return this.paint('--strux-chart-' + token);
                    }
                    return this.paint('--' + token);
                },

                build(cfg) {
                    const donut = cfg.type === 'donut';
                    const area = cfg.type === 'area';
                    const label = toRgb(this.paint('--strux-chart-label'));
                    const grid = toRgb(this.paint('--strux-chart-grid'));
                    const surface = toRgb(this.paint('--strux-chart-surface'));
                    const font = this.read('--font-sans');
                    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    const locale = document.documentElement.lang || undefined;
                    const unit = cfg.unit || '';
                    const format = (value) => (value === null || value === undefined) ? '' : new Intl.NumberFormat(locale).format(value) + unit;

                    const datasets = cfg.series.map((series, index) => {
                        if (donut) {
                            const colors = cfg.labels.map((_, slice) => this.color(PALETTE[slice % PALETTE.length]));
                            return {
                                label: series.name,
                                data: series.data,
                                backgroundColor: colors.map((c) => toRgb(c)),
                                borderColor: surface,
                                borderWidth: 2,
                                hoverOffset: 4,
                            };
                        }
                        const css = this.color(series.color || PALETTE[index % PALETTE.length]);
                        return {
                            label: series.name,
                            data: series.data,
                            borderColor: toRgb(css),
                            backgroundColor: cfg.type === 'bar' ? toRgb(css) : toRgb(css, area ? 0.15 : 1),
                            fill: area ? (cfg.stacked ? (index === 0 ? 'origin' : '-1') : 'origin') : false,
                            borderWidth: cfg.type === 'bar' ? 0 : 2,
                            borderRadius: cfg.type === 'bar' ? 3 : 0,
                            maxBarThickness: 32,
                            tension: 0.3,
                            pointRadius: 0,
                            pointHoverRadius: 3,
                            spanGaps: true,
                        };
                    });

                    const axis = {
                        stacked: Boolean(cfg.stacked),
                        border: { display: false },
                        grid: { color: grid, drawTicks: false },
                        ticks: { color: label, padding: 8, font: { family: font, size: 12 } },
                    };

                    const scales = donut ? {} : {
                        x: Object.assign({}, axis, { grid: { display: Boolean(cfg.horizontal), color: grid, drawTicks: false } }),
                        y: Object.assign({}, axis, { beginAtZero: true, grid: { display: !cfg.horizontal, color: grid, drawTicks: false } }),
                    };

                    // Counts: the value axis (x for horizontal bars) starts at 0 and
                    // steps in whole numbers. Left to itself, Chart.js fills a short
                    // axis with 0.2, 0.4… It's part of the options, so the rebuild
                    // when the theme switches keeps it.
                    if (cfg.integer && !donut) {
                        const valueAxis = cfg.horizontal ? 'x' : 'y';
                        scales[valueAxis] = Object.assign({}, scales[valueAxis], {
                            beginAtZero: true,
                            ticks: Object.assign({}, axis.ticks, { precision: 0 }),
                        });
                    }

                    return {
                        type: donut ? 'doughnut' : (area ? 'line' : cfg.type),
                        data: { labels: cfg.labels, datasets: datasets },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: reduceMotion ? false : { duration: 300 },
                            indexAxis: cfg.horizontal ? 'y' : 'x',
                            cutout: donut ? '68%' : undefined,
                            interaction: { mode: donut ? 'nearest' : 'index', intersect: donut },
                            scales: scales,
                            plugins: {
                                legend: {
                                    display: Boolean(cfg.legend),
                                    position: 'bottom',
                                    labels: { color: label, usePointStyle: true, pointStyle: 'rectRounded', boxWidth: 8, boxHeight: 8, padding: 16, font: { family: font, size: 12 } },
                                },
                                tooltip: {
                                    backgroundColor: toRgb(this.paint('--strux-chart-tooltip-bg')),
                                    titleColor: toRgb(this.paint('--strux-chart-tooltip-fg')),
                                    bodyColor: toRgb(this.paint('--strux-chart-tooltip-muted')),
                                    borderColor: toRgb(this.paint('--strux-chart-tooltip-border')),
                                    borderWidth: 1,
                                    padding: 10,
                                    cornerRadius: 8,
                                    boxPadding: 4,
                                    usePointStyle: true,
                                    titleFont: { family: font, size: 12, weight: '600' },
                                    bodyFont: { family: font, size: 12 },
                                    callbacks: {
                                        label: (item) => ' ' + (donut ? item.label : item.dataset.label) + ': ' + format(item.parsed && typeof item.parsed === 'object' ? (cfg.horizontal ? item.parsed.x : item.parsed.y) : item.parsed),
                                    },
                                },
                            },
                        },
                    };
                },
            }));
        };

        if (window.Alpine) {
            registerChart();
        } else {
            document.addEventListener('alpine:init', registerChart);
        }
    })();
</script>
