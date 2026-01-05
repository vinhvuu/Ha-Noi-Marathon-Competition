<?php
include '../includes/db.php';
if(isset($_POST['login'])){
    $u=$_POST['username'];
    $p=md5($_POST['password']);
    $rs=$conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if($rs->num_rows){
        $_SESSION['user']=$rs->fetch_assoc();
        header("Location: ../index.php"); exit;
    }
    $err="Sai tài khoản hoặc mật khẩu";
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container col-md-4 mt-5">
<div class="card p-4">
<h4 class="text-center">🔐 Đăng nhập</h4>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username">
<input class="form-control mb-3" type="password" name="password" placeholder="Password">
<button name="login" class="btn btn-primary w-100">Login</button>
</form>
<a href="register.php" class="text-center d-block mt-2">Đăng ký</a>
</div>
</div>
</body>
</html>
