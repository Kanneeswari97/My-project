<?php
$num=45;
$flo=56.76;
$bol=true;
$nu=NULL;

$fname="raj";


$str="45"; 
$str1="45 67";
$str2="23hi";
$str5="hi 23";
$str3="str";
$flo=45.6;
$bool=false;
$f=NULL; 

var_dump($flo);
$flo=(int) $flo;

var_dump($flo);

var_dump($bool);
$bool=(int) $bool;

var_dump($bool);
var_dump($f);
$f=(int) $f;

var_dump($f);

$flo=(bool) $flo;
echo "<br>";
var_dump($flo);//return true unless 0,NULL,false or empty 

$fname =(array) $fname;
var_dump($fname);
echo "<br>";
print_r($fname);
?>

