<?php
include '../includes/db.php';
if(isset($_POST['register'])){
    $u=$_POST['username'];
    $check=$conn->query("SELECT id FROM users WHERE username='$u'");
    if($check->num_rows){
        $err="Username đã tồn tại";
    } else {
        $conn->query("
        INSERT INTO users(username,password,fullname,age,job,address)
        VALUES('$u',md5('{$_POST['password']}'),
        '{$_POST['fullname']}',{$_POST['age']},
        '{$_POST['job']}','{$_POST['address']}')
        ");
        header("Location: login.php"); exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container col-md-5 mt-5">
<div class="card p-4">
<h4 class="text-center">📝 Đăng ký</h4>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username">
<input class="form-control mb-2" type="password" name="password" placeholder="Password">
<input class="form-control mb-2" name="fullname" placeholder="Họ tên">
<input class="form-control mb-2" name="age" placeholder="Tuổi">
<input class="form-control mb-2" name="job" placeholder="Nghề">
<input class="form-control mb-3" name="address" placeholder="Nơi ở">
<button name="register" class="btn btn-success w-100">Đăng ký</button>
</form>
</div>
</div>
</body>
</html>
