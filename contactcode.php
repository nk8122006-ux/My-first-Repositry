<?php
$a=$_POST['name'];
// echo $a;
$b=$_POST['email'];
// echo $b;
$c=$_POST['message'];
// echo $c;

$conn=mysqli_connect("localhost","root","","studentdb");
$ins="insert into contact(name,email,message)values('$a','$b','$c')";
if(mysqli_query($conn,$ins)){

    echo " data save";
}
else{ 
    echo " data not save";
}


?>