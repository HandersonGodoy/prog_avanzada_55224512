<?php
require_once("../models/arbol.php");

$pre=$_POST['pre'];
$in=$_POST['in'];

$obj=new Arbol();
$r=$obj->mostrar($pre,$in);

header("Location: ../views/arbol_view.php?r=$r");
?>