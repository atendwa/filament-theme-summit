(() => {
    const plain = ['#3b82f6', '#f97316', '#7c3aed', '#0d9488', '#db2777', '#ca8a04'];
    const round = ['doughnut', 'pie', 'polarArea'];
    const probe = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const rgb = (colour, ground) => {
        probe.clearRect(0, 0, 1, 1);
        for (const layer of [ground, colour].filter(Boolean)) {
            probe.fillStyle = layer;
            probe.fillRect(0, 0, 1, 1);
        }
        return [...probe.getImageData(0, 0, 1, 1).data.slice(0, 3)];
    };
    const see = (colour, alpha = 1, ground = null) => `rgb(${rgb(colour, ground).join(' ')} / ${alpha})`;
    const hue = (set, index, colour) =>
        set.hasMeaning ? see(set.unstyled.borderColor ?? set.unstyled.backgroundColor) : colour(index);
    const patterns = {};
    const pattern = (ctx, kind, ground, ink) =>
        (patterns[[kind, ground, ink]] ??= (() => {
            const tile = Object.assign(document.createElement('canvas'), { width: 16, height: 16 });
            const brush = tile.getContext('2d');
            brush.fillStyle = ground;
            brush.fillRect(0, 0, 16, 16);
            brush.fillStyle = brush.strokeStyle = ink;
            brush.lineWidth = 3.4;
            if (kind === 'dots') {
                for (const [x, y] of [
                    [4, 4],
                    [12, 12]
                ])
                    brush.fill(new Path2D(`M${x - 2} ${y}a2 2 0 1 0 4 0a2 2 0 1 0 -4 0`));
            } else if (kind === 'stripes') {
                brush.fillRect(0, 0, 4, 16);
                brush.fillRect(8, 0, 4, 16);
            } else {
                brush.stroke(new Path2D('M-4 4L4 -4M-4 20L20 -4M12 20L20 12'));
            }
            const made = ctx.createPattern(tile, 'repeat');
            made.setTransform(new DOMMatrix().scale(0.5));
            return made;
        })());

    const fade = ({ ctx, chartArea: area }, colour, from, to, isLying) => {
        if (!area) return see(colour, from);
        const made = isLying
            ? ctx.createLinearGradient(area.right, 0, area.left, 0)
            : ctx.createLinearGradient(0, area.top, 0, area.bottom);
        made.addColorStop(0, see(colour, from));
        made.addColorStop(1, see(colour, to));
        return made;
    };
    const stroke = ({ ctx, chartArea: area }, colour) => {
        if (!area) return colour;
        const made = ctx.createLinearGradient(area.left, 0, area.right, 0);
        made.addColorStop(0, see(colour, 0.45));
        made.addColorStop(0.6, colour);
        return made;
    };
    const area = (chart, colour, kind) => {
        if (kind === 'flat') return see(colour, 0.16);
        if (kind === 'fade') return fade(chart, colour, look(chart).number('area-ink', 0.38), 0);
        return pattern(chart.ctx, kind, see(colour, 0.06), see(colour, 0.3));
    };
    const barArea = (chart, { parsed }, isLying) => {
        const scale = Object.values(chart.scales).find((axis) => axis.isHorizontal() === isLying);
        const value = parsed?.[isLying ? 'x' : 'y'];
        if (!scale || !value) return chart.chartArea;
        const [end, start] = [scale.getPixelForValue(value), scale.getPixelForValue(0)];
        return isLying ? { right: end, left: start } : { top: end, bottom: start };
    };
    const solid = (chart, colour, kind, isLying, bar) => {
        if (kind === 'fade') {
            const chartArea = bar && chart.chartArea ? barArea(chart, bar, isLying) : chart.chartArea;
            return fade({ ctx: chart.ctx, chartArea }, colour, 1, look(chart).number('bar-foot', 0.72), isLying);
        }
        return ['hatch', 'dots', 'stripes'].includes(kind)
            ? pattern(chart.ctx, kind, see(colour), 'rgb(255 255 255 / .24)')
            : colour;
    };

    const look = (chart) => {
        const own = getComputedStyle(chart.canvas);
        const read = (name, otherwise) => own.getPropertyValue(`--sk-chart-${name}`).trim() || otherwise;
        const number = (name, otherwise) => parseFloat(read(name, otherwise));
        return {
            own,
            read,
            number,
            isStyled: read('1') !== undefined,
            colour: (index) => see(read((index % 6) + 1, plain[index % 6])),
            ground: see(
                own.getPropertyValue('--sk-chart-ground').trim() ||
                    own.getPropertyValue('--sk-surface').trim() ||
                    '#fff'
            )
        };
    };

    const keys = [
        'borderColor',
        'backgroundColor',
        'pointBackgroundColor',
        'pointBorderColor',
        'pointHoverRadius',
        'pointHoverBorderWidth',
        'hoverBorderColor',
        'hoverBackgroundColor',
        'borderWidth',
        'borderRadius',
        'borderDash',
        'borderSkipped',
        'pointRadius',
        'stepped',
        'tension',
        'cubicInterpolationMode',
        'fill',
        'spacing',
        'maxBarThickness',
        'categoryPercentage',
        'barPercentage',
        'hoverOffset'
    ];

    const dress = (chart) => {
        const { own, read, number, isStyled, colour, ground } = look(chart);
        const { options } = chart.config;
        const type = chart.config.type;
        const isLying = options.indexAxis === 'y';
        const { defaults } = chart.constructor;
        defaults.font.family = own.fontFamily;
        defaults.font.size = 13;
        defaults.color = options.color;
        (options.font ??= {}).family = own.fontFamily;
        for (const axis of Object.values(options.scales ?? {})) {
            (axis.ticks ??= {}).color = options.color;
            (axis.title ??= {}).color = options.color;
            if (axis.pointLabels || type === 'radar') (axis.pointLabels ??= {}).color = options.color;
        }

        if (chart.data.datasets.some((set) => set.hasMeaning))
            chart.canvas.closest('[data-chart-type]')?.setAttribute('data-has-meaning', '');
        chart.data.datasets.forEach((set, index) => {
            set.unstyled ??= Object.fromEntries(keys.map((key) => [key, set[key]]));
            for (const key of keys) {
                if (set.unstyled[key] === undefined) delete set[key];
                else set[key] = set.unstyled[key];
            }
            const kind = set.type ?? type;
            const given = set.unstyled.backgroundColor;

            if (round.includes(kind)) {
                const slices = Array.isArray(given)
                    ? given.map((slice) => see(slice))
                    : set.data.map((_, slice) => colour(slice));
                if (options.plugins?.filamentTheme?.rest)
                    slices[1] = see(own.getPropertyValue('--sk-line').trim() || '#e5e7eb', 1, ground);
                const fill = isStyled ? read('bar', 'solid') : 'solid';
                Object.assign(set, {
                    backgroundColor: slices.map((slice) =>
                        kind === 'polarArea' ? see(slice, 0.8) : solid(chart, slice, fill === 'fade' ? 'solid' : fill)
                    ),
                    borderColor: ground
                });
                if (!isStyled) return;
                const gap = number('gap', 2);
                Object.assign(
                    set,
                    kind === 'doughnut'
                        ? { borderWidth: 0, spacing: gap, borderRadius: number('arc', 4), hoverOffset: 4 }
                        : { borderWidth: Math.max(gap, 2) }
                );
                return;
            }
            if (!isStyled) return;

            const main = hue(set, index, colour);
            if (kind === 'bar') {
                const paints = Array.isArray(given) ? given.map((bar) => see(bar)) : null;
                const fill = read('bar', 'solid');
                const isStacked = Object.values(options.scales ?? {}).some((axis) => axis.stacked);
                Object.assign(set, {
                    backgroundColor: (context) =>
                        solid(
                            chart,
                            paints ? paints[context.dataIndex % paints.length] : main,
                            fill,
                            isLying,
                            isStacked ? null : context
                        ),
                    borderColor: ground,
                    hoverBorderColor: ground,
                    borderWidth: isStacked ? 1 : 0,
                    borderRadius: isStacked ? Math.min(number('radius', 4), 4) : number('radius', 4),
                    maxBarThickness: set.unstyled.maxBarThickness ?? number('bar-width', 36),
                    categoryPercentage: 0.78,
                    barPercentage: 0.9
                });
                return;
            }

            const isLine = kind === 'line';
            const under = read('area', 'none');
            Object.assign(set, {
                borderColor: main,
                pointBackgroundColor: main,
                pointBorderColor: main,
                hoverBorderColor: main,
                backgroundColor: isLine || kind === 'radar' ? main : see(main, 0.72),
                pointHoverRadius: isLine ? 5 : undefined,
                pointHoverBorderWidth: 2
            });
            if (kind === 'radar')
                return Object.assign(set, {
                    backgroundColor:
                        under === 'none' ? see(main, 0.1) : () => area(chart, main, under === 'fade' ? 'flat' : under),
                    fill: true,
                    borderWidth: number('width', 2),
                    pointRadius: 3
                });
            if (!isLine) return;
            const curve = read('curve', 'smooth');
            Object.assign(set, {
                ...(read('stroke') === 'fade' ? { borderColor: () => stroke(chart, main) } : {}),
                borderWidth: number('width', 2),
                stepped: curve === 'step' ? 'middle' : false,
                cubicInterpolationMode: curve === 'smooth' ? 'monotone' : 'default',
                tension: 0,
                pointRadius: set.data.length < 3 ? 3 : set.data.length > 40 ? 0 : number('points', 0),
                borderDash: read('dash') ? [[], [7, 5], [2, 4], [10, 4, 2, 4]][index % 4] : []
            });
            if (under !== 'none' && set.unstyled.fill === undefined && index < 2)
                Object.assign(set, {
                    fill: index && (chart.data.datasets[0].type ?? type) === 'line' ? '-1' : 'origin',
                    backgroundColor: () => area(chart, main, under)
                });
            if (set.unstyled.fill) set.backgroundColor = () => area(chart, main, under === 'none' ? 'flat' : under);
        });

        if (!isStyled) return;
        const grid = read('grid', 'solid');
        const axes = options.scales ?? {};
        if (!round.includes(type)) {
            chart.gridBefore ??= Object.fromEntries(
                Object.entries(axes).map(([name, axis]) => [name, axis.grid?.display])
            );
            const along = isLying ? 'x' : 'y';
            for (const [name, axis] of Object.entries(axes)) {
                const isShown = { squares: true, columns: name !== along, none: false }[grid] ?? name === along;
                (axis.grid ??= {}).display =
                    type === 'radar' || type === 'scatter' || type === 'bubble' ? true : name === 'r' || isShown;
                // Chart.js has filled in its own 11 and 3 by now, so those count as not chosen.
                const { ticks } = axis;
                if ((ticks.maxTicksLimit ?? 11) === 11)
                    ticks.maxTicksLimit = name === along ? number('ticks', 5) + 1 : 8;
                if ((ticks.autoSkipPadding ?? 3) === 3) ticks.autoSkipPadding = 16;
                (axis.border ??= {}).dash = { dashed: [5, 5], dotted: [2, 6], columns: [3, 4] }[grid] ?? [];
            }
        }
        if (type === 'line' && read('end') === 'dot') (options.layout ??= {}).padding ??= { top: 4, right: 10 };
        if (type === 'doughnut') options.cutout = options.plugins?.filamentTheme?.cutout ?? read('cutout', '68%');
        const legend = ((options.plugins ??= {}).legend ??= {});
        if (read('legend-place') === 'top' && !round.includes(type)) {
            legend.position ??= 'top';
            legend.align ??= 'end';
        }
        Object.assign((legend.labels ??= {}), {
            usePointStyle: true,
            pointStyle: read('legend', 'circle'),
            boxWidth: 8,
            boxHeight: 8,
            padding: 16,
            color: options.color,
            filter: (item) => ((item.lineWidth = 0), true)
        });
        Object.assign((options.plugins.tooltip ??= {}), {
            padding: 11,
            boxPadding: 5,
            boxWidth: 8,
            boxHeight: 8,
            usePointStyle: true,
            caretSize: 0,
            caretPadding: 10,
            titleFont: { weight: 600 }
        });
    };

    window.filamentChartJsPlugins ??= [];
    if (!window.filamentChartJsPlugins.some((plugin) => plugin.id === 'filamentTheme'))
        window.filamentChartJsPlugins.push({
            id: 'filamentTheme',
            beforeInit(chart) {
                const height = chart.canvas.style.maxHeight;
                if (height.endsWith('px')) chart.canvas.parentElement.style.maxHeight = height;
                dress(chart);
            },
            beforeUpdate(chart, { mode }) {
                dress(chart);
                if (mode === 'resize' && chart.config.type === 'radar')
                    queueMicrotask(() => chart.ctx && chart.update('none'));
            },
            afterInit(chart) {
                document.fonts.load(`13px ${getComputedStyle(chart.canvas).fontFamily}`).finally(() =>
                    requestAnimationFrame(() => {
                        if (!chart.ctx) return;
                        chart.resize();
                        chart.update('resize');
                    })
                );
            },
            beforeDatasetsDraw(chart) {
                const { read, number, isStyled, own, ground } = look(chart);
                const track = isStyled && read('track');
                if (!track) return;
                const {
                    ctx,
                    chartArea: { left, right, top, bottom }
                } = chart;
                const isLying = chart.config.options.indexAxis === 'y';
                const line =
                    own.getPropertyValue('--sk-chart-track-ink').trim() || own.getPropertyValue('--sk-line').trim();
                const drawn = new Set();
                chart
                    .getSortedVisibleDatasetMetas()
                    .filter((meta) => meta.type === 'bar')
                    .forEach((meta) =>
                        meta.data.forEach((bar) => {
                            const { x, y, width, height } = bar.getProps(['x', 'y', 'width', 'height']);
                            const place = Math.round(isLying ? y : x);
                            if (drawn.has(place)) return;
                            drawn.add(place);
                            ctx.save();
                            ctx.beginPath();
                            const corners = Math.min(number('radius', 4), (isLying ? height : width) / 2);
                            isLying
                                ? ctx.roundRect(left, y - height / 2, right - left, height, [0, corners, corners, 0])
                                : ctx.roundRect(x - width / 2, top, width, bottom - top, [corners, corners, 0, 0]);
                            ctx.fillStyle =
                                track === 'hatch'
                                    ? pattern(ctx, 'hatch', 'transparent', see(line, 1, ground))
                                    : see(line, 0.55, ground);
                            ctx.fill();
                            ctx.restore();
                        })
                    );
            },
            beforeDatasetDraw(chart, { meta }) {
                const { read, number, colour } = look(chart);
                if (meta.type !== 'line' || !read('glow')) return;
                const { ctx } = chart;
                ctx.save();
                ctx.shadowColor = see(hue(chart.data.datasets[meta.index], meta.index, colour), number('glow', 0.3));
                ctx.shadowBlur = 14;
                ctx.shadowOffsetY = 9 * chart.currentDevicePixelRatio;
            },
            afterDatasetDraw(chart, { meta }) {
                if (meta.type === 'line' && look(chart).read('glow')) chart.ctx.restore();
            },
            afterDatasetsDraw(chart, _, settings) {
                const { read, isStyled, own, colour, ground } = look(chart);
                const {
                    ctx,
                    chartArea: { left, right, top, bottom }
                } = chart;
                const isLying = chart.config.options.indexAxis === 'y';
                ctx.save();
                const isStacked = Object.values(chart.config.options.scales ?? {}).some((axis) => axis.stacked);
                if (isStyled && read('cap') && !isStacked)
                    chart
                        .getSortedVisibleDatasetMetas()
                        .filter((meta) => meta.type === 'bar')
                        .forEach((meta) =>
                            meta.data.forEach((bar, index) => {
                                const { x, y, width, height, base } = bar.getProps([
                                    'x',
                                    'y',
                                    'width',
                                    'height',
                                    'base'
                                ]);
                                if (Math.abs((isLying ? x : y) - base) < 1) return;
                                const set = chart.data.datasets[meta.index];
                                const own = set.unstyled?.backgroundColor;
                                ctx.fillStyle = Array.isArray(own)
                                    ? own[index % own.length]
                                    : hue(set, meta.index, colour);
                                ctx.beginPath();
                                isLying
                                    ? ctx.roundRect(x + 4, y - height / 2, 3, height, 2)
                                    : ctx.roundRect(x - width / 2, y - 7, width, 3, 2);
                                ctx.fill();
                            })
                        );
                if (chart.config.type === 'line' && isStyled && read('end') === 'dot')
                    chart
                        .getSortedVisibleDatasetMetas()
                        .filter((meta) => meta.type === 'line')
                        .forEach((meta) => {
                            const set = chart.data.datasets[meta.index];
                            const last = set.data.findLastIndex((value) => value !== null && value !== undefined);
                            const point = meta.data[last];
                            if (!point || set.data.length < 3) return;
                            const { x, y } = point.getProps(['x', 'y']);
                            const ink = hue(set, meta.index, colour);
                            for (const [size, paint] of [
                                [9, see(ink, 0.16)],
                                [6, ground],
                                [4, ink]
                            ]) {
                                ctx.fillStyle = paint;
                                ctx.beginPath();
                                ctx.arc(x, y, size, 0, 2 * Math.PI);
                                ctx.fill();
                            }
                        });
                const [active] = chart.tooltip?.opacity ? chart.tooltip.getActiveElements() : [];
                if (active && chart.config.type === 'line') {
                    ctx.strokeStyle = see(own.getPropertyValue('--sk-line-strong').trim() || '#94a3b8', 0.7);
                    ctx.setLineDash([4, 4]);
                    ctx.beginPath();
                    ctx.moveTo(active.element.x, top);
                    ctx.lineTo(active.element.x, bottom);
                    ctx.stroke();
                }
                if (settings?.middle) {
                    const [figure, name] = settings.middle;
                    const { x, y } = chart.getDatasetMeta(0).data[0] ?? {
                        x: (left + right) / 2,
                        y: (top + bottom) / 2
                    };
                    ctx.textAlign = 'center';
                    ctx.fillStyle = own.color;
                    ctx.font = `600 30px ${own.fontFamily}`;
                    ctx.fillText(figure, x, y + (settings.isHalf ? -14 : 4));
                    ctx.fillStyle = chart.config.options.color;
                    ctx.font = `13px ${own.fontFamily}`;
                    ctx.fillText(name, x, y + (settings.isHalf ? 6 : 24));
                }
                ctx.restore();
            }
        });
    const repaint = () =>
        window.Alpine &&
        document
            .querySelectorAll('.fi-wi-chart canvas, .fi-wi-stats-overview-stat-chart canvas')
            .forEach((canvas) => Alpine.$data(canvas).updateChartTheme?.());
    window.repaintCharts ??= () =>
        requestAnimationFrame(() => {
            repaint();
            if (document.fonts.status === 'loading') document.fonts.ready.then(repaint);
            else
                document.fonts
                    .load(`600 13px ${getComputedStyle(document.body).fontFamily}`)
                    .then((fonts) => fonts.length && repaint());
        });
    window.chartWatcher ??= new MutationObserver(window.repaintCharts);
    window.chartWatcher.observe(document.documentElement, { attributeFilter: ['class'] });
})();
