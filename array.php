<?php
$fname="kani";
$lname='hyder';
$degree="IT";
echo($fname."<br>"); 
echo($lname);
echo($degree);
printf("this is ".$fname."hello");
$age=36;
$price=67.56;
$bool=true;

$arr=array("kani",45);
print_r($arr);
$col=89;
class Per {
    public $col = 68;
    function p() {
        echo $this->col;
    }
}
$obj=new per();
$obj->p();
var_dump($age);
?>