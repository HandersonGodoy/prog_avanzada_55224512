<?php
class Calculadora{

    public function operar($a,$b,$op){
        switch($op){
            case "+": return $a+$b;
            case "-": return $a-$b;
            case "*": return $a*$b;
            case "/": return $b!=0?$a/$b:0;
            case "%": return ($a*$b)/100;
        }
    }

    public function guardar($texto){
        file_put_contents("../data/historial.txt",$texto.PHP_EOL,FILE_APPEND);
    }

    public function leer(){
        return file("../data/historial.txt");
    }

    public function borrar(){
        file_put_contents("../data/historial.txt","");
    }
}
?>