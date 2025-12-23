<?php
include "db.php";

$caption = $_POST['caption'];
$photo   = $_FILES['photo']['name'];
$tmp     = $_FILES['photo']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$photo);

$sql = "INSERT INTO memories (photo, caption)
        VALUES ('$photo','$caption')";

mysqli_query($conn, $sql);

header("Location: web.php");
exit;
?>
