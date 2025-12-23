<?php
include "db.php";

$name     = $_POST['name'];
$phone    = $_POST['phone'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$gender   = $_POST['gender'];

$sql = "INSERT INTO users (fullname, phone, email, password, gender)
        VALUES ('$name','$phone','$email','$password','$gender')";

mysqli_query($conn, $sql);

header("Location: web.php");
exit;
?>
