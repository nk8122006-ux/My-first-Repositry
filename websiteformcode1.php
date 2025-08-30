<?php
 $a=$_POST['fname'];
//  echo $a;
//   echo "<br>";
 $b=$_POST['lname'];
//  echo $b;
//  echo "<br>";
 $c=$_POST['Email'];
//  echo $c;
//   echo "<br>";
 $d=$_POST['company'];
//  echo $d;
//   echo "<br>";
 $e=$_POST['caddress1'];
//  echo $e;
//  echo "<br>";
 $f=$_POST['caddress2'];
//  echo $f;
//   echo "<br>";
 $g=$_POST['city'];
//  echo $g;
//   echo "<br>";
 $h=$_POST['state'];
//  echo $h;
//   echo "<br>";
 $i=$_POST['zip'];
//  echo $i;
//  echo "<br>";
 $j=$_POST['country'];
//  echo $j;


 $conn=mysqli_connect("localhost","root","","studentdb");
$insert="insert into webss(fname,lname,Email,company,caddress1,caddress2,city,state,zip,country)values('$a','$b','$c','$d','$e','$f','$g','$h','$i','$j')";
if(mysqli_query($conn,$insert)){

    echo " data save";
}
else{ 
    echo " data not save";
}



?>