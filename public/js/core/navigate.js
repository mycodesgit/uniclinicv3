/**
 * Page lifecycle for wire:navigate (same setup as misco-app).
 *
 * wire:navigate swaps <body> without reloading the window, so anything a page
 * registers outside its own DOM (document handlers, timers, observers)
 * survives into the next page unless it is removed. This file removes it, and
 * repairs the parts of the layout that a body swap would otherwise reset.
 *
 * Page scripts use:
 *   $(document).on('click.page', ...)   removed automatically on leave
 *   AppPage.onLeave(fn)                 anything else (timers, charts, ...)
 *   AppPage.visit(url)                  go to a page without reloading
 *   onPageReady(fn)                     instead of DOMContentLoaded
 */
(function () {
    var leaveCallbacks = [];

    window.AppPage = {
        onLeave: function (callback) {
            leaveCallbacks.push(callback);
        },

        // Go to a page from code, without reloading
        visit: function (url) {
            if (window.Livewire && window.Livewire.navigate) {
                window.Livewire.navigate(url);
            } else {
                window.location.href = url;
            }
        },
    };

    function runLeaveCallbacks() {
        var callbacks = leaveCallbacks;
        leaveCallbacks = [];

        callbacks.forEach(function (callback) {
            try {
                callback();
            } catch (e) {
                console.warn('[navigate] Page cleanup failed:', e);
            }
        });

        $(document).off('.page');
    }

    // The Back button restores a saved copy of this page's HTML and runs its
    // scripts again. Undo every plugin first, or that copy would be initialized
    // twice (duplicate DataTable search boxes, duplicate Select2 inputs).
    function undoPlugins() {
        try {
            if ($.fn.dataTable) {
                $.fn.dataTable.tables({ api: true }).destroy();
            }
        } catch (e) {
            console.warn('[navigate] DataTables cleanup failed:', e);
        }

        try {
            if ($.fn.select2) {
                $('select.select2-hidden-accessible').select2('destroy');
            }
        } catch (e) {
            console.warn('[navigate] Select2 cleanup failed:', e);
        }

        // Left in <body> by plugins and open modals
        $('.modal-backdrop, .swal2-container').remove();
        $('.modal.show').removeClass('show').css('display', '');
        $('body').removeClass('modal-open swal2-shown swal2-height-auto').css({ overflow: '', paddingRight: '' });
    }

    // The main area and topbar make room for the sidebar at its current width.
    // The sidebar is persisted, so it holds the real state: main.js toggles
    // "full" only on the #content of the first page, which a swap replaces.
    function syncLayoutWidth() {
        var sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        var narrow = sidebar.classList.contains('collapsed');
        ['content', 'topbar'].forEach(function (id) {
            var element = document.getElementById(id);
            if (element) element.classList.toggle('full', narrow);
        });
    }

    function closeMobileSidebar() {
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('overlay');
        if (sidebar) sidebar.classList.remove('mobile-show');
        if (overlay) overlay.classList.remove('show');
    }

    // The persisted sidebar keeps the classes it was first rendered with. Each
    // page says which link is active in <body data-active-nav>, worked out on
    // the server (a details page belongs under its list's link).
    function highlightCurrentLink() {
        var active = document.body.dataset.activeNav || '';

        document.querySelectorAll('.sidebar .nav-link[data-nav]').forEach(function (link) {
            link.classList.toggle('active', link.dataset.nav === active);
        });
    }

    // Files open in the browser as files, not as pages of this app
    function isFileLink(url) {
        return /\.[a-z0-9]{2,5}$/i.test(url.pathname);
    }

    function isAppUrl(url) {
        return url.origin === window.location.origin && !isFileLink(url);
    }

    // Every in-app link goes through Livewire, including ones rendered later by
    // DataTables. On window, so it runs after handlers on document and can see
    // whether one of them already handled the click.
    // Add data-no-navigate to a link to opt it out (e.g. logout).
    window.addEventListener('click', function (event) {
        if (event.defaultPrevented || event.button !== 0) return;
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        var link = event.target.closest ? event.target.closest('a[href]') : null;
        if (!link || link.hasAttribute('wire:navigate') || link.hasAttribute('data-no-navigate')) return;
        if (link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
        if (link.getAttribute('href').charAt(0) === '#') return;
        if (!isAppUrl(link)) return;

        // A link to a spot on this same page
        if (link.hash && link.pathname === window.location.pathname && link.search === window.location.search) return;

        event.preventDefault();
        window.AppPage.visit(link.href);
    });

    // GET forms (report filters, searches) load their result page the same way.
    // Forms that a script handles (AJAX, validation errors) prevent the default
    // submit first, so they are left alone. POST forms keep a normal submit.
    window.addEventListener('submit', function (event) {
        var form = event.target;
        if (event.defaultPrevented || !(form instanceof HTMLFormElement)) return;
        if (form.hasAttribute('data-no-navigate')) return;
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') return;

        var target = (event.submitter && event.submitter.getAttribute('formtarget')) || form.target;
        if (target && target !== '_self') return;

        var url = new URL(form.action || window.location.href, window.location.href);
        if (!isAppUrl(url)) return;

        var data;
        try {
            data = new FormData(form, event.submitter || undefined);
        } catch (e) {
            data = new FormData(form);
        }

        var params = new URLSearchParams();
        data.forEach(function (value, key) {
            if (typeof value === 'string') params.append(key, value);
        });

        url.search = params.toString();
        url.hash = '';

        event.preventDefault();
        window.AppPage.visit(url.toString());
    });

    document.addEventListener('livewire:navigating', function (event) {
        runLeaveCallbacks();
        undoPlugins();
        closeMobileSidebar();

        // Runs before the browser paints the new page
        if (event.detail && event.detail.onSwap) {
            event.detail.onSwap(syncLayoutWidth);
        }
    });

    document.addEventListener('livewire:navigated', function () {
        // An expired session redirects to the login page, which has no layout
        if (!document.getElementById('topbar')) {
            window.location.reload();
            return;
        }

        syncLayoutWidth();
        highlightCurrentLink();
    });

    // Sidebar toggle button: keep the main area in step with the sidebar width
    var sidebar = document.getElementById('sidebar');
    if (sidebar) {
        new MutationObserver(function () {
            syncLayoutWidth();
            window.dispatchEvent(new Event('resize'));
        }).observe(sidebar, { attributes: true, attributeFilter: ['class'] });
    }
})();
