/**
 * Sales analytics chart (ApexCharts). Shared by the admin Revenue page and the author Sales page.
 *
 * Markup: <div data-sales-analytics data-points='[...]' data-labels='{"net":"Commission",...}' data-color="#2366F5">
 *           <button data-metric="net">…</button> … <div data-chart></div>
 *         </div>
 * One series, one axis; the metric buttons swap what is plotted.
 */
(function () {
  'use strict';

  const money = (v) => '$' + Number(v).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const fmt = (metric, v) => (metric === 'sales' ? Number(v).toLocaleString() : money(v));

  function init(root) {
    if (root.dataset.ready || typeof ApexCharts === 'undefined') return;
    root.dataset.ready = '1';

    const points = JSON.parse(root.dataset.points || '[]');
    const labels = JSON.parse(root.dataset.labels || '{}');
    const color = root.dataset.color || '#2366F5';
    const target = root.querySelector('[data-chart]');
    let metric = root.dataset.metric || 'net';

    const seriesFor = (m) => [{ name: labels[m] || m, data: points.map((p) => p[m]) }];

    const chart = new ApexCharts(target, {
      chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'inherit', animations: { speed: 250 } },
      series: seriesFor(metric),
      colors: [color],
      plotOptions: { bar: { columnWidth: points.length > 20 ? '70%' : '55%', borderRadius: 4, borderRadiusApplication: 'end' } },
      dataLabels: { enabled: false },
      grid: { borderColor: 'rgba(120,130,150,.18)', strokeDashArray: 3, yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } },
      xaxis: {
        categories: points.map((p) => p.label),
        labels: { rotate: -45, hideOverlappingLabels: true, style: { colors: '#6b7280', fontSize: '11px' } },
        axisBorder: { show: false }, axisTicks: { show: false },
        tickAmount: points.length > 15 ? 10 : undefined,
      },
      yaxis: { min: 0, forceNiceScale: true, labels: { style: { colors: '#6b7280' }, formatter: (v) => (metric === 'sales' ? Math.round(v) : '$' + Math.round(v).toLocaleString()) } },
      states: { hover: { filter: { type: 'darken', value: 0.85 } } },
      tooltip: {
        theme: 'light',
        y: {
          formatter: (v, { dataPointIndex }) => {
            const p = points[dataPointIndex];
            const change = p[metric + '_change'];
            const delta = change === null || change === undefined ? '' : ` · ${change >= 0 ? '▲' : '▼'} ${Math.abs(change)}% vs prev.`;
            return `${fmt(metric, v)} (${p[metric + '_share']}% of period)${delta}`;
          },
        },
      },
      noData: { text: 'No sales in this period' },
    });
    chart.render();

    root.querySelectorAll('[data-metric]').forEach((btn) => {
      btn.addEventListener('click', () => {
        metric = btn.dataset.metric;
        root.querySelectorAll('[data-metric]').forEach((b) => b.classList.toggle('active', b === btn));
        root.querySelectorAll('[data-metric-col]').forEach((el) => (el.hidden = el.dataset.metricCol !== metric));
        chart.updateSeries(seriesFor(metric));
      });
    });
  }

  const boot = () => document.querySelectorAll('[data-sales-analytics]').forEach(init);
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
})();
