<form method="POST" action="../controllers/binario_controller.php">
<input type="number" name="n">
<button>convertir</button>
</form>

<a href="../index.php">volver</a>

<?php if(isset($_GET['r'])) echo $_GET['r']; ?>