<?php
require_once 'funciones.php';

$errores = [];
$valido = false;

// compruebo método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destino = trim($_POST['destino'] ?? '');
    $distancia = $_POST['distancia'] ?? '';
    $velocidad = $_POST['velocidad'] ?? '';
    $energia = $_POST['energia'] ?? '';

    // valido los cuatro campos
    if ($destino === '') {
        $errores[] = "El destino no puede estar vacío.";
    }
    if (!is_numeric($distancia) || $distancia <= 0) {
        $errores[] = "La distancia tiene que ser un número positivo.";
    }
    if (filter_var($velocidad, FILTER_VALIDATE_INT) === false || $velocidad < 1 || $velocidad > 9) {
        $errores[] = "La velocidad debe ser un entero entre 1 y 9.";
    }
    if (!is_numeric($energia) || $energia < 0) {
        $errores[] = "La energía tiene que ser un número mayor o igual a 0.";
    }

    // si todo está bien llamo a las funciones
    if (empty($errores)) {
        $valido = true;
        $distancia = (float)$distancia;
        $velocidad = (int)$velocidad;
        $energia = (float)$energia;

        $duracion = calcularDuracion($distancia, $velocidad);
        $consumo = calcularConsumo($distancia, $velocidad);
        $restante = calcularEnergiaRestante($energia, $consumo);
        $viable = esViajeViable($energia, $consumo);
    }
} else {
    $errores[] = "Acceso no permitido, envía el formulario.";
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Evacuación</title><link rel="stylesheet" href="estilo.css"></head><body><h1>Evacuación</h1><section><h2>Resultado del cálculo</h2><?php
if ($valido) {
    echo "<p><strong>Destino:</strong> " . htmlspecialchars($destino) . "</p>";
    echo "<p><strong>Datos:</strong> $distancia AL, velocidad $velocidad, energía $energia</p>";
    echo "<p><strong>Duración:</strong> " . round($duracion, 2) . " años</p>";
    echo "<p><strong>Consumo:</strong> " . round($consumo, 2) . "</p>";
    echo "<p><strong>Energía restante:</strong> " . round($restante, 2) . "</p>";

    if ($viable) {
        echo "<p><strong>Evacuación autorizada</strong></p>";
    } else {
        echo "<p class='alerta'><strong>Evacuación denegada</strong></p>";
    }
} else {
    echo "<ul>";
    foreach ($errores as $err) {
        echo "<li class='alerta'>" . htmlspecialchars($err) . "</li>";
    }
    echo "</ul>";
}
?></section><p><a href="index.html">Volver al centro de mando</a></p></body></html>
