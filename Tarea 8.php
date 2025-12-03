<?php
function sumaMatrices($m1, $m2) {
    $resultado = [];
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $resultado[$i][$j] = $m1[$i][$j] + $m2[$i][$j];
        }
    }
    return $resultado;
}

// Ejemplo:
$m1 = [[1,2,3],[4,5,6],[7,8,9]];
$m2 = [[9,8,7],[6,5,4],[3,2,1]];
print_r(sumaMatrices($m1, $m2));
?>