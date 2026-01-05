<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: auth/login.php"); exit;
}
if($_SESSION['user']['role']=='admin')
    header("Location: admin/admin_dashboard.php");
else
    header("Location: user/user_dashboard.php");
