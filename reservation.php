<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "offwhite_db";

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// الحصول على البيانات من النموذج
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['date'];
$time = $_POST['time'];
$guests = $_POST['guests'];
$table_number = $_POST['table_number'];

// إدخال البيانات في الجدول
$sql = "INSERT INTO reservations (name, email, phone, date, time, guests, table_number)
        VALUES ('$name', '$email', '$phone', '$date', '$time', '$guests', '$table_number')";

if ($conn->query($sql) === TRUE) {
    header("Location: confirmation.html");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
