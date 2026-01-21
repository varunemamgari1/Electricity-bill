<?php
include "db.php";

$s=$_GET['service'];

$q=mysqli_query($conn,"
SELECT u.name,u.address,u.phone,u.category,
b.bill_number,b.start_date,b.end_date,
b.units,b.basic_charge,b.energy_charge,
b.fine,b.total,b.status,b.due_date,b.final_due_date
FROM users u JOIN bills b
ON u.service_number=b.service_number
WHERE u.service_number='$s'
ORDER BY b.end_date DESC
");

while($r=mysqli_fetch_assoc($q)){
echo "<hr>";
foreach($r as $k=>$v) echo "$k : $v<br>";
}
?>
