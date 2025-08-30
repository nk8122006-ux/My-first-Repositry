<?php
echo $b;

$c=$_POST['city'];
// echo $c;
$d=$_POST['name'];
// echo $d;
$conn= mysqli_coonect("localhost","root","","my_db");
$insert="insert  into regtbl(gender, cource,city,address) value('$a','$b','$c','$d')";
if(mysqli_query($con,$insert)){
    move_upload_file($d,)
    echo "data Save";
}
else{
    echo "data Save";
}
?>
