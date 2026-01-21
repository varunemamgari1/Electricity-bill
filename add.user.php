<?php
include "db.php";
include "functions.php";

$n=$_POST['name'];
$p=$_POST['phone'];
$pin=$_POST['pincode'];

if(!preg_match("/^[A-Za-z.\s]{1,32}$/",$n)) die("Invalid Name");
if(!preg_match("/^[6-9][0-9]{9}$/",$p)) die("Invalid Phone");
if(!preg_match("/^[0-9]{6}$/",$pin)) die("Invalid Pincode");

$n=formatName($n);
$s=serviceNo($_POST['category']);

mysqli_query($conn,"INSERT INTO users(name,phone,address,pincode,service_number,category)
VALUES('$n','$p','$_POST[address]','$pin','$s','$_POST[category]')");

echo $s;
?>
