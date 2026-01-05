<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hanoi Marathon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<span class="navbar-brand fw-bold">🏃 Hanoi Marathon</span>
<?php if(isset($_SESSION['user'])): ?>
<span class="text-white">
<?= $_SESSION['user']['fullname'] ?>
<a href="/hanoi_marathon/auth/logout.php" class="btn btn-light btn-sm ms-2">Logout</a>
</span>
<?php endif; ?>
</div>
</nav>

<div class="container mt-4">
