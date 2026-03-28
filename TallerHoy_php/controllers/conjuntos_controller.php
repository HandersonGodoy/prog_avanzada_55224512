<?php
require_once("../models/conjuntos.php");

$a=explode(",",$_POST['a']);
$b=explode(",",$_POST['b']);

$obj=new Conjuntos();

$u=implode(",",$obj->union($a,$b));
$i=implode(",",$obj->interseccion($a,$b));
$d1=implode(",",$obj->diferencia($a,$b));
$d2=implode(",",$obj->diferencia($b,$a));

header("Location: ../views/conjuntos_view.php?u=$u&i=$i&d1=$d1&d2=$d2");
?>