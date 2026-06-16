<?php

class MathOperations{
    public $val = 10;

    function add($a,$b){
        echo $a+$b+$this->val;
    }

    function sub($a,$b){
        echo $a-$b-$this->val;
    }

    function multiply($a,$b){
        echo $a*$b*$this->val;
    }

    function divide($a,$b){
        echo $a/$b;
    }
}

$math1 = new MathOperations();

$math1->add(10,20);
echo "<br/>";
echo "<br/>";
$math1->sub(30,20);
echo "<br/>";
echo "<br/>";
$math1->multiply(10,20);
echo "<br/>";
echo "<br/>";
$math1->divide(10,20);

?>