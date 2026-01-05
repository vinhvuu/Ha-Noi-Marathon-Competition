<?php
include '../includes/db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/login.php"); exit;
}

$race_id = intval($_GET['id']);

/* Lấy thông tin giải */
$race_rs = $conn->query("SELECT * FROM races WHERE id=$race_id");
$race = $race_rs->fetch_assoc();

/* Lấy danh sách người tham gia đầy đủ thông tin */
$users = $conn->query("
SELECT u.id, u.fullname, u.username, u.age, u.job, u.address
FROM users u
JOIN registrations r ON u.id = r.user_id
WHERE r.race_id = $race_id
");
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card{border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.1);}
</style>
</head>
<body>
<div class="container mt-4">

<h4>👥 Người tham gia: <span class="text-primary"><?= htmlspecialchars($race['race_name']) ?></span></h4>
<p>⏰ <?= $race['start_time'] ?> - <?= $race['end_time'] ?> | 
<?php if($race['status']=='upcoming'): ?>
<span class="badge bg-success">Đang mở</span>
<?php else: ?>
<span class="badge bg-secondary">Đã hoàn thành</span>
<?php endif; ?>
</p>

<?php if($users->num_rows==0): ?>
<div class="alert alert-info">Chưa có người tham gia</div>
<?php else: ?>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Họ tên</th>
<th>Username</th>
<th>Tuổi</th>
<th>Nghề nghiệp</th>
<th>Nơi ở</th>
<th>Hành động</th>
</tr>
</thead>
<tbody>
<?php while($u=$users->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($u['fullname']) ?></td>
<td><?= htmlspecialchars($u['username']) ?></td>
<td><?= $u['age'] ?></td>
<td><?= htmlspecialchars($u['job']) ?></td>
<td><?= htmlspecialchars($u['address']) ?></td>
<td>
<a class="btn btn-danger btn-sm"
href="remove_user.php?user_id=<?= $u['id'] ?>&race_id=<?= $race_id ?>">Xoá</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php endif; ?>

<a class="btn btn-secondary" href="admin_dashboard.php">⬅ Quay lại</a>
</div>
</body>
</html>
