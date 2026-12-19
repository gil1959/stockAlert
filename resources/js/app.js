document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;

    const updateThemeControls = (theme) => {
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            const sunIcon = btn.querySelector('[data-icon-sun]');
            const moonIcon = btn.querySelector('[data-icon-moon]');
            const label = btn.querySelector('[data-theme-label]');

            if (sunIcon && moonIcon) {
                sunIcon.classList.toggle('hidden', theme !== 'dark');
                moonIcon.classList.toggle('hidden', theme === 'dark');
            }

            if (label) {
                label.textContent = theme === 'dark' ? 'Mode Terang' : 'Mode Gelap';
            }

            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        });
    };

    const currentTheme = html.getAttribute('data-theme') || 'light';
    updateThemeControls(currentTheme);

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', nextTheme);
            try {
                localStorage.setItem('stokalert_theme', nextTheme);
            } catch (e) {
                // Ignore storage restriction
            }
            updateThemeControls(nextTheme);
        });
    });

    // Mobile sidebar drawer
    const sidebar = document.getElementById('sa-sidebar');
    const backdrop = document.getElementById('sa-sidebar-backdrop');
    const openBtn = document.getElementById('sa-sidebar-open');
    const closeBtn = document.getElementById('sa-sidebar-close');

    const setSidebarOpen = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };

    openBtn?.addEventListener('click', () => setSidebarOpen(true));
    closeBtn?.addEventListener('click', () => setSidebarOpen(false));
    backdrop?.addEventListener('click', () => setSidebarOpen(false));

    // Accessible confirmation modal for delete / deactivate forms
    const confirmDialog = document.getElementById('sa-confirm-dialog');
    const confirmTitle = document.getElementById('sa-confirm-title');
    const confirmMessage = document.getElementById('sa-confirm-message');
    const confirmAccept = document.getElementById('sa-confirm-accept');
    const confirmCancel = document.getElementById('sa-confirm-cancel');
    let pendingForm = null;

    if (confirmDialog && confirmAccept && confirmCancel) {
        document.querySelectorAll('form[data-confirm-message]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.confirmed === 'true') {
                    return;
                }
                event.preventDefault();
                pendingForm = form;
                if (confirmTitle) {
                    confirmTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
                }
                if (confirmMessage) {
                    confirmMessage.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan?';
                }
                confirmDialog.showModal();
            });
        });

        confirmAccept.addEventListener('click', () => {
            if (pendingForm) {
                pendingForm.dataset.confirmed = 'true';
                confirmDialog.close();
                pendingForm.submit();
            }
        });

        confirmCancel.addEventListener('click', () => {
            pendingForm = null;
            confirmDialog.close();
        });
    }
});
