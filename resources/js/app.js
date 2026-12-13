/* Perilaku kecil yang diperlukan tampilan: ikon Lucide, drawer sidebar, toast. */

document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const sidebar = document.getElementById('sidebar');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggle = document.querySelector('[data-sidebar-toggle]');

    function tutupSidebar() {
        if (sidebar) sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            const akanDibuka = !sidebar.classList.contains('is-open');
            sidebar.classList.toggle('is-open', akanDibuka);
            if (backdrop) backdrop.classList.toggle('is-open', akanDibuka);
            document.body.style.overflow = akanDibuka ? 'hidden' : '';
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', tutupSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') tutupSidebar();
    });

    function sembunyikanToast(element) {
        element.classList.add('is-leaving');
        window.setTimeout(function () {
            element.remove();
        }, 200);
    }

    document.querySelectorAll('[data-toast]').forEach(function (toast) {
        const timer = window.setTimeout(function () {
            sembunyikanToast(toast);
        }, 5000);

        const tombol = toast.querySelector('[data-toast-close]');
        if (tombol) {
            tombol.addEventListener('click', function () {
                window.clearTimeout(timer);
                sembunyikanToast(toast);
            });
        }
    });
});
