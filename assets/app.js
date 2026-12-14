document.addEventListener('click', function (event) {
    const toggle = event.target.closest('.nav-toggle');
    if (toggle) {
        const open = document.body.classList.toggle('sidebar-open');
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
        return;
    }
    if (event.target.closest('.sidebar-overlay')) {
        document.body.classList.remove('sidebar-open');
        const button = document.querySelector('.nav-toggle');
        if (button) { button.setAttribute('aria-expanded', 'false'); button.setAttribute('aria-label', 'Buka navigasi'); }
        return;
    }
    if (event.target.closest('.sidebar-link')) {
        document.body.classList.remove('sidebar-open');
        const button = document.querySelector('.nav-toggle');
        if (button) { button.setAttribute('aria-expanded', 'false'); button.setAttribute('aria-label', 'Buka navigasi'); }
    }
    const link = event.target.closest('[data-confirm]');
    if (link && !window.confirm(link.dataset.confirm)) {
        event.preventDefault();
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && document.body.classList.contains('sidebar-open')) {
        document.body.classList.remove('sidebar-open');
        const button = document.querySelector('.nav-toggle');
        if (button) { button.setAttribute('aria-expanded', 'false'); button.setAttribute('aria-label', 'Buka navigasi'); button.focus(); }
    }
});
