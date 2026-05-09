<!DOCTYPE html>
<html>
<head>
    <title>Matematicas</title>
    <link rel="stylesheet" href="../Styles.css">
</head>

<body>

<div class="container">

<h2>Fibonacci y Factorial</h2>

<form method="POST" action="../controllers/matematicas_controller.php">
<input type="number" name="numero" required>

<select name="operacion">
<option value="fibo">Fibonacci</option>
<option value="fact">Factorial</option>
</select>

<button>calcular</button>
</form>

<a href="../index.php">volver</a>

<?php if(isset($_GET['res'])) echo $_GET['res']; ?>