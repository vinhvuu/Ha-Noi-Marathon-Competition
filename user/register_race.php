<?php
include '../includes/db.php';
$conn->query("
INSERT IGNORE INTO registrations(user_id,race_id)
VALUES({$_SESSION['user']['id']},{$_GET['id']})
");
header("Location: user_dashboard.php");
