<!DOCTYPE html>
<html>
<head>
    <title>Conjuntos</title>
    <link rel="stylesheet" href="../Styles.css">
</head>

<body>

<div class="container">

<h2>Operaciones con Conjuntos</h2>


<form method="POST" action="../controllers/conjuntos_controller.php">
<input name="a" placeholder="1,2,3">
<input name="b" placeholder="2,3,4">
<button>calcular</button>
</form>

<?php
if(isset($_GET['u'])){
echo "Union: ".$_GET['u']."<br>";
echo "Interseccion: ".$_GET['i']."<br>";
echo "A-B: ".$_GET['d1']."<br>";
echo "B-A: ".$_GET['d2'];
}

?>
<a href="../index.php">volver</a>