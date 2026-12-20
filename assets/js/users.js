async function loadUsers() {

    const body = document.getElementById('users-body');
    const status = document.getElementById('status');

    if (!body || !status) return;

    status.textContent = 'Loading users...';

    try {

        const res = await fetch('api/get_users.php');
        const data = await res.json();

        if (!res.ok || !data.success) {
            status.textContent =
                data.error || 'Could not load users.';
            return;
        }

        body.innerHTML = '';
        status.textContent = '';

        data.users.forEach(u => {

            const tr = document.createElement('tr');

            [
                `${u.firstname} ${u.lastname}`,
                u.email,
                u.role,
                u.created_at

            ].forEach(text => {

                const td = document.createElement('td');
                td.textContent = text;
                tr.appendChild(td);

            });

            body.appendChild(tr);

        });

    } catch (err) {

        status.textContent =
            'Network error while loading users.';

    }
}


function initializeNewUserForm() {

    const form = document.getElementById('new-user-form');
    const box = document.getElementById('message');

    if (!form || !box) return;

    form.addEventListener('submit', async (e) => {

        e.preventDefault();

        box.textContent = 'Processing...';
        box.className = '';

        const button = form.querySelector('[type="submit"]');
        button.disabled = true;

        try {

            const res = await fetch('api/add_user.php', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({

                    firstname: form.firstname.value.trim(),
                    lastname: form.lastname.value.trim(),
                    email: form.email.value.trim(),
                    password: form.password.value,
                    role: form.role.value

                })

            });

            const data = await res.json();

            if (!res.ok || data.success === false) {

                box.textContent =
                    data.error || data.message ||
                    'Could not create user.';

                box.className = 'error';
                return;

            }

            box.textContent =
                data.message || 'User created successfully.';

            box.className = 'success';
            form.reset();
            setTimeout(() => {
                if (document.getElementById('new-user-form') === form) {
                    window.loadCRMPage('users.php');
                }
            }, 1000);

        } catch (err) {

            box.textContent =
                'Network error while saving the user.';

            box.className = 'error';

        } finally {

            button.disabled = false;

        }

    });

}