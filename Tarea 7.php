<?php
function inventario($productos) {
    $enStock = [];
    $agotados = [];
    foreach ($productos as $prod => $estado) {
        if ($estado === "stock") {
            $enStock[] = $prod;
        } else {
            $agotados[] = $prod;
        }
    }
    return ["En Stock" => $enStock, "Agotados" => $agotados];
}

// Ejemplo:
print_r(inventario(["Pan" => "stock", "Leche" => "agotado", "Queso" => "stock"]));
?>