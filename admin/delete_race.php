<?php include("../includes/db.php");
$conn->query("DELETE FROM races WHERE id=".$_GET['id']);
header("Location: admin_dashboard.php");
