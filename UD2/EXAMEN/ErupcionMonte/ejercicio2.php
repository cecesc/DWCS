<?php
// APARTADO A: Array multidimensional asociativo con los datos ficticios de las boyas
$boyas = [
    ['nombre' => 'Ignis-Norte',   'cuadrante' => 'Norte', 'profundidad' => 450,  'magnitud' => 6.4, 'activa' => 'Sí'],
    ['nombre' => 'Basalto-01',    'cuadrante' => 'Este',  'profundidad' => 120,  'magnitud' => 2.1, 'activa' => 'Sí'],
    ['nombre' => 'Caldera-Sur',   'cuadrante' => 'Sur',   'profundidad' => 890,  'magnitud' => 7.2, 'activa' => 'Sí'],
    ['nombre' => 'Magma-West',    'cuadrante' => 'Oeste', 'profundidad' => 310,  'magnitud' => 4.5, 'activa' => 'No'],
    ['nombre' => 'Coral-East',    'cuadrante' => 'Este',  'profundidad' => 95,   'magnitud' => 1.8, 'activa' => 'Sí'],
    ['nombre' => 'Fosa-Profunda', 'cuadrante' => 'Sur',   'profundidad' => 1450, 'magnitud' => 5.8, 'activa' => 'Sí'],
    ['nombre' => 'Arrecife-04',   'cuadrante' => 'Oeste', 'profundidad' => 210,  'magnitud' => 3.2, 'activa' => 'No'],
];

// Función auxiliar que clasifica el nivel de alerta sísmica según la magnitud
function obtenerNivelAlerta(float $magnitud): string {
    if ($magnitud < 3.0) return 'Normal';
    if ($magnitud <= 4.9) return 'Precaución';
    if ($magnitud <= 6.9) return 'Peligro';
    return 'Crítico'; // 7.0 o superior
}

// APARTADO B: Recogida y validación de parámetros enviados por GET
$cuadrante_filtro = $_GET['cuadrante'] ?? '';
$profundidad_raw  = $_GET['profundidad_max'] ?? '';

$cuadrantes_validos = ['Norte', 'Sur', 'Este', 'Oeste', 'todas', 'todos'];
$errores = [];

// Validamos 'cuadrante' solo si viene informado (no vacío)
if ($cuadrante_filtro !== '' && !in_array($cuadrante_filtro, $cuadrantes_validos, true)) {
    $errores[] = "El cuadrante seleccionado no es válido.";
}

// Validamos 'profundidad_max' solo si viene informada; debe ser numérica y > 0
$profundidad_max = null;
if ($profundidad_raw !== '') {
    if (!is_numeric($profundidad_raw) || (float)$profundidad_raw <= 0) {
        $errores[] = "La profundidad máxima debe ser un número mayor que 0.";
    } else {
        $profundidad_max = (float)$profundidad_raw;
    }
}

// Si hay errores en los parámetros GET, informamos y detenemos el script
if (!empty($errores)) {
    foreach ($errores as $err) {
        echo "<p>Error: " . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . "</p>";
    }
    exit;
}

// Filtrado del catálogo según los criterios recibidos
$filtradas = [];
foreach ($boyas as $b) {
    // Si se especificó un cuadrante concreto (distinto de 'todos'/'todas') y no coincide, descartamos
    if ($cuadrante_filtro !== '' && $cuadrante_filtro !== 'todos' && $cuadrante_filtro !== 'todas' && $b['cuadrante'] !== $cuadrante_filtro) {
        continue;
    }
    // Si se especificó profundidad máxima y la boya la supera, descartamos
    if ($profundidad_max !== null && $b['profundidad'] > $profundidad_max) {
        continue;
    }
    $filtradas[] = $b; // Cumple ambos filtros
}

// APARTADO C: Cálculo de estadísticas sobre las boyas filtradas
$total_boyas      = count($filtradas);
$total_criticas   = 0;
$suma_profundidad = 0;
$magnitud_maxima  = null; // Inicializamos en null para comparar de forma segura

foreach ($filtradas as $b) {
    $alerta = obtenerNivelAlerta($b['magnitud']);
    if ($alerta === 'Crítico') {
        $total_criticas++;
    }
    
    $suma_profundidad += $b['profundidad'];
    
    // Guardamos la magnitud más alta encontrada
    if ($magnitud_maxima === null || $b['magnitud'] > $magnitud_maxima) {
        $magnitud_maxima = $b['magnitud'];
    }
}

// Preparamos los textos finales controlando el caso de 0 coincidencias (evita división por cero)
$mag_max_texto = ($total_boyas > 0) 
    ? number_format($magnitud_maxima, 1, ',', '.') 
    : "No disponible";

$prof_media_texto = ($total_boyas > 0) 
    ? number_format($suma_profundidad / $total_boyas, 2, ',', '.') . " m" 
    : "No disponible";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vigilancia de Boyas Sísmicas</title>
</head>
<body>
    <h2>Estado de la red de boyas</h2>
    <?php if ($total_boyas === 0): ?>
        <p>No hay boyas que coincidan con los filtros seleccionados.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Boya</th>
                    <th>Cuadrante</th>
                    <th>Profundidad (m)</th>
                    <th>Magnitud</th>
                    <th>Activa</th>
                    <th>Nivel de Alerta</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filtradas as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($b['cuadrante'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $b['profundidad'] ?></td>
                        <td><?= number_format($b['magnitud'], 1, ',', '.') ?></td>
                        <td><?= htmlspecialchars($b['activa'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= obtenerNivelAlerta($b['magnitud']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h3>Resumen sísmico</h3>
    <ul>
        <li><strong>Total de boyas mostradas:</strong> <?= $total_boyas ?></li>
        <li><strong>Boyas en nivel Crítico:</strong> <?= $total_criticas ?></li>
        <li><strong>Magnitud máxima registrada:</strong> <?= $mag_max_texto ?></li>
        <li><strong>Profundidad media:</strong> <?= $prof_media_texto ?></li>
    </ul>
</body>
</html>
