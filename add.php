<?php
include 'db.php';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $stmt = $db->prepare("INSERT INTO bookings (name,email,phone,date,time) VALUES (:name,:email,:phone,:date,:time)");
    $stmt->bindValue(':name',$name, SQLITE3_TEXT);
    $stmt->bindValue(':email',$email, SQLITE3_TEXT);
    $stmt->bindValue(':phone',$phone, SQLITE3_TEXT);
    $stmt->bindValue(':date',$date, SQLITE3_TEXT);
    $stmt->bindValue(':time',$time, SQLITE3_TEXT);
    $stmt->execute();
    header("Location: view.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>إضافة حجز</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>إضافة حجز جديد</h2>
<form method="post" onsubmit="return validateForm()">
    <input type="text" name="name" placeholder="الاسم" required><br>
    <input type="email" name="email" placeholder="الإيميل" required><br>
    <input type="text" name="phone" placeholder="رقم الهاتف" required><br>
    <input type="date" name="date" required><br>
    <input type="time" name="time" required><br>
    <input type="submit" name="submit" value="إضافة">
</form>
<script>
function validateForm(){
    var phone = document.forms[0]["phone"].value;
    if(phone.length < 10){ alert("رقم الهاتف غير صحيح"); return false; }
    return true;
}
</script>
</body>
</html>
