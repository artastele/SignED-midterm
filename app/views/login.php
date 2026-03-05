<?php
// views/login.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | SignED</title>
  <link rel="stylesheet" href="public/style.css" />
</head>
<body>
  <div class="auth-wrap">
    <div class="auth-card">

      <!-- Left side -->
      <div class="auth-left">
        <div class="auth-brand">
          <div class="auth-name">SignED</div>
        </div>

        <div class="auth-left-content">
          <h1>Welcome back</h1>
          <p>Sign in to continue.</p>
        </div>
      </div>

      <!-- Right side -->
      <div class="auth-right">
        <h2>Login</h2>

        <?php if (!empty($message) && is_string($message)): ?>
          <div class="auth-alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form method="POST" action="index.php?r=login" class="auth-form">
<input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
          <div class="field">
            <label>Email</label>
            <input class="input" type="email" name="email" required placeholder="Email address">
          </div>

          <div class="field">
            <label>Password</label>
            <input class="input" type="password" name="password" required placeholder="Password">
          </div>

          <button class="btn btn-primary" type="submit">Sign in</button>

        </form>

        <div class="auth-divider"><span>or</span></div>

        <!-- GOOGLE LOGIN -->
      
        <a href="index.php?r=google/redirect">
          <img
    class="google-icon"
    src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
    alt=""
    aria-hidden="true"
  />
  <span>Continue with Google</span>
</a>

        <div class="auth-footer">
          <span>New here?</span>
            <a href="index.php?r=register">Create account</a>
        </div>

      </div>

    </div>
  </div>
</body>
</html>