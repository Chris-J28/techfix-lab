document.addEventListener('DOMContentLoaded', () => {
    // 1. Selector de tema Claro / Oscuro persistente
    const root = document.documentElement;
    const toggleBtn = document.getElementById('themeToggleBtn');
    const toggleIcon = document.getElementById('themeToggleIcon');
    const toggleText = document.getElementById('themeToggleText');

    function syncThemeButton(currentTheme) {
        if (!toggleBtn || !toggleIcon || !toggleText) return;
        const labelLight = toggleBtn.dataset.labelLight || 'Light';
        const labelDark = toggleBtn.dataset.labelDark || 'Dark';

        if (currentTheme === 'dark') {
            toggleIcon.className = 'bi bi-sun-fill text-warning';
            toggleText.textContent = labelLight;
        } else {
            toggleIcon.className = 'bi bi-moon-stars-fill';
            toggleText.textContent = labelDark;
        }
    }

    const activeTheme = root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
    syncThemeButton(activeTheme);

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const nextTheme = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', nextTheme);
            localStorage.setItem('techfix_theme', nextTheme);
            syncThemeButton(nextTheme);
        });
    }

    // 2. Modal de confirmacion para eliminar (usando textContent para prevenir XSS)
    const deleteModal = document.getElementById('confirmDeleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const actionUrl = trigger.getAttribute('data-action') || '';
            const message = trigger.getAttribute('data-message') || '';
            const equipoId = trigger.getAttribute('data-equipo-id') || '';
            const numServicio = trigger.getAttribute('data-num-servicio') || '';

            const form = document.getElementById('confirmDeleteForm');
            const msgEl = document.getElementById('confirmDeleteMessage');
            const eqInput = document.getElementById('deleteEquipoId');
            const numInput = document.getElementById('deleteNumServicio');

            if (form) form.setAttribute('action', actionUrl);
            if (msgEl) msgEl.textContent = message;
            if (eqInput) eqInput.value = equipoId;
            if (numInput) numInput.value = numServicio;
        });
    }

    // 3. Validacion en cliente para formularios con Bootstrap 5
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});