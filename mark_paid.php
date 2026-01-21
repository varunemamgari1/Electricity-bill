<?php
include "db.php";
mysqli_query($conn,"UPDATE bills SET status='PAID',fine=0 WHERE bill_number='$_GET[bill]'");
echo "PAID";
?>
