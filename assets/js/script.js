
document.addEventListener('DOMContentLoaded', function () {
    const year = document.getElementById('year');

    if (year) {
        year.textContent = new Date().getFullYear();
    }

    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.togglePassword);

            if (!input) return;

            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.innerHTML = show
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';
        });
    });

    const serviceModal = document.getElementById('serviceModal');

    if (serviceModal) {
        serviceModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const editing = button && button.dataset.mode === 'edit';

            serviceModal.querySelector('.modal-title').textContent = editing
                ? 'Ubah Layanan'
                : 'Tambah Layanan';

            document.getElementById('service-id').value = editing
                ? button.dataset.id
                : '0';

            document.getElementById('service-name').value = editing
                ? button.dataset.name
                : '';

            document.getElementById('service-description').value = editing
                ? button.dataset.description
                : '';

            document.getElementById('service-price').value = editing
                ? button.dataset.price
                : '';

            document.getElementById('service-duration').value = editing
                ? button.dataset.duration
                : '1 Jam';

            document.getElementById('service-image').value = editing
                ? button.dataset.image
                : '';

            document.getElementById('service-active').checked = editing
                ? button.dataset.active === '1'
                : true;
        });
    }
});
