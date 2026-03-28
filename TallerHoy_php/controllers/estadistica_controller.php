<?php
require_once("../models/estadistica.php");

$nums = explode(",", $_POST['nums']);

$obj = new Estadistica();

$p = $obj->promedio($nums);
$m = $obj->media($nums);
$mo = $obj->moda($nums);

header("Location: ../views/estadistica_view.php?p=$p&m=$m&mo=$mo");
?>