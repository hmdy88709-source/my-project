<?php
include 'db.php';
$id = $_GET['id'];
$db->exec("DELETE FROM bookings WHERE id=$id");
header("Location: view.php");
?>
