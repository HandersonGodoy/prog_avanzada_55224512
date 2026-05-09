<?php
class Nodo {
    public $valor;
    public $izq;
    public $der;

    public function __construct($valor) {
        $this->valor = $valor;
        $this->izq = null;
        $this->der = null;
    }
}

class Arbol {

    public function construir($pre, $in) {
        if (empty($pre) || empty($in)) return null;

        $raiz = $pre[0];
        $nodo = new Nodo($raiz);

        $pos = array_search($raiz, $in);

        $inIzq = array_slice($in, 0, $pos);
        $inDer = array_slice($in, $pos + 1);

        $preIzq = array_slice($pre, 1, count($inIzq));
        $preDer = array_slice($pre, 1 + count($inIzq));

        $nodo->izq = $this->construir($preIzq, $inIzq);
        $nodo->der = $this->construir($preDer, $inDer);

        return $nodo;
    }

    public function postorden($nodo) {
        if ($nodo == null) return "";

        return $this->postorden($nodo->izq) .
               $this->postorden($nodo->der) .
               $nodo->valor . " ";
    }

public function dibujar($raiz) {

    if ($raiz == null) return "";

    $txt = "
<pre style='
font-family: Courier New, monospace;
font-size: 20px;
line-height: 1.2;
text-align: left;
display: inline-block;
'>

        {$raiz->valor}
       / \\
      {$raiz->izq->valor}   {$raiz->der->valor}
     / \\
    {$raiz->izq->izq->valor}   {$raiz->izq->der->valor}

</pre>
";

    return $txt;
}
private function llenarNiveles($nodo, $nivel, &$niveles) {

    if (!isset($niveles[$nivel])) {
        $niveles[$nivel] = [];
    }

    if ($nodo == null) {
        $niveles[$nivel][] = null;
        return;
    }

    $niveles[$nivel][] = $nodo->valor;

    if ($nodo->izq != null || $nodo->der != null) {

        $this->llenarNiveles($nodo->izq, $nivel + 1, $niveles);
        $this->llenarNiveles($nodo->der, $nivel + 1, $niveles);
    }
}
    public function mostrar($pre, $in, $postInput) {
        $pre = explode(",", str_replace(" ", "", $pre));
        $in = explode(",", str_replace(" ", "", $in));

        $raiz = $this->construir($pre, $in);

        $dibujo = $this->dibujar($raiz);
        $postCalculado = $this->postorden($raiz);

        return "<b>Arbol:</b><br>$dibujo<br><b>Postorden:</b> $postCalculado";
    }
}