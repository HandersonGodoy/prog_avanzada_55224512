<!DOCTYPE html>
<html>
<head>
    <title>Calculadora</title>
    <link rel="stylesheet" href="../Styles.css">
</head>

<body>

<div class="container">

<h2>Calculadora</h2>

<form method="POST" action="../controllers/calculadora_controller.php">
<input name="a">
<input name="b">

<select name="op">
<option>+</option>
<option>-</option>
<option>*</option>
<option>/</option>
<option>%</option>
</select>

<button>calcular</button>
</form>

<form method="POST" action="../controllers/calculadora_controller.php">
<button name="borrar">borrar historial</button>
</form>

<?php
if(isset($_GET['r'])) echo "Resultado: ".$_GET['r']."<br>";

$hist = @file("../data/historial.txt");
if($hist){
    foreach($hist as $h){
        echo $h."<br>";
    }
}
?>
<a href="../index.php">volver</a>