<?php

$a=$_POST['fname'];
$b=$_POST['lname'];
// echo "name: $a .$b";
// echo "<br>";
$c=$_POST['email'];
// echo "Email: $c";
// echo "<br>";
$d= $_POST['company'];
// echo  $d ;
// echo "<br>";
$e=$_POST['caddress1'];
// echo $f;
// echo "<br>";
$f=$_POST['caddress2'];
// echo $g;
// echo "<br>";
$g=$_POST['city'];
// echo $h;
// echo "<br>";
$h=$_POST['state'];
// echo $i;
// echo "<br>";
$i=$_POST['zip'];
// echo $i;
// echo "<br>";
$j=$_POST['country'];
// echo $j;
 
$conn=mysqli_connect("localhost","root","","studentdb");
$ins="insert into formtbl2(fname,lname,Email,company,caddress1,caddress2,city,state,zip,country)values('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j')";
if(mysqli_query($conn,$ins)){

    echo " data save";
}
else{ 
    echo " data not save";
}

?>