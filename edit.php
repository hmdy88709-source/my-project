<?php
include 'db.php';
$id = $_GET['id'];
$row = $db->querySingle("SELECT * FROM bookings WHERE id=$id", true);
if(isset($_POST['submit'])){
    $stmt = $db->prepare("UPDATE bookings SET name=:name,email=:email,phone=:phone,date=:date,time=:time WHERE id=:id");
    $stmt->bindValue(':name', $_POST['name'], SQLITE3_TEXT);
    $stmt->bindValue(':email', $_POST['email'], SQLITE3_TEXT);
    $stmt->bindValue(':phone', $_POST['phone'], SQLITE3_TEXT);
    $stmt->bindValue(':date', $_POST['date'], SQLITE3_TEXT);
    $stmt->bindValue(':time', $_POST['time'], SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: view.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>تعديل الحجز</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>تعديل الحجز</h2>
<form method="post">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br>
    <input type="date" name="date" value="<?php echo $row['date']; ?>" required><br>
    <input type="time" name="time" value="<?php echo $row['time']; ?>" required><br>
    <input type="submit" name="submit" value="تعديل">
</form>
</body>
</html>
