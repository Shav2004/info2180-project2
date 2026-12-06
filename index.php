<?php

require_once __DIR__ . '/config/db.php';
require_login();

$userName = htmlspecialchars($_SESSION['user_name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$userRole = htmlspecialchars($_SESSION['user_role'] ?? 'Member', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard — Dolphin CRM</title>
</head>
<body>
  <header>
    <h1>Dolphin CRM Dashboard</h1>
    <p>Signed in as <strong><?= $userName ?></strong> (<?= $userRole ?>)</p>
    <button id="logout-btn" type="button">Log Out</button>
  </header>

  <main>
    <p>Authentication is active and your session is verified.</p>
  </main>

  <script>
    document.getElementById('logout-btn').addEventListener('click', async () => {
      await fetch('api/logout.php', { method: 'POST' });
      window.location.href = 'login.php';
    });
  </script>
</body>
</html>