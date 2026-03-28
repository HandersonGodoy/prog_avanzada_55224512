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