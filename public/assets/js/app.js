(function () {
    'use strict';

    const THEME_KEY = 'erp-theme';

    function getStoredTheme() {
        return localStorage.getItem(THEME_KEY) || 'light';
    }

    function setTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem(THEME_KEY, theme);
        const icon = document.getElementById('themeIcon');
        if (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
    }

    function initTheme() {
        setTheme(getStoredTheme());
        const toggle = document.getElementById('themeToggle');
        if (toggle) {
            toggle.addEventListener('click', function () {
                setTheme(getStoredTheme() === 'dark' ? 'light' : 'dark');
            });
        }
    }

    function initSidebar() {
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (toggle && sidebar) {
            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('show');
                overlay?.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function () {
                sidebar?.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    }

    function initDataTables() {
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            $('.datatable').each(function () {
                if (!$.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable({
                        responsive: true,
                        pageLength: 15,
                        order: [],
                        language: {
                            search: '',
                            searchPlaceholder: 'Search...',
                            lengthMenu: 'Show _MENU_ entries'
                        },
                        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
                    });
                }
            });
        }
    }

    function initNotifications() {
        const badge = document.getElementById('notificationBadge');
        if (!badge) return;

        fetch(badge.dataset.url || '/notifications/unread-count', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                const count = data.count || 0;
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }
            })
            .catch(function () {});
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initSidebar();
        initDataTables();
        initNotifications();
    });
})();
