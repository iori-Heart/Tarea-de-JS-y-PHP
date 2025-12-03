<?php
function promedio($notas) {
    if (empty($notas)) return null; // validar array vacío
    $suma = 0;
    foreach ($notas as $n) {
        $suma += $n;
    }
    return $suma / count($notas);
}

// Ejemplo:
echo promedio([10, 15, 20]); 
?>