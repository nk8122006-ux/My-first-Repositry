<?php

$a=$_POST['fname'];
// echo $a;
// echo "<br>";
$b=$_POST['email'];
// echo $b;
// echo "<br>";
$c=$_POST['adds'];
// echo $c;
// echo "<br>";
$d=$_POST['amount'];
// echo $d;

$conn=mysqli_connect("localhost","root","","studentdb");
$ins="insert into ngo(fname,email,adds,amount)values('$a','$b','$c','$d')";
if(mysqli_query($conn,$ins)){

    echo " data save";
}
else{ 
    echo " data not save";
}

?>