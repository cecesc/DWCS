<?php
session_start();

// Si es la primera vez que entra, inicializamos el carrito como un array vacío
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Cargamos el catálogo y las funciones desde la carpeta privada src
require_once "../src/funciones.php";

// Mostramos la vista del catálogo
include "../src/catalogo.php";

?>