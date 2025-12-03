<?php
$numeros = [5, -3, 8, -1, 0, 12, -7];

$positivos = array_filter($numeros, function($n) {
    return $n >= 0;
});

$positivos = array_values($positivos);

print_r($positivos);
?>