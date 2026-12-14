<?php
// Incorporamos el archivo de funciones una sola vez; si falla, PHP detiene la ejecución
require_once __DIR__ . '/funciones.php';

// Comprobamos método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Método no permitido.</p>";
    exit;
}

// Recogemos los datos enviados por POST
$buque         = trim($_POST['buque'] ?? '');
$millas_raw    = $_POST['millas'] ?? '';
$nudos_raw     = $_POST['nudos'] ?? '';
$adultos_raw   = $_POST['adultos'] ?? '';
$menores_raw   = $_POST['menores'] ?? '';
$capacidad_raw = $_POST['capacidad_buque'] ?? '';

$errores = [];

// Validaciones de todos los campos
if ($buque === '') {
    $errores[] = "El nombre del buque no puede estar vacío.";
}

if (!is_numeric($millas_raw) || (float)$millas_raw <= 0) {
    $errores[] = "Las millas deben ser un número positivo mayor que 0.";
}

$nudos = filter_var($nudos_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 5, 'max_range' => 35]
]);
if ($nudos === false) {
    $errores[] = "La velocidad en nudos debe ser un entero entre 5 y 35.";
}

$adultos = filter_var($adultos_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0]
]);
if ($adultos === false) {
    $errores[] = "El número de adultos debe ser un entero no negativo.";
}

$menores = filter_var($menores_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0]
]);
if ($menores === false) {
    $errores[] = "El número de menores debe ser un entero no negativo.";
}

if (!is_numeric($capacidad_raw) || (float)$capacidad_raw <= 0) {
    $errores[] = "La capacidad del buque debe ser un número positivo mayor que 0.";
}

// Si hay errores, los mostramos y salimos sin realizar cálculos
if (!empty($errores)) {
    echo "<h3>Errores de validación:</h3><ul>";
    foreach ($errores as $e) {
        echo "<li>" . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// Conversión segura de tipos numéricos tras pasar las validaciones
$millas          = (float)$millas_raw;
$capacidad_buque = (float)$capacidad_raw;

// Llamadas a las 4 funciones externas sin duplicar fórmulas
$horas          = calcularTiempoTravesia($millas, $nudos);
$plazas_ocupadas = calcularPasajerosTotales($adultos, $menores);
$plazas_libres   = calcularPlazasLibres($capacidad_buque, $plazas_ocupadas);
$autorizado      = esEmbarqueValido($capacidad_buque, $plazas_ocupadas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planificación de Evacuación</title>
</head>
<body>
    <h2>Plan de travesía: <?= htmlspecialchars($buque, ENT_QUOTES, 'UTF-8') ?></h2>
    <ul>
        <li><strong>Datos de salida:</strong> <?= number_format($millas, 2, ',', '.') ?> millas | <?= $nudos ?> nudos | <?= $adultos ?> adultos y <?= $menores ?> menores | Capacidad: <?= number_format($capacidad_buque, 2, ',', '.') ?></li>
        <li><strong>Tiempo estimado de travesía:</strong> <?= number_format($horas, 2, ',', '.') ?> horas</li>
        <li><strong>Plazas equivalentes ocupadas:</strong> <?= number_format($plazas_ocupadas, 2, ',', '.') ?></li>
        <li><strong>Plazas libres:</strong> <?= number_format($plazas_libres, 2, ',', '.') ?></li>
    </ul>
    <p><strong>Estado del embarque:</strong> <?= $autorizado ? 'Zarpe autorizado' : 'Zarpe denegado: exceso de pasaje' ?></p>
</body>
</html>
