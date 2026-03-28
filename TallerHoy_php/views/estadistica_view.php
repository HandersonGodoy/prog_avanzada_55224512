<form method="POST" action="../controllers/estadistica_controller.php">
<input name="nums" placeholder="1,2,3,4">
<button>calcular</button>
</form>

<?php
if(isset($_GET['p'])){
echo "Promedio: ".$_GET['p']."<br>";
echo "Media: ".$_GET['m']."<br>";
echo "Moda: ".$_GET['mo'];
}

?>
<a href="../index.php">volver</a>