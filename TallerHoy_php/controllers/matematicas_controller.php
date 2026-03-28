<?php
require_once("../models/matematicas.php");

$n = $_POST['numero'];
$op = $_POST['operacion'];

$obj = new Matematicas();

if($op=="fibo"){
    $r = implode(",", $obj->fibonacci($n));
}else{
    $r = $obj->factorial($n);
}

header("Location: ../views/matematicas_view.php?res=".$r);
?>