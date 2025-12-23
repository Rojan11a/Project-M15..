<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT photo FROM memories WHERE id = $id");
$row = mysqli_fetch_assoc($result);

$photo = $row['photo'];

if (file_exists("uploads/".$photo)) {
    unlink("uploads/".$photo);
}

header("Location: web.php");
exit;
?>
