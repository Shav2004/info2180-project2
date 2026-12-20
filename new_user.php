<?php
require_once __DIR__ . '/config/db.php';
require_admin(true);
?>

<div class="page-header">
    <h1>New User</h1>
</div>

<div class="card">

    <div id="message" role="alert"></div>

    <form id="new-user-form">

        <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" id="firstname"
                   name="firstname" required>
        </div>

        <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" id="lastname"
                   name="lastname" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email"
                   name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password"
                   name="password" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="Member">Member</option>
                <option value="Admin">Admin</option>
            </select>
        </div>

        <button type="submit" class="btn">
            Save
        </button>

        <a href="users.php" class="nav-link"
           style="margin-left: 15px;">
            Cancel / Back to Users
        </a>

    </form>

</div>