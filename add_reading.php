<?php
include "db.php";
include "functions.php";

$s=$_POST['service'];
$c=$_POST['current'];

$r=mysqli_query($conn,"SELECT * FROM meter_readings WHERE service_number='$s' ORDER BY reading_date DESC LIMIT 1");
$prev=0;
$start=date("Y-m-d");

if(mysqli_num_rows($r)){
$x=mysqli_fetch_assoc($r);
$prev=$x['current_reading'];
$start=date("Y-m-d",strtotime($x['reading_date']." +1 day"));
}

$u=$c-$prev;
$q=mysqli_fetch_assoc(mysqli_query($conn,"SELECT category FROM users WHERE service_number='$s'"));

$basic=50;$rate=1.5;
if($q['category']=="COMMERCIAL"){ $basic=150;$rate=3; }
if($q['category']=="INDUSTRIAL"){ $basic=300;$rate=8; }

$energy=$u*$rate;
$total=$basic+$energy;
$bill=billNo();
$end=date("Y-m-d");
$due=date("Y-m-d",strtotime("+15 days"));
$fdue=date("Y-m-d",strtotime("+30 days"));

mysqli_query($conn,"INSERT INTO meter_readings VALUES(NULL,'$s','$prev','$c',CURDATE())");
mysqli_query($conn,"INSERT INTO bills VALUES('$bill','$s','$start','$end','$u','$basic','$energy',0,'$total','$due','$fdue','UNPAID')");

echo $bill;
?>
