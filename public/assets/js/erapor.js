(function () {
    const wrapper = document.getElementById('appWrapper');
    const sidebar = document.getElementById('sidebarWrapper');
    const sidebarScroll = document.getElementById('sidebarScroll');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const mobileBtn = document.getElementById('mobileToggleBtn');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggleBtn && wrapper) {
        toggleBtn.addEventListener('click', function () {
            wrapper.classList.toggle('toggled');
            const icon = toggleBtn.querySelector('i');
            if (icon) {
                icon.className = wrapper.classList.contains('toggled') ? 'bx bx-arrow-to-right' : 'bx bx-arrow-to-left';
            }
        });
    }
    if (mobileBtn && wrapper) {
        mobileBtn.addEventListener('click', function () {
            wrapper.classList.toggle('toggled');
        });
    }
    if (overlay && wrapper) {
        overlay.addEventListener('click', function () {
            wrapper.classList.remove('toggled');
        });
    }
    if (sidebar && wrapper) {
        sidebar.addEventListener('mouseenter', function () {
            if (wrapper.classList.contains('toggled')) wrapper.classList.add('sidebar-hovered');
        });
        sidebar.addEventListener('mouseleave', function () {
            wrapper.classList.remove('sidebar-hovered');
        });
    }

    // Keep active menu item visible and scroll smoothly when a dropdown opens
    if (sidebarScroll) {
        const activeItem = sidebarScroll.querySelector('a.active');
        if (activeItem) {
            setTimeout(() => activeItem.scrollIntoView({ block: 'nearest' }), 60);
        }
        sidebarScroll.querySelectorAll('.collapse').forEach(function (el) {
            el.addEventListener('shown.bs.collapse', function () {
                const parentLi = el.closest('li');
                if (parentLi) {
                    const rect = parentLi.getBoundingClientRect();
                    const sRect = sidebarScroll.getBoundingClientRect();
                    if (rect.bottom > sRect.bottom) {
                        sidebarScroll.scrollBy({ top: Math.min(rect.bottom - sRect.bottom + 16, 260), behavior: 'smooth' });
                    }
                }
            });
        });
    }

    // Theme switcher persistence
    const html = document.documentElement;
    const savedTheme = localStorage.getItem('erapor_theme') || 'sd-theme';
    function applyTheme(theme) {
        html.classList.remove('sd-theme', 'light-theme', 'semi-dark', 'dark-theme');
        html.classList.add(theme);
        localStorage.setItem('erapor_theme', theme);
        document.querySelectorAll('.theme-radio').forEach(r => { r.checked = (r.value === theme); });
    }
    applyTheme(savedTheme);
    document.querySelectorAll('.theme-radio').forEach(r => {
        r.addEventListener('change', () => applyTheme(r.value));
    });
    const resetBtn = document.getElementById('resetThemeBtn');
    if (resetBtn) resetBtn.addEventListener('click', () => applyTheme('sd-theme'));

    // Lightweight DataTables-style Search, Show Rows, Pagination & CSV Export for .erapor-dt tables
    document.querySelectorAll('table.erapor-dt').forEach(function (table) {
        const tbody = table.querySelector('tbody');
        if (!tbody) return;
        const allRows = Array.from(tbody.querySelectorAll('tr')).filter(tr => !tr.querySelector('td[colspan]'));
        if (allRows.length === 0) return;

        let pageSize = parseInt(table.dataset.pageSize || '15', 10);
        let currentPage = 1;
        let query = '';

        const toolbar = document.createElement('div');
        toolbar.className = 'erapor-dt-toolbar no-print';
        toolbar.innerHTML = `
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-outline-secondary dt-copy">Copy</button>
                <button type="button" class="btn btn-sm btn-outline-success dt-csv">Excel/CSV</button>
                <button type="button" class="btn btn-sm btn-outline-dark dt-print">Print</button>
                <select class="form-select form-select-sm dt-len" style="width:auto;">
                    <option value="15" ${pageSize === 15 ? 'selected' : ''}>Show 15 rows</option>
                    <option value="25" ${pageSize === 25 ? 'selected' : ''}>Show 25 rows</option>
                    <option value="50" ${pageSize === 50 ? 'selected' : ''}>Show 50 rows</option>
                    <option value="100" ${pageSize === 100 ? 'selected' : ''}>Show 100 rows</option>
                    <option value="-1">Show all</option>
                </select>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label class="small mb-0">Search:</label>
                <input type="search" class="form-control form-control-sm dt-search" placeholder="Cari data..." style="width:200px;">
            </div>
        `;

        const footer = document.createElement('div');
        footer.className = 'erapor-dt-footer no-print';
        footer.innerHTML = `<div class="text-muted dt-info"></div><nav><ul class="pagination pagination-sm mb-0 dt-pager"></ul></nav>`;

        const container = table.closest('.table-responsive') || table.parentElement;
        container.parentElement.insertBefore(toolbar, container);
        container.parentElement.insertBefore(footer, container.nextSibling);

        const lenSelect = toolbar.querySelector('.dt-len');
        const searchInput = toolbar.querySelector('.dt-search');
        const infoEl = footer.querySelector('.dt-info');
        const pagerEl = footer.querySelector('.dt-pager');

        function filteredRows() {
            if (!query) return allRows;
            const q = query.toLowerCase();
            return allRows.filter(tr => tr.textContent.toLowerCase().includes(q));
        }

        function render() {
            const rows = filteredRows();
            const total = rows.length;
            const size = pageSize === -1 ? Math.max(total, 1) : pageSize;
            const totalPages = Math.max(1, Math.ceil(total / size));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * size;
            const end = start + size;

            allRows.forEach(tr => tr.style.display = 'none');
            rows.slice(start, end).forEach(tr => tr.style.display = '');

            const showFrom = total === 0 ? 0 : start + 1;
            const showTo = Math.min(end, total);
            infoEl.textContent = `Showing ${showFrom} to ${showTo} of ${total} entries`;

            pagerEl.innerHTML = '';
            const mkBtn = (label, page, disabled, active) => {
                const li = document.createElement('li');
                li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
                const a = document.createElement('a');
                a.className = 'page-link';
                a.href = '#';
                a.textContent = label;
                a.addEventListener('click', e => {
                    e.preventDefault();
                    if (!disabled && page !== currentPage) { currentPage = page; render(); }
                });
                li.appendChild(a);
                return li;
            };
            pagerEl.appendChild(mkBtn('Prev', currentPage - 1, currentPage <= 1, false));
            const maxButtons = 5;
            let pStart = Math.max(1, currentPage - 2);
            let pEnd = Math.min(totalPages, pStart + maxButtons - 1);
            pStart = Math.max(1, pEnd - maxButtons + 1);
            for (let p = pStart; p <= pEnd; p++) {
                pagerEl.appendChild(mkBtn(String(p), p, false, p === currentPage));
            }
            pagerEl.appendChild(mkBtn('Next', currentPage + 1, currentPage >= totalPages, false));
        }

        lenSelect.addEventListener('change', () => { pageSize = parseInt(lenSelect.value, 10); currentPage = 1; render(); });
        searchInput.addEventListener('input', () => { query = searchInput.value.trim(); currentPage = 1; render(); });

        function tableToArray() {
            const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.innerText.trim());
            const rows = filteredRows().map(tr => Array.from(tr.children).map(td => td.innerText.replace(/\s+/g, ' ').trim()));
            return [headers, ...rows];
        }

        toolbar.querySelector('.dt-copy').addEventListener('click', () => {
            const txt = tableToArray().map(r => r.join('\t')).join('\n');
            navigator.clipboard?.writeText(txt);
        });
        toolbar.querySelector('.dt-csv').addEventListener('click', () => {
            const csv = tableToArray().map(r => r.map(c => '"' + c.replace(/"/g, '""') + '"').join(',')).join('\n');
            const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = (document.title.split('-')[0].trim() || 'export') + '.csv';
            a.click();
        });
        toolbar.querySelector('.dt-print').addEventListener('click', () => window.print());

        render();
    });
})();
