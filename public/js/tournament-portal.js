document.addEventListener('DOMContentLoaded', () => {
    const forms = {
        login: document.querySelector('.login-form'),
        register: document.querySelector('.register-form'),
        admin: document.querySelector('.admin-form'),
    };

    document.querySelectorAll('[data-show]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            const target = link.dataset.show;

            Object.entries(forms).forEach(([key, form]) => {
                if (!form) {
                    return;
                }

                form.style.display = key === target ? 'block' : 'none';
            });
        });
    });
});
