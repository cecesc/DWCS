<?php
require_once __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Método no permitido.</p>";
    exit;
}

$servidor      = trim($_POST['servidor'] ?? '');
$tamano_raw    = $_POST['tamano_gb'] ?? '';
$nucleos_raw   = $_POST['nucleos'] ?? '';
$capacidad_raw = $_POST['capacidad_total'] ?? '';

$errores = [];

if ($servidor === '') {
    $errores[] = "El nombre del servidor es obligatorio.";
}

if (!is_numeric($tamano_raw) || (float)$tamano_raw <= 0) {
    $errores[] = "El tamaño en GB debe ser un número positivo.";
}

$nucleos = filter_var($nucleos_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 16]
]);
if ($nucleos === false) {
    $errores[] = "Los núcleos deben ser un número entero entre 1 y 16.";
}

if (!is_numeric($capacidad_raw) || (float)$capacidad_raw < 0) {
    $errores[] = "La capacidad total debe ser un número no negativo.";
}

if (!empty($errores)) {
    echo "<h3>Errores de validación:</h3><ul>";
    foreach ($errores as $e) {
        echo "<li>" . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// Conversión segura tras validar
$tamano_gb       = (float)$tamano_raw;
$capacidad_total = (float)$capacidad_raw;

// Llamadas a las funciones externas
$tiempo    = calcularTiempoCifrado($tamano_gb, $nucleos);
$carga     = calcularCargaCPU($tamano_gb, $nucleos);
$restante  = calcularCapacidadRestante($capacidad_total, $carga);
$es_seguro = esAislamientoSeguro($capacidad_total, $carga);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Resultado de Aislamiento</title></head>
<body>
    <h2>Informe de servidor: <?= htmlspecialchars($servidor, ENT_QUOTES, 'UTF-8') ?></h2>
    <ul>
        <li><strong>Datos de entrada:</strong> <?= number_format($tamano_gb, 2, ',', '.') ?> GB | <?= $nucleos ?> núcleos | Capacidad: <?= number_format($capacidad_total, 2, ',', '.') ?></li>
        <li><strong>Tiempo estimado de cifrado:</strong> <?= number_format($tiempo, 2, ',', '.') ?> segundos</li>
        <li><strong>Carga de CPU generada:</strong> <?= number_format($carga, 2, ',', '.') ?></li>
        <li><strong>Capacidad restante:</strong> <?= number_format($restante, 2, ',', '.') ?></li>
    </ul>
    <p><strong>Estado:</strong> <?= $es_seguro ? 'Aislamiento ejecutado' : 'Aislamiento abortado por sobrecarga' ?></p>
</body>
</html>
