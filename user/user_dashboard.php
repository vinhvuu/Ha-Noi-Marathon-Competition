<?php
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php"); exit;
}

$uid = $_SESSION['user']['id'];

$sql = "
SELECT r.*,
(SELECT COUNT(*) FROM registrations 
 WHERE user_id=$uid AND race_id=r.id) AS joined
FROM races r
ORDER BY r.race_date DESC
";
$races = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.badge-upcoming{background:#198754;color:#fff;}
.badge-completed{background:#6c757d;color:#fff;}
.card{border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.1);}
</style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary px-4">
<span class="navbar-brand">🏃 Hanoi Marathon</span>
<a class="btn btn-light" href="../auth/logout.php">Đăng xuất</a>
</nav>

<div class="container mt-4">
<h4>📋 Danh sách giải chạy</h4>

<?php while($r = $races->fetch_assoc()): ?>
<div class="card mb-3 p-3">
<h5><?= $r['race_name'] ?></h5>
<div>📍 <?= $r['location'] ?> | 📅 <?= $r['race_date'] ?> | ⏰ <?= $r['start_time'] ?> - <?= $r['end_time'] ?></div>

<?php if($r['status']=='upcoming'): ?>
<span class="badge badge-upcoming">Đang mở</span>
<?php else: ?>
<span class="badge badge-completed">Đã hoàn thành</span>
<?php endif; ?>

<hr>

<?php if($r['status']=='upcoming'): ?>
    <?php if($r['joined']==0): ?>
        <a class="btn btn-success btn-sm"
           href="register_race.php?id=<?= $r['id'] ?>">➕ Đăng ký</a>
    <?php else: ?>
        <a class="btn btn-danger btn-sm"
           href="cancel_race.php?id=<?= $r['id'] ?>">❌ Huỷ đăng ký</a>
    <?php endif; ?>
<?php endif; ?>

</div>
<?php endwhile; ?>
</div>
</body>
</html>
