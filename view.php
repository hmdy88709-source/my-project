<?php
include 'db.php';
$results = $db->query("SELECT * FROM bookings");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>عرض الحجوزات</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>قائمة الحجوزات</h2>
<a href="add.php">إضافة حجز جديد</a><br><br>
<table border="1">
<tr><th>الاسم</th><th>الإيميل</th><th>الهاتف</th><th>التاريخ</th><th>الوقت</th><th>إجراءات</th></tr>
<?php while($row = $results->fetchArray(SQLITE3_ASSOC)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['time']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>">تعديل</a> |
<a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('هل تريد الحذف؟')">حذف</a>
</td>
</tr>
<?php } ?>
</table>
</body>
</html>
