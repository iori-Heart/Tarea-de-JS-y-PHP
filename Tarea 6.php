<?php
function tablas() {
    $matriz = [];
    for ($i = 1; $i <= 10; $i++) {
        $fila = [];
        for ($j = 1; $j <= 10; $j++) {
            $fila[$j] = $i * $j;
        }
        $matriz[$i] = $fila;
    }
    return $matriz;
}

// Ejemplo:
print_r(tablas()[5]); // tabla del 5
?>>