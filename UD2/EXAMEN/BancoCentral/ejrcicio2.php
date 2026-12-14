<?php
// Apartado A: Catálogo de nodos
$nodos = [
    ['nodo' => 'Frankfurt-01', 'region' => 'Europa',  'latencia' => 14,  'intentos' => 0,  'activo' => 'Sí'],
    ['nodo' => 'Madrid-Core',  'region' => 'Europa',  'latencia' => 8,   'intentos' => 4,  'activo' => 'Sí'],
    ['nodo' => 'WallSt-Alpha', 'region' => 'América', 'latencia' => 85,  'intentos' => 28, 'activo' => 'Sí'],
    ['nodo' => 'Zurich-Vault', 'region' => 'Europa',  'latencia' => 19,  'intentos' => 0,  'activo' => 'Sí'],
    ['nodo' => 'Tokyo-Nexus',  'region' => 'Asia',    'latencia' => 210, 'intentos' => 64, 'activo' => 'No'],
    ['nodo' => 'Londres-Edge', 'region' => 'Europa',  'latencia' => 22,  'intentos' => 15, 'activo' => 'Sí'],
    ['nodo' => 'Singapur-Hub', 'region' => 'Asia',    'latencia' => 195, 'intentos' => 82, 'activo' => 'No'],
];

// Función auxiliar para calcular riesgo
function obtenerRiesgo(int $intentos): string {
    if ($intentos === 0) return 'Limpio';
    if ($intentos <= 10) return 'Sospechoso';
    if ($intentos <= 50) return 'Comprometido';
    return 'Crítico';
}

// Apartado B: Recogida y validación de filtros GET
$region_filtro = $_GET['region'] ?? '';
$latencia_raw  = $_GET['latencia_max'] ?? '';

$regiones_validas = ['Europa', 'América', 'Asia', 'todas'];
$errores = [];

if ($region_filtro !== '' && !in_array($region_filtro, $regiones_validas, true)) {
    $errores[] = "La región seleccionada no es válida.";
}

$latencia_max = null;
if ($latencia_raw !== '') {
    if (!is_numeric($latencia_raw) || (float)$latencia_raw <= 0) {
        $errores[] = "La latencia máxima debe ser un número mayor que 0.";
    } else {
        $latencia_max = (float)$latencia_raw;
    }
}

if (!empty($errores)) {
    foreach ($errores as $err) {
        echo "<p>Error: " . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . "</p>";
    }
    exit;
}

// Filtrado de datos
$filtrados = [];
foreach ($nodos as $n) {
    // Filtro región (si existe y no es 'todas')
    if ($region_filtro !== '' && $region_filtro !== 'todas' && $n['region'] !== $region_filtro) {
        continue;
    }
    // Filtro latencia
    if ($latencia_max !== null && $n['latencia'] > $latencia_max) {
        continue;
    }
    $filtrados[] = $n;
}

// Apartado C: Cálculo de estadísticas
$total_nodos = count($filtrados);
$suma_intentos = 0;
$total_criticos = 0;
$suma_latencias = 0;

foreach ($filtrados as $n) {
    $riesgo = obtenerRiesgo($n['intentos']);
    $suma_intentos += $n['intentos'];
    $suma_latencias += $n['latencia'];
    if ($riesgo === 'Crítico') {
        $total_criticos++;
    }
}

$latencia_media = ($total_nodos > 0) 
    ? number_format($suma_latencias / $total_nodos, 2, ',', '.') . " ms" 
    : "No disponible";
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Monitorización de Red</title></head>
<body>
    <h2>Resultados de vigilancia</h2>
    <?php if ($total_nodos === 0): ?>
        <p>No se encontraron nodos que coincidan con los filtros aplicados.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Nodo</th><th>Región</th><th>Latencia (ms)</th><th>Intentos</th><th>Activo</th><th>Riesgo</th>
            </tr>
            <?php foreach ($filtrados as $n): ?>
                <tr>
                    <td><?= htmlspecialchars($n['nodo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($n['region'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $n['latencia'] ?></td>
                    <td><?= $n['intentos'] ?></td>
                    <td><?= htmlspecialchars($n['activo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= obtenerRiesgo($n['intentos']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h3>Resumen</h3>
    <ul>
        <li><strong>Total de nodos:</strong> <?= $total_nodos ?></li>
        <li><strong>Suma de intentos de intrusión:</strong> <?= $suma_intentos ?></li>
        <li><strong>Nodos en estado Crítico:</strong> <?= $total_criticos ?></li>
        <li><strong>Latencia media:</strong> <?= $latencia_media ?></li>
    </ul>
</body>
</html>
