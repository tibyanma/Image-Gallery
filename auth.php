<?php
session_start();


$user =$_POST['user'];
$pass =$_POST['pass'];



if($user =="a" && $pass=="a"){
     $_SESSION['user']=$user;
     $_SESSION['pass']=$pass;
     
    header("location:index.php");
 }
 else{
 echo "Error login" ;   

}






?>