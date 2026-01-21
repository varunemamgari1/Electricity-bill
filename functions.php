<?php
function formatName($n){
$n=strtolower($n);
$a=explode(" ",$n);
$r=[];
foreach($a as $w){
if(strlen($w)==2 && substr($w,-1)=='.') $r[]=strtoupper($w[0]).".";
else $r[]=strtoupper($w[0]).substr($w,1);
}
return implode(" ",$r);
}

function serviceNo($c){
$m=["HOUSEHOLD"=>"HH","COMMERCIAL"=>"CM","INDUSTRIAL"=>"IN"];
return "TS-".$m[$c]."-".rand(10000000,99999999);
}

function billNo(){
return "BILL-".date("Ym")."-".rand(1000,9999);
}
?>
