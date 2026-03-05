<?php
// views/otp.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OTP Verification | SignED</title>
  <link rel="stylesheet" href="public/style.css" />
</head>
<body>
  <div class="auth-wrap">
    <div class="auth-card">

      <div class="auth-left">
        <div class="auth-brand">
          <div class="auth-logo">S</div>
          <div class="auth-name">SignED</div>
        </div>
        <div class="auth-left-content">
          <h1>OTP Verification</h1>
          <p>Enter the 6-digit code we sent to your email.</p>
        </div>
      </div>

      <div class="auth-right">
        <h2>Verify OTP</h2>
        <p class="auth-subtitle">This helps keep your account secure.</p>

        <?php if (!empty($message) && is_string($message)): ?>
          <div class="auth-alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

       <form method="POST" action="/midterm/?r=otp"> 
  <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <input name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
  <button type="submit">Verify OTP</button>
</form>


        <div class="auth-links">
          <a href="/midterm/?r=login">Back to Login</a>
        </div>

      </div>
    </div>
  </div>
</body>
</html>