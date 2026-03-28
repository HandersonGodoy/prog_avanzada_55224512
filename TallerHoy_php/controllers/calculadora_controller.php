<?php
require_once("../models/calculadora.php");

$obj=new Calculadora();

if(isset($_POST['borrar'])){
    $obj->borrar();
    header("Location: ../views/calculadora_view.php");
    exit;
}

$a=$_POST['a'];
$b=$_POST['b'];
$op=$_POST['op'];

$r=$obj->operar($a,$b,$op);

$obj->guardar("$a $op $b = $r");

header("Location: ../views/calculadora_view.php?r=$r");
?>