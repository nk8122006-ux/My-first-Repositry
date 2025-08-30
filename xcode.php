<?php
$a=$_POST['name'];
$b=$_POST['email'];
$c=$_POST['password'];
$conn=mysqli_connect("localhost","root","","web_ngo");
$ins="insert into url(name,email,password) values('$a','$b','$c')";
if(mysqli_query($conn,$ins))
{
    echo "data save";
}
else
{
    echo "data not save";
}

?>