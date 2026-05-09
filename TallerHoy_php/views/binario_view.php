<!DOCTYPE html>
<html>
<head>
    <title>Binario</title>
    <link rel="stylesheet" href="../Styles.css">
</head>

<body>

<div class="container">

<h2>Conversion a Binario</h2>

<form method="POST" action="../controllers/binario_controller.php">
<input type="number" name="n">
<button>convertir</button>
</form>

<a href="../index.php">volver</a>

<?php if(isset($_GET['r'])) echo $_GET['r']; ?>