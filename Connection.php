<?php
 $servername = "localhost";
 $username = "root";
 $password = "";
 $dbname = "ahfad";
 
 mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 
$link = mysqli_connect($servername, $username ,$password ,$dbname );

if (!$link) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>