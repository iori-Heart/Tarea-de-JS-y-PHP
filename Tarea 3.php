<?php
function carrito($productos) {
    $total = 0;
    foreach ($productos as $precio) {
        $total += $precio;
    }
    if ($total > 50) {
        $total *= 0.9; 
    }
    return $total;
}

echo carrito(["Pan" => 10, "Leche" => 20, "Queso" => 30]); 
?>