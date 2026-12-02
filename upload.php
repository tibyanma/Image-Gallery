<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
    $Dir = "image/";
    $fileN = basename($_FILES["image"]["name"]);
    $FilePath = $Dir . $fileN; 
    $fileT = strtolower(pathinfo($FilePath, PATHINFO_EXTENSION));
    
     
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $FilePath)) {
            $sql = "INSERT INTO images (filename) VALUES ('$fileN')";
            if (mysqli_query($link, $sql)) {
                echo "File uploaded successfully.";
            } else {
                echo "Database error: " . mysqli_error($link);
            }
        } else {
            echo "File upload failed.";
        }
    } else {
        echo "Invalid file type.";
    }

?>