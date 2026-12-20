<?php

require_once __DIR__ . '/config/db.php';
require_login();

$userName = htmlspecialchars($_SESSION['user_name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$userRole = htmlspecialchars($_SESSION['user_role'] ?? 'Member', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dolphin CRM</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/dashboard_contact.js?v=2" defer></script>
    <script src="assets/js/users.js?v=2" defer></script>
    <script src="assets/js/app.js?v=2" defer></script>
    <link rel="stylesheet" href="assets/css/details.css">
    <script src="assets/js/details.js?v=2" defer></script>
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <div class="container">

        <?php include 'includes/sidebar.php'; ?>

        <main id="main-content">
            <h1>Dashboard</h1>
            <p>Signed in as <strong><?= $userName ?></strong> (<?= $userRole ?>)</p>
            <button id="logout-btn" type="button">Log Out</button>
        </main>

    </div>

    <script>
        document.getElementById('logout-btn')?.addEventListener('click', async () => {
            await fetch('api/logout.php', { method: 'POST' });
            window.location.href = 'login.php';
        });
    </script>

</body>
</html>