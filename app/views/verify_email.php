<?php
Session::start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Email Verification | SignED</title>
<link rel="stylesheet" href="public/style.css">
</head>

<body>

<div class="auth-wrap">
<div class="auth-card">

<!-- LEFT PANEL -->
<div class="auth-left">

<div class="auth-brand">
<div class="auth-logo">S</div>
<div class="auth-name">SignED</div>
</div>

<div class="auth-left-content">
<h1>Email Verification</h1>
<p>We're confirming your account to activate SignED access.</p>
</div>

</div>


<!-- RIGHT PANEL -->
<div class="auth-right">

<h2>Verifying your email</h2>

<p class="auth-subtitle">
If you clicked the verification link from your email,
your account will be verified automatically.
</p>

<div class="auth-actions">

<a class="btn btn-primary" href="index.php?r=login">
Go to Login
</a>

</div>

<div class="auth-links">
Didn't receive the email? <a href="index.php?r=register">Register again</a>
</div>

</div>

</div>
</div>

</body>
</html>