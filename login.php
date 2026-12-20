<?php

require_once __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Dolphin CRM</title>
  <style>
    body {
      font-family: system-ui, -apple-system, sans-serif;
      background: #f4f6f9;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }
    .card {
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 380px;
    }
    h1 { margin: 0 0 1.25rem; font-size: 1.5rem; }
    label { display: block; margin-bottom: 0.35rem; font-weight: 600; font-size: 0.9rem; }
    input {
      width: 100%;
      padding: 0.65rem 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 0.95rem;
    }
    button {
      width: 100%;
      padding: 0.7rem;
      background: #0f766e;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
    }
    button:hover { background: #115e59; }
    #error-msg {
      color: #b91c1c;
      background: #fef2f2;
      border: 1px solid #fecaca;
      padding: 0.6rem 0.75rem;
      border-radius: 6px;
      margin-bottom: 1rem;
      display: none;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <main class="card">
    <h1>Dolphin CRM</h1>
    <div id="error-msg" role="alert"></div>
    <form id="login-form" method="post" action="api/login.php">
      <label for="email">Email address</label>
      <input type="email" id="email" name="email" required autocomplete="email" />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required autocomplete="current-password" />

      <button type="submit">Log In</button>
    </form>
  </main>

  <script>
    const form = document.getElementById('login-form');
    const errorBox = document.getElementById('error-msg');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      errorBox.style.display = 'none';
      errorBox.textContent = '';

      const payload = {
        email: form.email.value.trim(),
        password: form.password.value
      };

      try {
        const res = await fetch('api/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (!res.ok) {
          errorBox.textContent = data.error || 'Login failed.';
          errorBox.style.display = 'block';
          return;
        }

        window.location.href = 'index.php';
      } catch (err) {
        errorBox.textContent = 'Network error while logging in.';
        errorBox.style.display = 'block';
      }
    });
  </script>
</body>
</html>