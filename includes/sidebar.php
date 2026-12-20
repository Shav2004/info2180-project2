<aside class="sidebar">
    <nav>
        <ul>
            <li>
                <a href="dashboard" class="nav-link active">
                    Home
                </a>
            </li>

            <li>
                <a href="new-contact" class="nav-link">
                    New Contact
                </a>
            </li>

            <?php if (($_SESSION['user_role'] ?? '') === 'Admin'): ?>
                <li>
                    <a href="users.php" class="nav-link">
                        Users
                    </a>
                </li>
            <?php endif; ?>

            <li>
                <a href="api/logout.php" id="sidebar-logout-link"
                   onclick="event.preventDefault(); fetch('api/logout.php', {method: 'POST'}).finally(() => {window.location.href = 'login.php';});">
                    Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>