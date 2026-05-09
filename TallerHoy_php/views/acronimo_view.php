<!DOCTYPE html>
<html>
<head>
    <title>Acronimo</title> 
    <link rel="stylesheet" href="../Styles.css">
</head>
<body>

<h2>Convertir frase acronimo</h2>

<form action="../controllers/acronimo_controller.php" method="POST">
    <input type="text" name="frase" required>
    <button type="submit">convertir</button>
</form>

<?php
if(isset($_GET['resultado'])){
    echo "<h3>Resultado: " . $_GET['resultado'] . "</h3>";
}
?>

<a href="../index.php">volver</a>

</body>
</html>