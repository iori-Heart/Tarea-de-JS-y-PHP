<?php
function filtroPalindromos($palabras) {
    $resultado = [];
    foreach ($palabras as $p) {
        if ($p === strrev($p)) {
            $resultado[] = $p;
        }
    }
    return $resultado;
}

// Ejemplo:
print_r(filtroPalindromos(["oso", "casa", "ana", "perro"]));
// Array ( [0] => oso [1] => ana )
?>