<?php
require_once __DIR__ . '/config/db.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Users — Dolphin CRM</title>
</head>
<body>
  <h1>Users</h1>
  <a href="new_user.php">+ Add User</a>

  <table>
    <thead>
      <tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
    </thead>
    <tbody id="users-body"></tbody>
  </table>
  <p id="status"></p>

  <script>
    (async () => {
      const body = document.getElementById('users-body');
      const status = document.getElementById('status');
      try {
        const res = await fetch('api/get_users.php');
        const data = await res.json();
        if (!res.ok) { status.textContent = data.error || 'Could not load users.'; return; }

        data.users.forEach(u => {
          const tr = document.createElement('tr');
          [`${u.firstname} ${u.lastname}`, u.email, u.role, u.created_at].forEach(text => {
            const td = document.createElement('td');
            td.textContent = text;
            tr.appendChild(td);
          });
          body.appendChild(tr);
        });
      } catch (err) {
        status.textContent = 'Network error while loading users.';
      }
    })();
  </script>
</body>
</html>