<aside class="sidebar">
    <nav>
        <ul>
            <li>
                <a href="test-pages/dashboard.php"
                   class="nav-link active">
                    Home
                </a>
            </li>

            <li>
                <a href="test-pages/new-contact.php"
                   class="nav-link">
                    New Contact
                </a>
            </li>

            <li>
                <a href="test-pages/users.php"
                   class="nav-link">
                    Users
                </a>
            </li>

            <li>
                <<li>
                    <a href="api/logout.php" id="sidebar-logout-link" onclick="event.preventDefault(); fetch('api/logout.php', { method: 'POST' }).finally(() => { window.location.href = 'login.php'; });">Logout</a>
                </li>
                </a>
            </li>
        </ul>
    </nav>
</aside>