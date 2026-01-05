<?php
include '../includes/db.php';
$conn->query("
INSERT INTO races(race_name,location,race_date,start_time,end_time,status)
VALUES(
'{$_POST['name']}',
'{$_POST['location']}',
'{$_POST['date']}',
'{$_POST['start']}',
'{$_POST['end']}',
'upcoming'
)");
header("Location: admin_dashboard.php");
