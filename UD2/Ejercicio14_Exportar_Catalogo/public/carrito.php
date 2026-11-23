<?php
session_start();

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

require_once "../src/funciones.php";

include "../src/carrito.php";

