<?php
function mostrar($texto) {
    echo $texto . "\n";
}

function leer($mensaje = "") {
    echo $mensaje;
    return trim(fgets(STDIN));
}