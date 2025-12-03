<?php
function histograma($colores) {
    $frecuencias = [];
    foreach ($colores as $color) {
        if (!isset($frecuencias[$color])) {
            $frecuencias[$color] = 0;
        }
        $frecuencias[$color]++;
    }
    return $frecuencias;
}

print_r(histograma(["rojo", "azul", "rojo", "verde", "azul", "rojo"]));
?>