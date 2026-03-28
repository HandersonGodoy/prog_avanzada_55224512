<form method="POST" action="../controllers/arbol_controller.php">
<input name="pre" placeholder="Preorden">
<input name="in" placeholder="Inorden">
<button>generar</button>
</form>

<a href="../index.php">volver</a>

<?php if(isset($_GET['r'])) echo $_GET['r']; ?>