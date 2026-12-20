@once
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script>
(function () {
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function durationParts(ms, includeMinutesWithDays) {
        const totalMinutes = Math.max(1, Math.round(ms / 60000));
        const days = Math.floor(totalMinutes / 1440);
        const hours = Math.floor((totalMinutes % 1440) / 60);
        const minutes = totalMinutes % 60;
        const parts = [];
        if (days > 0) parts.push(days + 'd');
        if (hours > 0) parts.push(hours + 'h');
        if (minutes > 0 && (includeMinutesWithDays || days === 0)) parts.push(minutes + 'm');
        return parts.join(' ');
    }

    // ---------- Gantt timeline ----------
    if (window.ApexCharts) {
        document.querySelectorAll('[id^="gantt-chart-"]').forEach(function (el) {
            const raw = el.getAttribute('data-chart');
            if (!raw) return;
            const chartData = JSON.parse(atob(raw));
            if (!chartData || chartData.length === 0) return;

            const uniqueRows = [...new Set(chartData.map(d => d.x))].length;
            const isMobile = window.matchMedia('(max-width: 640px)').matches;
            const minDate = Math.min(...chartData.map(d => d.y[0]));
            const maxDate = Math.max(...chartData.map(d => d.y[1]));
            const rangeDays = (maxDate - minDate) / 86400000;
            const containerWidth = el.parentElement ? el.parentElement.clientWidth - 16 : 800;
            const chartWidth = Math.max(containerWidth, Math.ceil(rangeDays * 48));
            el.style.minWidth = chartWidth + 'px';

            new ApexCharts(el, {
                series: [{ name: 'Timeline', data: chartData }],
                chart: {
                    type: 'rangeBar',
                    width: chartWidth,
                    height: Math.max(140, uniqueRows * 56 + 70),
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    fontFamily: 'Inter, ui-sans-serif, system-ui, sans-serif',
                    foreColor: '#64748B',
                    animations: { enabled: true, speed: 400 }
                },
                plotOptions: {
                    bar: { horizontal: true, barHeight: '58%', rangeBarGroupRows: false, borderRadius: 6 }
                },
                colors: chartData.map(d => d.fillColor),
                fill: { opacity: 1 },
                stroke: { width: 0 },
                dataLabels: {
                    enabled: true,
                    formatter: function (val, opts) {
                        const d = opts.w.config.series[opts.seriesIndex].data[opts.dataPointIndex];
                        return durationParts(d.y[1] - d.y[0], false);
                    },
                    style: { fontSize: '12px', fontWeight: 600, colors: ['#FFFFFF'] },
                    dropShadow: { enabled: true, top: 0, left: 0, blur: 2, color: '#0F172A', opacity: 0.35 },
                    background: { enabled: false }
                },
                xaxis: {
                    type: 'datetime',
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: { fontSize: '12px', colors: '#94A3B8' },
                        datetimeFormatter: { day: 'MMM d', month: 'MMM d', year: 'MMM yyyy' }
                    }
                },
                yaxis: {
                    labels: {
                        maxWidth: isMobile ? 120 : 200,
                        style: { fontSize: '13px', fontWeight: 600, colors: '#334155' },
                        offsetX: 0
                    }
                },
                grid: {
                    borderColor: '#EEF2F7',
                    strokeDashArray: 4,
                    xaxis: { lines: { show: true } },
                    yaxis: { lines: { show: false } },
                    padding: { left: isMobile ? 8 : 20, right: isMobile ? 8 : 24 }
                },
                states: { hover: { filter: { type: 'darken', value: 0.9 } } },
                tooltip: {
                    custom: function (_opts) {
                        const d = _opts.w.config.series[_opts.seriesIndex].data[_opts.dataPointIndex];
                        const fmt = { month: 'short', day: 'numeric', year: 'numeric' };
                        const start = new Date(d.y[0]).toLocaleDateString('en-US', fmt);
                        const end = new Date(d.y[1]).toLocaleDateString('en-US', fmt);

                        let ticketHtml = '';
                        if (d.status === 'Ticked Task' && (d.ticketFrom || d.ticketDescription)) {
                            ticketHtml += '<div style="margin-top:10px;padding-top:10px;border-top:1px solid #F1F5F9">';
                            if (d.ticketFrom) {
                                ticketHtml += '<p style="font-size:12px;color:#334155"><b>Ticket from:</b> ' + esc(d.ticketFrom) + '</p>';
                            }
                            if (d.ticketDescription) {
                                ticketHtml += '<p style="font-size:12px;color:#64748B;margin-top:4px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden">' + esc(d.ticketDescription) + '</p>';
                            }
                            ticketHtml += '</div>';
                        }

                        return '<div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:14px 16px;box-shadow:0 12px 40px rgba(15,23,42,.14);max-width:280px;white-space:normal">' +
                            '<p style="font-weight:600;color:#0F172A;font-size:14px;margin-bottom:6px">' + esc(d.x) + '</p>' +
                            '<p style="display:flex;align-items:center;gap:6px;font-size:13px;color:#334155;font-weight:500">' +
                                '<span style="width:8px;height:8px;border-radius:999px;background:' + esc(d.fillColor) + '"></span>' + esc(d.status || '') + '</p>' +
                            '<p style="font-size:12px;color:#64748B;margin-top:4px">' + start + ' – ' + end + ' · ' + durationParts(d.y[1] - d.y[0], true) + '</p>' +
                            ticketHtml +
                            '</div>';
                    }
                }
            }).render();
        });
    }

    // ---------- Inline status change ----------
    document.querySelectorAll('.status-select').forEach(sel => {
        sel.addEventListener('change', function () {
            this.closest('.status-form').submit();
        });
    });

    // ---------- Project search + status filter ----------
    const search = document.querySelector('[data-project-search]');
    const chips = document.querySelectorAll('[data-status-filter]');
    const cards = document.querySelectorAll('[data-project-card]');
    const groups = document.querySelectorAll('[data-project-group]');
    const emptyState = document.querySelector('[data-project-empty]');
    let activeStatus = '';

    function applyFilters() {
        const q = (search?.value || '').trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const show = (!activeStatus || card.dataset.status === activeStatus) && (!q || card.dataset.search.includes(q));
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        groups.forEach(g => g.classList.toggle('hidden', !g.querySelector('[data-project-card]:not(.hidden)')));
        emptyState?.classList.toggle('hidden', visible > 0);
    }

    search?.addEventListener('input', applyFilters);
    chips.forEach(chip => chip.addEventListener('click', () => {
        activeStatus = chip.dataset.statusFilter;
        chips.forEach(c => c.setAttribute('aria-pressed', String(c === chip)));
        applyFilters();
    }));

    // ---------- Gantt → PDF export ----------
    async function exportGanttToPdf(targetId, titleText) {
        const chartEl = document.getElementById(targetId);
        if (!chartEl || !window.jspdf || !window.html2canvas) return;

        const wrap = chartEl.closest('.gantt-export-wrap') || chartEl.parentElement || chartEl;
        const fullWidth = Math.max(chartEl.scrollWidth || 0, chartEl.offsetWidth || 0, wrap.scrollWidth || 0, wrap.offsetWidth || 0);

        const tempHost = document.createElement('div');
        Object.assign(tempHost.style, { position: 'fixed', left: '-100000px', top: '0', width: fullWidth + 'px', background: '#ffffff', fontFamily: 'Inter, sans-serif' });

        const clone = wrap.cloneNode(true);
        clone.style.overflow = 'visible';
        clone.style.width = fullWidth + 'px';

        const exportHeader = document.createElement('div');
        Object.assign(exportHeader.style, { padding: '16px 16px 8px', display: 'flex', flexDirection: 'column', gap: '8px' });

        const title = document.createElement('div');
        Object.assign(title.style, { fontSize: '15px', fontWeight: '700', color: '#0D2577' });
        title.textContent = (titleText ? titleText + ' — ' : '') + 'Project Timeline';
        exportHeader.appendChild(title);

        const legend = document.getElementById('gantt-status-legend');
        if (legend) {
            const legendClone = legend.cloneNode(true);
            legendClone.removeAttribute('id');
            legendClone.className = '';
            Object.assign(legendClone.style, { display: 'flex', flexWrap: 'wrap', gap: '6px 14px', alignItems: 'center', fontSize: '11px' });
            exportHeader.appendChild(legendClone);
        }

        const exportBody = document.createElement('div');
        exportBody.style.padding = '0 12px 12px';
        exportBody.appendChild(clone);

        tempHost.appendChild(exportHeader);
        tempHost.appendChild(exportBody);
        document.body.appendChild(tempHost);

        await new Promise(r => requestAnimationFrame(() => r()));

        const canvas = await html2canvas(tempHost, {
            scale: 2, useCORS: true, backgroundColor: '#ffffff',
            width: fullWidth, windowWidth: fullWidth, scrollX: 0, scrollY: 0
        });
        document.body.removeChild(tempHost);

        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const ratio = Math.min(pageWidth / canvas.width, pageHeight / canvas.height);
        const imgWidth = canvas.width * ratio;
        const imgHeight = canvas.height * ratio;
        pdf.addImage(canvas.toDataURL('image/png'), 'PNG', (pageWidth - imgWidth) / 2, (pageHeight - imgHeight) / 2, imgWidth, imgHeight);
        pdf.save(`project-timeline-${targetId}.pdf`);
    }

    document.querySelectorAll('.export-gantt-pdf').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const label = this.querySelector('span');
            const original = label ? label.textContent : '';
            this.disabled = true;
            if (label) label.textContent = 'Exporting…';
            try {
                await exportGanttToPdf(this.getAttribute('data-target-id'), this.getAttribute('data-title') || '');
            } finally {
                this.disabled = false;
                if (label) label.textContent = original;
            }
        });
    });
})();
</script>
@endpush
@endonce
