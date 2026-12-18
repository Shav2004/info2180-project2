<?php
require_once __DIR__ . '/config/db.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>New User — Dolphin CRM</title>
</head>
<body>
  <h1>New User</h1>
  <div id="message" role="alert"></div>

  <form id="new-user-form">
    <label for="firstname">First name</label>
    <input type="text" id="firstname" name="firstname" required />

    <label for="lastname">Last name</label>
    <input type="text" id="lastname" name="lastname" required />

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required />

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required />

    <label for="role">Role</label>
    <select id="role" name="role" required>
      <option value="Member">Member</option>
      <option value="Admin">Admin</option>
    </select>

    <button type="submit">Save</button>
  </form>

  <script>
    const form = document.getElementById('new-user-form');
    const box  = document.getElementById('message');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      box.textContent = '';
      try {
        const res = await fetch('api/add_user.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            firstname: form.firstname.value.trim(),
            lastname:  form.lastname.value.trim(),
            email:     form.email.value.trim(),
            password:  form.password.value,
            role:      form.role.value
          })
        });
        const data = await res.json();
        if (!res.ok) {
          box.textContent = data.error || 'Could not create user.';
          box.className = 'error';
          return;
        }
        box.textContent = data.message;
        box.className = 'success';
        form.reset();
      } catch (err) {
        box.textContent = 'Network error while saving the user.';
        box.className = 'error';
      }
    });
  </script>
</body>
</html>