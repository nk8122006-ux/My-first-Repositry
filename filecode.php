<?php

$a=$_FILES['pic']['name'];
// echo $a;
echo "<br>";

$b=$_FILES['pic']['type'];
// echo $b;
echo "<br>";

$c=$_FILES['pic']['size'];
// echo $c;
echo "<br>";
$d=$_FILES['pic']['tmp_name'];
// echo $d;

$conn=mysqli_connect("localhost","root","","my_db");
$insert="insert into kegbtl(filename) value ('$a')";
if (mysqli_query($conn,$insert)){
    move_upload_file($d,   .$a);
    echo "files data save"
}
else{
    echo "files data not save"
}
?>