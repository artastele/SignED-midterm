<?php
// views/register.php

// make sure session is started
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// generate token if missing
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | SignED</title>
  <link rel="stylesheet" href="public/style.css" />
</head>
<body>
  <div class="auth-wrap">
    <div class="auth-card">

      <!-- Left -->
      <div class="auth-left">
        <div class="auth-brand">
          <div class="auth-logo">S</div>
          <div class="auth-name">SignED</div>
        </div>

        <div class="auth-left-content">
          <h1>Create account</h1>
          <p>Join SignED and access accessible learning tools.</p>
        </div>
      </div>

      <!-- Right -->
      <div class="auth-right">
        <h2>Register</h2>
        <p class="auth-subtitle">Fill in your details to continue.</p>

        <?php if (!empty($message) && is_string($message)): ?>
          <div class="auth-alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

       <form method="POST" action="index.php?r=register" class="auth-form">

  <!-- CSRF token -->
  <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

  <div class="row">
    <div style="flex:1;">
      <div class="field">
        <label>First Name</label>
        <input class="input" type="text" name="first_name" placeholder="e.g. Juan" required>
      </div>
    </div>

    <div style="flex:1;">
      <div class="field">
        <label>Last Name</label>
        <input class="input" type="text" name="last_name" placeholder="e.g. Dela Cruz" required>
      </div>
    </div>
  </div>

  <div class="field">
    <label>Middle Name (optional)</label>
    <input class="input" type="text" name="middle_name" placeholder="e.g. D.">
  </div>

  <div class="field">
    <label>Email</label>
    <input class="input" type="email" name="email" placeholder="you@example.com" required>
  </div>

  <div class="row">
    <div style="flex:1;">
      <div class="field">
        <label>Password</label>
        <input class="input" type="password" name="password" placeholder="Min 6 characters" required>
      </div>
    </div>

    <div style="flex:1;">
      <div class="field">
        <label>Confirm Password</label>
        <input class="input" type="password" name="confirm_password" placeholder="Re-type password" required>
      </div>
    </div>
  </div>

  <div class="auth-actions">
    <button class="btn btn-primary" type="submit">Create account</button>
  </div>

</form>

        <div class="auth-links">
          Already have an account?
          <a href="index.php?r=login">Login</a>
        </div>

      </div>
    </div>
  </div>
</body>
</html>