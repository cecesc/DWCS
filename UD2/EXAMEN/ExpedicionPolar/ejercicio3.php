<?php
// Incorporamos la librería de funciones; require_once detiene todo si el archivo no existe y evita duplicados
require_once __DIR__ . '/funciones.php';

// Comprobamos método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Método no permitido.</p>";
    exit;
}

// Recogemos los datos del formulario
$vehiculo      = trim($_POST['vehiculo'] ?? '');
$distancia_raw = $_POST['distancia_km'] ?? '';
$velocidad_raw = $_POST['velocidad_kmh'] ?? '';
$peso_raw      = $_POST['peso_toneladas'] ?? '';
$deposito_raw  = $_POST['deposito_litros'] ?? '';

$errores = [];

// Validación de cada parámetro
if ($vehiculo === '') {
    $errores[] = "El nombre del vehículo no puede estar vacío.";
}

if (!is_numeric($distancia_raw) || (float)$distancia_raw <= 0) {
    $errores[] = "La distancia debe ser un número positivo mayor que 0.";
}

$velocidad_kmh = filter_var($velocidad_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 5, 'max_range' => 40]
]);
if ($velocidad_kmh === false) {
    $errores[] = "La velocidad debe ser un número entero entre 5 y 40 km/h.";
}

if (!is_numeric($peso_raw) || (float)$peso_raw < 1 || (float)$peso_raw > 20) {
    $errores[] = "El peso debe ser un número entre 1 y 20 toneladas.";
}

if (!is_numeric($deposito_raw) || (float)$deposito_raw < 0) {
    $errores[] = "Los litros del depósito deben ser un número no negativo.";
}

// Si hay fallos de validación, mostramos avisos y abortamos antes de calcular
if (!empty($errores)) {
    echo "<h3>Errores detectados:</h3><ul>";
    foreach ($errores as $e) {
        echo "<li>" . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// Convertimos los valores validados a float para operar con seguridad
$distancia_km    = (float)$distancia_raw;
$peso_toneladas  = (float)$peso_raw;
$deposito_litros = (float)$deposito_raw;

// Delegamos todos los cálculos a las funciones externas de funciones.php
$horas      = calcularHorasViaje($distancia_km, $velocidad_kmh);
$necesarios = calcularLitrosNecesarios($distancia_km, $peso_toneladas);
$sobrante   = calcularCombustibleSobrante($deposito_litros, $necesarios);
$viable     = esRutaSegura($deposito_litros, $necesarios);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planificación de Ruta</title>
</head>
<body>
    <h2>Informe de autonomía: <?= htmlspecialchars($vehiculo, ENT_QUOTES, 'UTF-8') ?></h2>
    <ul>
        <li><strong>Parámetros:</strong> <?= number_format($distancia_km, 2, ',', '.') ?> km | <?= $velocidad_kmh ?> km/h | <?= number_format($peso_toneladas, 2, ',', '.') ?> t | Depósito: <?= number_format($deposito_litros, 2, ',', '.') ?> L</li>
        <li><strong>Duración estimada:</strong> <?= number_format($horas, 2, ',', '.') ?> horas</li>
        <li><strong>Consumo previsto:</strong> <?= number_format($necesarios, 2, ',', '.') ?> L</li>
        <li><strong>Combustible sobrante:</strong> <?= number_format($sobrante, 2, ',', '.') ?> L</li>
    </ul>
    <p><strong>Dictamen:</strong> <?= $viable ? 'Expedición autorizada' : 'Expedición denegada: reserva insuficiente' ?></p>
</body>
</html>
