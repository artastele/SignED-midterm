<?php
// views/home.php
if (session_status() === PHP_SESSION_NONE) session_start();
$name = $_SESSION['name'] ?? ($_SESSION['user'] ?? 'Learner');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | SignED</title>
  <link rel="stylesheet" href="public/style.css" />
</head>
<body>
  <div class="container">

    <div class="nav">
      <div class="brand">
        <div class="logo">S</div>
        <div>SignED</div>
      </div>

      <div class="nav-right">
        <a class="btn btn-danger" href="index.php?r=login">Logout</a>
      </div>
    </div>

    <div class="hero">
      <div>
        <h1>Welcome, <?= htmlspecialchars($name) ?>! 👋</h1>
        <p>You’re signed in. Ready to explore SignED features.</p>
        <div class="badges">
          <span class="badge">Lessons</span>
          <span class="badge">Resources</span>
          <span class="badge">Training</span>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="card">
        <h3 class="card-title">Quick actions</h3>
        <p class="note">Link these later to real pages.</p>
        <div class="row">
          <a class="btn btn-primary" href="#">Start lesson</a>
          <a class="btn" href="#">Open resources</a>
        </div>
      </div>

      <div class="card">
        <h3 class="card-title">Account</h3>
        <p class="note">Manage your profile and progress.</p>
        <a class="btn" href="#">Edit profile</a>
      </div>
    </div>

  </div>
</body>
</html>