<!DOCTYPE html>
<html>
<head>
    <title>Arbol</title>
    <link rel="stylesheet" href="../Styles.css">
</head>

<body>

<div class="container">

<h2>Arbol Binario</h2>

<form method="POST" action="../controllers/arbol_controller.php">
<input name="pre" placeholder="Preorden">
<input name="in" placeholder="Inorden">
<input name="post" placeholder="Postorden">
<button>generar</button>
</form>

<a href="../index.php">volver</a>

<?php 
if(isset($_GET['r'])) {
    echo "<div style='font-family: monospace'>";
    echo urldecode($_GET['r']);
    echo "</div>";
}
?>