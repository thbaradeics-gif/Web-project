<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حذف الحجز</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>حذف الحجز</h1>
</header>

<?php
$conn = new mysqli("localhost","root","","offwhite_db");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$id = $_GET['id'];

if(isset($_POST['confirm'])){
    $conn->query("DELETE FROM reservations WHERE id=$id");
    header("Location: view.php");
}
?>

<div class="welcome">
    <h2>هل أنت متأكد من حذف هذا الحجز؟</h2>

    <form method="POST">
        <input type="submit" name="confirm" value="نعم، احذف">
        <br><br>
        <a href="view.php" class="nav-btn">إلغاء</a>
    </form>
</div>

</body>
</html>
