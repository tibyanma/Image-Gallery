<?php
include 'connection.php';

$image_id = $_REQUEST['image_id'];
$query = "DELETE FROM images WHERE id = $image_id";
$result = mysqli_query($link, $query) or die("SQL Error: <b>" . mysqli_error($link) . "</b><br />");
echo $msg = "Image successfully deleted";
?>
