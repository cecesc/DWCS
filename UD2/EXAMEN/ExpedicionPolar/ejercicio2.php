<?php
// APARTADO A: Definición del catálogo de estaciones en un array multidimensional asociativo
$estaciones = [
    ['nombre' => 'Nordkapp',      'zona' => 'Norte', 'altitud' => 120,  'temperatura' => -8,  'operativa' => 'Sí'],
    ['nombre' => 'Fram-Ice',      'zona' => 'Norte', 'altitud' => 450,  'temperatura' => -32, 'operativa' => 'Sí'],
    ['nombre' => 'Tundra-Sur',    'zona' => 'Sur',   'altitud' => 80,   'temperatura' => -15, 'operativa' => 'Sí'],
    ['nombre' => 'Vostok-West',   'zona' => 'Oeste', 'altitud' => 1100, 'temperatura' => -52, 'operativa' => 'No'],
    ['nombre' => 'Boreal-04',     'zona' => 'Sur',   'altitud' => 210,  'temperatura' => -12, 'operativa' => 'Sí'],
    ['nombre' => 'Glaciar-Oeste', 'zona' => 'Oeste', 'altitud' => 890,  'temperatura' => -46, 'operativa' => 'No'],
    ['nombre' => 'Iceberg-Point', 'zona' => 'Norte', 'altitud' => 310,  'temperatura' => -25, 'operativa' => 'Sí'],
];

// Función auxiliar para clasificar el nivel de riesgo térmico según la temperatura
function calcularRiesgoTermico(int|float $temp): string {
    if ($temp >= -10) return 'Estable';
    if ($temp >= -29) return 'Frío intenso';
    if ($temp >= -44) return 'Peligroso';
    return 'Extremo'; // -45 °C o inferior
}

// APARTADO B: Recogida y validación de parámetros enviados por GET
$zona_filtro = $_GET['zona'] ?? '';
$altitud_raw = $_GET['altitud_max'] ?? '';

$zonas_validas = ['Norte', 'Sur', 'Oeste', 'todas'];
$errores = [];

// Solo validamos 'zona' si el parámetro no está vacío
if ($zona_filtro !== '' && !in_array($zona_filtro, $zonas_validas, true)) {
    $errores[] = "La zona indicada no es válida.";
}

// Solo validamos 'altitud_max' si viene informada; debe ser numérica y >= 0
$altitud_max = null;
if ($altitud_raw !== '') {
    if (!is_numeric($altitud_raw) || (float)$altitud_raw < 0) {
        $errores[] = "La altitud máxima debe ser un número mayor o igual a 0.";
    } else {
        $altitud_max = (float)$altitud_raw; // Convertimos a float para comparar numéricamente
    }
}

// Si algún filtro es inválido, mostramos error y detenemos el script
if (!empty($errores)) {
    foreach ($errores as $err) {
        echo "<p>Error: " . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . "</p>";
    }
    exit;
}

// Filtrado de estaciones según los criterios válidos
$filtradas = [];
foreach ($estaciones as $est) {
    // Si hay filtro de zona (y no es 'todas') y no coincide, saltamos a la siguiente estación
    if ($zona_filtro !== '' && $zona_filtro !== 'todas' && $est['zona'] !== $zona_filtro) {
        continue;
    }
    // Si hay filtro de altitud y la estación la supera, saltamos
    if ($altitud_max !== null && $est['altitud'] > $altitud_max) {
        continue;
    }
    $filtradas[] = $est; // Si pasa ambos filtros, la guardamos en el array resultante
}

// APARTADO C: Cálculo de estadísticas sobre las estaciones mostradas
$total_estaciones = count($filtradas);
$total_extremos   = 0;
$suma_altitudes   = 0;
$temp_minima      = null; // Usamos null inicialmente para comparar temperaturas negativas sin fallos

foreach ($filtradas as $est) {
    $riesgo = calcularRiesgoTermico($est['temperatura']);
    if ($riesgo === 'Extremo') {
        $total_extremos++; // Incrementamos contador de estaciones en riesgo Extremo
    }
    
    $suma_altitudes += $est['altitud']; // Acumulamos altitudes para la media
    
    // Si es la primera estación o su temperatura es más baja que la mínima guardada, actualizamos
    if ($temp_minima === null || $est['temperatura'] < $temp_minima) {
        $temp_minima = $est['temperatura'];
    }
}

// Formateo de resultados finales controlando el caso de 0 coincidencias (evita división por cero)
$temp_min_texto = ($total_estaciones > 0) ? $temp_minima . " °C" : "No disponible";
$altitud_media_texto = ($total_estaciones > 0) 
    ? number_format($suma_altitudes / $total_estaciones, 2, ',', '.') . " m" 
    : "No disponible";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estaciones Meteorológicas</title>
</head>
<body>
    <h2>Monitorización de Estaciones</h2>
    <?php if ($total_estaciones === 0): ?>
        <p>No se encontraron estaciones que cumplan con los filtros seleccionados.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Estación</th>
                    <th>Zona</th>
                    <th>Altitud (m)</th>
                    <th>Temperatura (°C)</th>
                    <th>Operativa</th>
                    <th>Riesgo Térmico</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filtradas as $est): ?>
                    <tr>
                        <td><?= htmlspecialchars($est['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($est['zona'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $est['altitud'] ?></td>
                        <td><?= $est['temperatura'] ?></td>
                        <td><?= htmlspecialchars($est['operativa'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= calcularRiesgoTermico($est['temperatura']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h3>Resumen estadístico</h3>
    <ul>
        <li><strong>Estaciones mostradas:</strong> <?= $total_estaciones ?></li>
        <li><strong>Estaciones en riesgo Extremo:</strong> <?= $total_extremos ?></li>
        <li><strong>Temperatura mínima registrada:</strong> <?= $temp_min_texto ?></li>
        <li><strong>Altitud media:</strong> <?= $altitud_media_texto ?></li>
    </ul>
</body>
</html>
