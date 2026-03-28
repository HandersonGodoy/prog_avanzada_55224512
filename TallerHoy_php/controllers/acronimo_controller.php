<?php

require_once("../models/acronimo.php");

if($_POST){

    $frase = $_POST['frase'];

    $obj = new Acronimo();
    $resultado = $obj->generar($frase);

    header("Location: ../views/acronimo_view.php?resultado=".$resultado);
}

?>