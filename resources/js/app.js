import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import Chart from 'chart.js/auto';

window.Chart = Chart;

Alpine.plugin(collapse);

window.Alpine = Alpine;

Alpine.start();

function enhanceSystemTables() {
    document.querySelectorAll('table').forEach((table, tableIndex) => {
        if (table.dataset.aiqEnhanced === 'true') return;
        table.dataset.aiqEnhanced = 'true';

        const wrapper = table.closest('.overflow-x-auto') || table.parentElement;
        if (wrapper) {
            wrapper.classList.add('aiq-table-scroll');
        }

        table.classList.add('aiq-data-table');

        const thead = table.tHead;
        const tbody = table.tBodies[0];
        if (!thead || !tbody) return;

        const toolbar = document.createElement('div');
        toolbar.className = 'aiq-table-toolbar flex flex-wrap items-center gap-2 p-3 border-b border-slate-200 bg-white print-hidden';
        toolbar.innerHTML = `
            <input type="search" class="aiq-table-search w-full sm:w-64 rounded-lg border-slate-300 text-sm" placeholder="Search this table..." aria-label="Global table search">
            <select class="aiq-table-page-size rounded-lg border-slate-300 text-sm" aria-label="Rows per page">
                <option value="10">10 rows</option>
                <option value="15">15 rows</option>
                <option value="20" selected>20 rows</option>
                <option value="50">50 rows</option>
                <option value="all">All rows</option>
            </select>
            <button type="button" data-export="csv" class="aiq-table-action">CSV</button>
            <button type="button" data-export="excel" class="aiq-table-action">Excel</button>
            <button type="button" data-export="pdf" class="aiq-table-action">PDF</button>
            <button type="button" data-export="print" class="aiq-table-action">Print</button>
            <span class="aiq-table-count ml-auto text-xs font-semibold text-slate-500"></span>`;

        const container = table.closest('.overflow-x-auto') || table.parentElement;
        container?.insertBefore(toolbar, table);

        const headers = Array.from(thead.rows[0]?.cells || []);
        headers.forEach((th, columnIndex) => {
            th.classList.add('aiq-sortable');
            th.dataset.columnIndex = String(columnIndex);
            th.setAttribute('aria-sort', 'none');

            const label = document.createTextNode('');
            th.prepend(label);

            th.addEventListener('click', () => {
                const rows = Array.from(tbody.rows);
                const ascending = th.dataset.sortDirection !== 'asc';
                headers.forEach((header) => {
                    header.dataset.sortDirection = '';
                    header.setAttribute('aria-sort', 'none');
                });
                th.dataset.sortDirection = ascending ? 'asc' : 'desc';
                th.setAttribute('aria-sort', ascending ? 'ascending' : 'descending');

                rows.sort((a, b) => {
                    const aText = a.cells[columnIndex]?.innerText.trim() || '';
                    const bText = b.cells[columnIndex]?.innerText.trim() || '';
                    const aNumber = Number(aText.replace(/[^0-9.-]/g, ''));
                    const bNumber = Number(bText.replace(/[^0-9.-]/g, ''));
                    const numeric = aText !== '' && bText !== '' && Number.isFinite(aNumber) && Number.isFinite(bNumber) && /^-?[0-9,.%$]+$/.test(aText);
                    const result = numeric ? aNumber - bNumber : aText.localeCompare(bText, undefined, { numeric: true, sensitivity: 'base' });
                    return ascending ? result : -result;
                });

                rows.forEach((row) => tbody.appendChild(row));
                applyFilters();
            });

            th.title = 'Sort by ' + th.textContent.trim();
        });

        const filterRow = thead.insertRow(1);
        filterRow.className = 'aiq-column-filters print-hidden';
        headers.forEach((header) => {
            const cell = document.createElement('th');
            cell.className = 'px-2 py-2 bg-slate-50';
            cell.innerHTML = `<input type="search" class="aiq-column-filter w-full rounded-md border-slate-300 text-xs" placeholder="Filter ${header.textContent.trim()}" aria-label="Filter ${header.textContent.trim()}">`;
            filterRow.appendChild(cell);
        });

        headers.forEach((header, index) => {
            const sample = Array.from(tbody.rows).slice(0, 10).map((row) => row.cells[index]?.innerText.trim() || '');
            const numeric = sample.length > 0 && sample.every((text) => /^[-+]?[$€₱]?[\d,.]+%?$/.test(text));
            if (numeric) {
                header.dataset.numeric = 'true';
                Array.from(tbody.rows).forEach((row) => {
                    row.cells[index]?.setAttribute('data-numeric', 'true');
                });
            }
        });

        let currentPage = 1;

        function visibleRows() {
            return Array.from(tbody.rows).filter((row) => row.dataset.aiqHidden !== 'true');
        }

        function applyFilters() {
            const globalSearch = toolbar.querySelector('.aiq-table-search').value.toLowerCase().trim();
            const columnInputs = Array.from(filterRow.querySelectorAll('.aiq-column-filter'));

            Array.from(tbody.rows).forEach((row) => {
                const globalMatch = !globalSearch || row.innerText.toLowerCase().includes(globalSearch);
                const columnMatch = columnInputs.every((input, index) => {
                    const value = input.value.toLowerCase().trim();
                    return !value || (row.cells[index]?.innerText.toLowerCase().includes(value) ?? false);
                });
                row.dataset.aiqHidden = globalMatch && columnMatch ? 'false' : 'true';
                row.style.display = globalMatch && columnMatch ? '' : 'none';
            });

            paginate();
        }

        function paginate() {
            const matching = visibleRows();
            const pageSizeValue = toolbar.querySelector('.aiq-table-page-size').value;
            const pageSize = pageSizeValue === 'all' ? matching.length || 1 : Number(pageSizeValue);
            const pageCount = Math.max(1, Math.ceil(matching.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);

            matching.forEach((row, index) => {
                row.style.display = pageSizeValue === 'all' || (index >= (currentPage - 1) * pageSize && index < currentPage * pageSize) ? '' : 'none';
            });

            let pager = container?.querySelector('.aiq-table-pager');
            if (!pager) {
                pager = document.createElement('div');
                pager.className = 'aiq-table-pager flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 p-3 print-hidden';
                container?.appendChild(pager);
            }
            pager.innerHTML = `<button type="button" data-page="prev" ${currentPage === 1 ? 'disabled' : ''}>Previous</button><span class="text-xs font-semibold text-slate-500">Page ${currentPage} of ${pageCount}</span><button type="button" data-page="next" ${currentPage === pageCount ? 'disabled' : ''}>Next</button>`;
            pager.querySelectorAll('button').forEach((button) => {
                button.className = 'rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600 disabled:cursor-not-allowed disabled:opacity-40';
            });

            toolbar.querySelector('.aiq-table-count').textContent = `${matching.length} matching row${matching.length === 1 ? '' : 's'}`;
        }

        toolbar.querySelector('.aiq-table-search').addEventListener('input', () => { currentPage = 1; applyFilters(); });
        toolbar.querySelector('.aiq-table-page-size').addEventListener('change', () => { currentPage = 1; paginate(); });
        filterRow.querySelectorAll('.aiq-column-filter').forEach((input) => input.addEventListener('input', () => { currentPage = 1; applyFilters(); }));
        toolbar.parentElement?.addEventListener('click', (event) => {
            const target = event.target.closest('[data-page]');
            if (!target) return;
            currentPage += target.dataset.page === 'next' ? 1 : -1;
            paginate();
        });

        toolbar.querySelectorAll('[data-export]').forEach((button) => {
            button.addEventListener('click', () => exportTable(button.dataset.export, table));
        });

        paginate();
    });
}

function tableText(cell) {
    return (cell?.innerText || '').replace(/\s+/g, ' ').trim();
}

function getExportRows(table) {
    return Array.from(table.rows).filter((row) => !row.classList.contains('aiq-column-filters') && row.style.display !== 'none');
}

function downloadFile(filename, content, type) {
    const blob = new Blob([content], { type });
    const url = typeof URL.createObjectURL === 'function' ? URL.createObjectURL(blob) : null;
    if (!url) return;
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
}

function exportTable(format, table) {
    if (format === 'print' || format === 'pdf') {
        document.body.classList.add(format === 'pdf' ? 'aiq-pdf-export' : 'aiq-print-export');
        window.print();
        setTimeout(() => document.body.classList.remove('aiq-pdf-export', 'aiq-print-export'), 500);
        return;
    }

    const rows = getExportRows(table).map((row) => Array.from(row.cells).map(tableText));
    const safeRows = rows.map((row) => row.map((value) => `"${value.replaceAll('"', '""')}"`).join(format === 'excel' ? '\t' : ','));

    if (format === 'excel') {
        downloadFile('table-data.xls', `<html><body><table>${table.rows[0] ? `<tr>${Array.from(table.rows[0].cells).map((cell) => `<th>${tableText(cell)}</th>`).join('')}</tr>` : ''}${rows.slice(1).map((row) => `<tr>${row.map((value) => `<td>${value.replaceAll('&', '&amp;').replaceAll('<', '&lt;')}</td>`).join('')}</tr>`).join('')}</table></body></html>`, 'application/vnd.ms-excel;charset=utf-8');
        return;
    }

    downloadFile('table-data.csv', '\uFEFF' + safeRows.join('\r\n'), 'text/csv;charset=utf-8');
}

function initializeAnalyticsCharts() {
    const examCanvas = document.getElementById('teacherExamChart');
    const outcomeCanvas = document.getElementById('teacherOutcomeChart');
    if (!examCanvas && !outcomeCanvas) return;

    if (!window.Chart) {
        window.requestAnimationFrame(initializeAnalyticsCharts);
        return;
    }

    if (window.__teacherAnalyticsChartsInitialized) return;
    window.__teacherAnalyticsChartsInitialized = true;

    const examLabels = JSON.parse(examCanvas?.dataset.labels || '[]');
    const examAverage = JSON.parse(examCanvas?.dataset.average || '[]');
    const examHighest = JSON.parse(examCanvas?.dataset.highest || '[]');
    const examLowest = JSON.parse(examCanvas?.dataset.lowest || '[]');

    if (examCanvas) {
        if (examLabels.length === 0) {
            examCanvas.classList.add('hidden');
            document.getElementById('teacherExamChartEmpty')?.classList.remove('hidden');
            document.getElementById('teacherExamChartEmpty')?.classList.add('flex');
        } else {
            const chartData = (type) => {
                if (['pie', 'doughnut'].includes(type)) {
                    return {
                        labels: ['Average', 'Highest', 'Lowest'],
                        datasets: [{
                            data: [Number(examCanvas.dataset.overallAverage || 0), Number(examCanvas.dataset.overallHighest || 0), Number(examCanvas.dataset.overallLowest || 0)],
                            backgroundColor: ['#7047df', '#10b981', '#f43f5e'],
                        }],
                    };
                }

                return {
                    labels: examLabels,
                    datasets: [
                        { label: 'Average', data: examAverage, backgroundColor: '#7047df', borderColor: '#7047df', borderWidth: 2 },
                        { label: 'Highest', data: examHighest, backgroundColor: '#10b981', borderColor: '#10b981', borderWidth: 2 },
                        { label: 'Lowest', data: examLowest, backgroundColor: '#f43f5e', borderColor: '#f43f5e', borderWidth: 2 },
                    ],
                };
            };

            const chart = new window.Chart(examCanvas, {
                type: 'bar',
                data: chartData('bar'),
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, suggestedMax: 100, ticks: { callback: value => value + '%' } } },
                    plugins: { legend: { position: 'bottom' } },
                },
            });

            document.querySelector('[x-model="chartType"]')?.addEventListener('change', (event) => {
                chart.config.type = event.target.value;
                chart.data = chartData(event.target.value);
                chart.options.scales = ['pie', 'doughnut'].includes(event.target.value) ? {} : { y: { beginAtZero: true, suggestedMax: 100 } };
                chart.update();
            });
        }
    }

    if (outcomeCanvas) {
        const passed = Number(outcomeCanvas.dataset.passed || 0);
        const failed = Number(outcomeCanvas.dataset.failed || 0);
        if (passed + failed === 0) {
            outcomeCanvas.classList.add('hidden');
        } else {
            new window.Chart(outcomeCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Passed', 'Failed'],
                    datasets: [{ data: [passed, failed], backgroundColor: ['#10b981', '#f43f5e'], borderWidth: 0 }],
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' } } },
            });
        }
    }
}

function initializeAdminAnalyticsCharts() {
    const dataElement = document.getElementById('adminAnalyticsChartData');
    const data = window.adminAnalyticsCharts || (dataElement ? JSON.parse(dataElement.dataset.charts || '{}') : null);
    if (!data) return;

    if (!window.Chart) {
        window.requestAnimationFrame(initializeAdminAnalyticsCharts);
        return;
    }

    if (window.__adminAnalyticsChartsInitialized) return;
    window.__adminAnalyticsChartsInitialized = true;

    const palette = ['#4f46e5', '#7c3aed', '#0ea5e9', '#10b981', '#f59e0b', '#f43f5e', '#14b8a6', '#8b5cf6', '#f97316', '#06b6d4', '#84cc16', '#ec4899'];
    const chartDefinitions = [
        {
            id: 'adminDepartmentPerformanceChart',
            labels: data.departments.labels,
            datasets: [{ label: 'Average score', data: data.departments.averages, backgroundColor: '#4f46e5', borderRadius: 8 }],
            options: { scales: { y: { beginAtZero: true, max: 100, ticks: { callback: value => value + '%' } } } },
        },
        {
            id: 'adminDepartmentParticipationChart',
            labels: data.departments.labels,
            datasets: [
                { label: 'Students', data: data.departments.students, backgroundColor: '#7c3aed', borderRadius: 8 },
                { label: 'Completed attempts', data: data.departments.attempts, backgroundColor: '#0ea5e9', borderRadius: 8 },
            ],
            options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
        },
        {
            id: 'adminClassPerformanceChart',
            labels: data.classes.labels,
            datasets: [{ label: 'Average score', data: data.classes.averages, backgroundColor: '#10b981', borderRadius: 8 }],
            options: { indexAxis: 'y', scales: { x: { beginAtZero: true, max: 100, ticks: { callback: value => value + '%' } } } },
        },
        {
            id: 'adminSubjectPerformanceChart',
            labels: data.subjects.labels,
            datasets: [{ label: 'Average score', data: data.subjects.averages, backgroundColor: '#f59e0b', borderRadius: 8 }],
            options: { scales: { y: { beginAtZero: true, max: 100, ticks: { callback: value => value + '%' } } } },
        },
        {
            id: 'adminScoreDistributionChart',
            type: 'doughnut',
            labels: data.distribution.labels,
            datasets: [{ label: 'Completed attempts', data: data.distribution.values, backgroundColor: palette, borderWidth: 0 }],
            options: { cutout: '62%' },
        },
        {
            id: 'adminMonthlyTrendChart',
            type: 'line',
            labels: data.trend.labels,
            datasets: [{ label: 'Average score', data: data.trend.averages, borderColor: '#4f46e5', backgroundColor: '#4f46e522', fill: true, tension: 0.35, pointRadius: 3 }],
            options: { scales: { y: { beginAtZero: true, max: 100, ticks: { callback: value => value + '%' } } } },
        },
    ];

    chartDefinitions.forEach(({ id, type = 'bar', labels, datasets, options = {} }) => {
        const canvas = document.getElementById(id);
        if (!canvas) return;

        const hasValues = datasets.some(dataset => dataset.data.some(value => Number(value) > 0));
        if (!labels.length || !hasValues) {
            canvas.classList.add('hidden');
            const emptyMessage = document.getElementById(id + 'Empty');
            emptyMessage?.classList.remove('hidden');
            emptyMessage?.classList.add('flex');
            return;
        }

        new window.Chart(canvas, {
            type,
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: ['doughnut', 'pie'].includes(type) ? {} : options.scales,
                ...options,
            },
        });
    });
}

function preventDuplicateSubmit() {
    document.querySelectorAll('form').forEach((form) => {
        if (form.dataset.aiqSubmitGuard === 'true') return;
        form.dataset.aiqSubmitGuard = 'true';
        form.addEventListener('submit', () => {
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
                button.disabled = true;
                button.classList.add('opacity-70', 'cursor-wait');
            });
        });
    });
}

window.addEventListener('DOMContentLoaded', () => {
    preventDuplicateSubmit();
    setTimeout(enhanceSystemTables, 0);
    setTimeout(initializeAnalyticsCharts, 0);
    setTimeout(initializeAdminAnalyticsCharts, 0);
});

window.addEventListener('load', () => {
    setTimeout(enhanceSystemTables, 100);
});