<?php
include '../includes/db.php';
$conn->query("
DELETE FROM registrations
WHERE user_id={$_SESSION['user']['id']}
AND race_id={$_GET['id']}
");
header("Location: user_dashboard.php");
