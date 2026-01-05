<?php
include '../includes/db.php';

$conn->query("
DELETE FROM registrations
WHERE user_id={$_GET['user_id']}
AND race_id={$_GET['race_id']}
");

header("Location: view_race_users.php?id=".$_GET['race_id']);
