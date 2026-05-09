<?php
require_once("../models/arbol.php");

$pre = $_POST['pre'];
$in = $_POST['in'];
$post = $_POST['post'];

$obj = new Arbol();
$r = $obj->mostrar($pre, $in, $post);

header("Location: ../views/arbol_view.php?r=" . urlencode($r));