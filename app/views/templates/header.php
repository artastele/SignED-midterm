<?php Session::start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email Auth MVC</title>

    <!-- Connect CSS -->
    <link rel="stylesheet" href="/midterm/public/style.css">

</head>
<body>

<div class="container">

<?php if ($msg = Session::flash('error')): ?>
    <div class="alert error"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if ($msg = Session::flash('success')): ?>
    <div class="alert success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>