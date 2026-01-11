<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض الحجوزات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$conn = new mysqli("localhost","root","","offwhite_db");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$result = $conn->query("SELECT * FROM reservations");

echo "<div class='reservations-page'>";
echo "<h2>قائمة الحجوزات</h2>";

echo "<table>
<tr>
    <th>ID</th>
    <th>الاسم</th>
    <th>الايميل</th>
    <th>الهاتف</th>
    <th>التاريخ</th>
    <th>الوقت</th>
    <th>عدد الضيوف</th>
    <th>تعديل</th>
    <th>حذف</th>
</tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['date']}</td>
        <td>{$row['time']}</td>
        <td>{$row['guests']}</td>
        <td><a href='edit.php?id={$row['id']}' class='edit'>تعديل</a></td>
        <td><a href='delete.php?id={$row['id']}' class='delete'>حذف</a></td>
    </tr>";
}

echo "</table>";
echo "</div>";

$conn->close();
?>

</body>
</html>
