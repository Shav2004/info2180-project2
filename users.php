<?php
require_once __DIR__ . '/config/db.php';
require_admin(true);
?>

<div class="page-header">
    <h1>Users</h1>

    <a href="new_user.php" class="btn nav-link">
        + Add User
    </a>
</div>

<div class="card">
    <p id="status" role="status"></p>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody id="users-body"></tbody>
    </table>
</div>