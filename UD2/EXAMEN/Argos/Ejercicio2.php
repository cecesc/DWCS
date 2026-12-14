<?php
// datos de los planetas
$planetas = [
    ['planeta' => 'Vulcano',      'sector' => 'Alfa',  'distancia' => 16,  'naves' => 0,  'habitable' => 'Sí'],
    ['planeta' => 'Andoria',      'sector' => 'Alfa',  'distancia' => 11,  'naves' => 3,  'habitable' => 'Sí'],
    ['planeta' => "Qo'noS",       'sector' => 'Beta',  'distancia' => 90,  'naves' => 12, 'habitable' => 'Sí'],
    ['planeta' => 'Risa',         'sector' => 'Alfa',  'distancia' => 45,  'naves' => 0,  'habitable' => 'Sí'],
    ['planeta' => 'Ceti Alpha V', 'sector' => 'Beta',  'distancia' => 75,  'naves' => 25, 'habitable' => 'No'],
    ['planeta' => 'Talos IV',     'sector' => 'Beta',  'distancia' => 120, 'naves' => 8,  'habitable' => 'Sí'],
    ['planeta' => 'Delta IX',     'sector' => 'Delta', 'distancia' => 250, 'naves' => 42, 'habitable' => 'No'],
];

// pillo los filtros por GET
$sector = $_GET['sector'] ?? '';
$distMax = $_GET['distancia_max'] ?? '';
$errores = [];
$filtrados = [];

// valido sector si me llega algo
$sectoresOk = ['Alfa', 'Beta', 'Delta', 'todos'];
if ($sector !== '' && !in_array($sector, $sectoresOk)) {
    $errores[] = "El sector no es válido.";
}

// valido distancia máxima si no está vacía
if ($distMax !== '' && (!is_numeric($distMax) || $distMax < 0)) {
    $errores[] = "La distancia máxima tiene que ser un número positivo o cero.";
}

// contadores para estadísticas
$total = 0;
$sumaNaves = 0;
$criticos = 0;
$sumaDist = 0;

if (empty($errores)) {
    // filtro los planetas que cumplan
    foreach ($planetas as $p) {
        if ($sector !== '' && $sector !== 'todos' && $p['sector'] !== $sector) {
            continue;
        }
        if ($distMax !== '' && $p['distancia'] > (float)$distMax) {
            continue;
        }

        // calculo amenaza
        if ($p['naves'] === 0) {
            $p['amenaza'] = "Seguro";
        } elseif ($p['naves'] <= 5) {
            $p['amenaza'] = "Bajo";
        } elseif ($p['naves'] <= 15) {
            $p['amenaza'] = "Alto";
        } else {
            $p['amenaza'] = "Crítico";
            $criticos++;
        }

        $sumaNaves += $p['naves'];
        $sumaDist += $p['distancia'];
        $filtrados[] = $p;
    }
    $total = count($filtrados);
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Vigilancia galáctica</title><link rel="stylesheet" href="estilo.css"></head><body><h1>Vigilancia galáctica</h1><section><table><thead><tr><th>Planeta</th><th>Sector</th><th>Distancia</th><th>Naves</th><th>Habitable</th><th>Amenaza</th></tr></thead><tbody><?php
// pinto las filas si no hay errores
if (empty($errores)) {
    foreach ($filtrados as $p) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($p['planeta']) . "</td>";
        echo "<td>" . htmlspecialchars($p['sector']) . "</td>";
        echo "<td>{$p['distancia']} AL</td>";
        echo "<td>{$p['naves']}</td>";
        echo "<td>" . htmlspecialchars($p['habitable']) . "</td>";
        echo "<td>{$p['amenaza']}</td>";
        echo "</tr>";
    }
}
?></tbody></table><p><?php
// muestro errores, aviso si está vacío o las estadísticas
if (!empty($errores)) {
    foreach ($errores as $err) {
        echo "<span class='alerta'>" . htmlspecialchars($err) . "</span><br>";
    }
} else {
    if ($total === 0) {
        echo "No se encontraron planetas con esos filtros.<br><br>";
    }
    $media = ($total > 0) ? number_format($sumaDist / $total, 2, ',', '.') . " AL" : "no disponible";
    echo "Planetas: $total | Naves hostiles: $sumaNaves | Críticos: $criticos | Distancia media: $media";
}
?></p></section><p><a href="index.html">Volver al centro de mando</a></p></body></html>
