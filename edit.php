<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل الحجز</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>تعديل الحجز</h1>
</header>

<?php
$conn = new mysqli("localhost","root","","offwhite_db");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];

    $conn->query("UPDATE reservations SET 
        name='$name',
        email='$email',
        phone='$phone',
        date='$date',
        time='$time',
        guests='$guests'
        WHERE id=$id
    ");

    header("Location: view.php");
}
$result = $conn->query("SELECT * FROM reservations WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    <label>الاسم</label>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

    <label>الايميل</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

    <label>الهاتف</label>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

    <label>التاريخ</label>
    <input type="date" name="date" value="<?php echo $row['date']; ?>" required>

    <label>الوقت</label>
    <input type="time" name="time" value="<?php echo $row['time']; ?>" required>

    <label>عدد الضيوف</label>
    <input type="number" name="guests" value="<?php echo $row['guests']; ?>" required>

    <input type="submit" name="update" value="حفظ التعديلات">
</form>

</body>
</html>
