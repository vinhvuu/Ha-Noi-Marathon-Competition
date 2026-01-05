<?php
include '../includes/db.php';
$races=$conn->query("SELECT * FROM races");
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
<span class="navbar-brand">👑 Admin</span>
<a class="btn btn-light" href="../auth/logout.php">Logout</a>
</nav>

<div class="container mt-4">
<h4>➕ Thêm giải</h4>
<form action="add_race.php" method="post" class="row g-2">
<input class="form-control col" name="name" placeholder="Tên giải">
<input class="form-control col" name="location" placeholder="Địa điểm">
<input type="date" class="form-control col" name="date">
<input type="time" class="form-control col" name="start">
<input type="time" class="form-control col" name="end">
<select name="status" class="form-control col">
<option value="upcoming">upcoming</option>
<option value="completed">completed</option>
</select>
<button class="btn btn-warning col">Thêm</button>
</form>

<hr>
<h4>📋 Danh sách giải</h4>
<?php while($r=$races->fetch_assoc()): ?>
<div class="card p-2 mb-2">
<?= $r['race_name'] ?>
<a href="view_race_users.php?id=<?= $r['id'] ?>">DS</a>
<a href="delete_race.php?id=<?= $r['id'] ?>">Xoá</a>
</div>
<?php endwhile; ?>
</div>
</body>
</html>
