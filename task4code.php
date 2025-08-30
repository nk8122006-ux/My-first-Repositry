<?php
$a=$_POST['name'];
// echo $a;
echo "<br>";
$b=$_POST['email'];
// echo $b;
echo "<br>";
$c=$_POST['password'];
// echo $c;
echo "<br>";
$d=$_POST['cpassword'];
// echo $d;
echo "<br>";
$e=$_POST['pnumber'];
// echo $e;
$f=$_POST['gender'];
    // echo $f;



$conn=mysqli_connect("localhost","root","","formpage");
$ins="insert into pagebtl(name,email,password,cpassword,pnumber,gender)values('$a','$b','$c','$d','$e','$f')";
if(mysqli_query($conn,$ins)){

    echo " data save";
}
else{ 
    echo " data not save";
}
?>