<?php

// Recogemos el texto de búsqueda por POST y quitamos espacios sobrantes con trim
$busqueda = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $busqueda = trim($_POST['q'] ?? '');
}

// Array de ejemplo con caracteres especiales (< y &)
$drones = [
    ['modelo' => 'Halcón <1>', 'bateria' => 100],
    ['modelo' => 'Águila & Co', 'bateria' => 50],
];

// Guardamos primero los resultados en un array para separar la lógica de la salida HTML
$resultados = [];
foreach ($drones as $dron) {
    // Pasamos a minúsculas para buscar sin distinguir mayúsculas ni minúsculas
    $modeloMinusculas = strtolower($dron['modelo']);
    $busquedaMinusculas = strtolower($busqueda);

    // Comparamos con === y comprobamos si está vacío o si coincide parte del texto
    if ($busquedaMinusculas === '' || strpos($modeloMinusculas, $busquedaMinusculas) !== false) {
        $resultados[] = $dron;
    }
}

$totalMostrados = count($resultados);
$totalCatalogo = count($drones);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Revisión con POST</title>
</head>
<body>
    <!-- Formulario de búsqueda por POST -->
    <form method="post" action="revision.php">
        <label>
            Buscar modelo:
            <input type="text" name="q" value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <button type="submit">Buscar</button>
    </form>

    <?php foreach ($resultados as $dron): ?>
        <!-- Escapamos con htmlspecialchars para que <, > y & se vean como texto y no se ejecuten -->
        <p>
            Modelo: <?= htmlspecialchars($dron['modelo'], ENT_QUOTES, 'UTF-8') ?> -
            Batería: <?= htmlspecialchars((string)$dron['bateria'], ENT_QUOTES, 'UTF-8') ?>%
        </p>
    <?php endforeach; ?>

    <!-- Mostramos los contadores escapados -->
    <p>
        Mostrados: <?= htmlspecialchars((string)$totalMostrados, ENT_QUOTES, 'UTF-8') ?> de
        <?= htmlspecialchars((string)$totalCatalogo, ENT_QUOTES, 'UTF-8') ?>
    </p>
</body>
</html>