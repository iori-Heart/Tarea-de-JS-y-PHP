<?php
function invertirArray($arr) {
    $invertido = [];
    for ($i = count($arr) - 1; $i >= 0; $i--) {
        $invertido[] = $arr[$i];
    }
    return $invertido;
}

// Ejemplo:
print_r(invertirArray([1, 2, 3, 4]));
// Array ( [0] => 4 [1] => 3 [2] => 2 [3] => 1 )
?>