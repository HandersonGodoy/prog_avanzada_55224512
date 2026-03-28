<?php
require_once("../models/binario.php");

$n=$_POST['n'];

$obj=new Binario();
$r=$obj->convertir($n);

header("Location: ../views/binario_view.php?r=$r");
?>