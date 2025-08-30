<?php

$a=$_POST['id'];
$b=$_POST['password'];


if($a=="Admin@gmail.com"&&$b=="123456")
{
    include "admindashboard.php";
}
else{
    include "login.php";
}
?>