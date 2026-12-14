<?php
// TODO: implementar recepción, validación y lógica del ejercicio.
// almacena estos datos ficticios en un array multidimensional

// 1. Datos

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 2. Recibir parámetros de búsqueda: sector y distancia máxima

    // 3. filtrar los planetas según los parámetros de búsqueda
}



$DATA = [
    [
        'planeta' => 'Vulcano',
        'sector' => 'Alfa',
        'distancia' => 16,
        'naves' => 0,
        'habitable' => true
    ],
    [
        'planeta' => 'Andoria',
        'sector' => 'Alfa',
        'distancia' => 11,
        'naves' => 3,
        'habitable' => true
    ],
    [
        'planeta' => "Qo'noS",
        'sector' => 'Beta',
        'distancia' => 90,
        'naves' => 12,
        'habitable' => true
    ],
    [
        'planeta' => 'Risa',
        'sector' => 'Alfa',
        'distancia' => 45,
        'naves' => 0,
        'habitable' => true
    ],
    [
        'planeta' => 'Ceti Alpha V',
        'sector' => 'Beta',
        'distancia' => 75,
        'naves' => 25,
        'habitable' => false
    ],
    [
        'planeta' => 'Talos IV',
        'sector' => 'Beta',
        'distancia' => 120,
        'naves' => 8,
        'habitable' => true
    ],
    [
        'planeta' => 'Delta IX',
        'sector' => 'Delta',
        'distancia' => 250,
        'naves' => 42,
        'habitable' => false
    ]
];

$data = $DATA;
$sector_ok = $distancia_max_ok = '';

$filtered_data = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sector = trim($_GET['sector'] ?? '');
    $sector_ok = in_array($sector, ['Alfa', 'Beta', 'Delta', 'todos']);

    $distancia_max = trim($_GET['distancia_max'] ?? '');
    $distancia_max_ok = is_numeric($distancia_max) && $distancia_max > 0;

    if ($sector_ok && $distancia_max_ok) {
        // array_filter
        foreach ($data as $planeta) {
            if ($planeta['sector'] === $sector && $planeta['distancia'] <= (int)$distancia_max) {
                $filtered_data[] = $planeta;
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Vigilancia galáctica</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <h1>Vigilancia galáctica</h1>
    <section>
        <table>
            <thead>
                <tr>
                    <th>Planeta</th>
                    <th>Sector</th>
                    <th>Distancia</th>
                    <th>Naves</th>
                    <th>Habitable</th>
                    <th>Amenaza</th>
                </tr>
            </thead>
            <tbody>
                <?php // TODO: generar filas de planetas. 
                // 4. mostrar los planetas filtrados en una tabla HTML
                    // muestra todos los campos y el nivel de amenaza calculado:
                    // 0 naves, Seguro; 1–5, Bajo; 6–15, Alto; más de 15, Crítico.
                    $display_data = $filtered_data;
                    if (count($display_data) === 0) {
                        $display_data = $data;
                    }

                    foreach ($display_data as $planeta) {
                        echo "<tr>";
                        echo "<td>{$planeta['planeta']}</td>";
                        echo "<td>{$planeta['sector']}</td>";
                        echo "<td>{$planeta['distancia']}</td>";
                        echo "<td>{$planeta['naves']}</td>";
                        echo "<td>" . ($planeta['habitable'] ? 'Sí' : 'No') . "</td>";
                        if ($planeta['naves'] == 0) {
                            echo "<td>Seguro</td>";
                        } elseif ($planeta['naves'] >= 1 && $planeta['naves'] <= 5) {
                            echo "<td>Bajo</td>";
                        } elseif ($planeta['naves'] >= 6 && $planeta['naves'] <= 15) {
                            echo "<td>Alto</td>";
                        } else {
                            echo "<td>Crítico</td>";
                        }
                        echo "</tr>";
                    }
                ?></tbody>
        </table>
        <p><?php // TODO: mensajes y estadísticas. 
        // 5. mensajes
        // 6. ERRORES
            if ($sector_ok && $distancia_max_ok) {
                $total_planetas = count($data);
                $total_naves = array_sum(array_column($data, 'naves'));
                $total_criticos = count(array_filter($data, function ($planeta) {
                    return $planeta['amenaza'] === 'Crítico';
                }));
                $distancia_media = $total_planetas > 0 ? round(array_sum(array_column($data, 'distancia')) / $total_planetas, 2) : 0;
                
                echo "$sector, máximo $distancia_max AL → $total_planetas planetas, $total_naves naves, $total_criticos críticos, media $distancia_media AL";
            }


            function createErrorMsg($message) {
                return "<p style='color:red;'>Error: $message</p>";
            }
               
            // ERROR
            if (!$sector_ok && $sector !== '') {
                echo createErrorMsg("Sector tiene que ser uno de: Alpha, Beta, Gamma, Delta, todos.");
            } 
            if (!$distancia_max_ok && $distancia_max !== '') {
                echo createErrorMsg("La distancia máxima debe ser un número.");
            } 
            if (empty($data)) {
                echo createErrorMsg("No se encontraron planetas que coincidan con los criterios de búsqueda.");
            } 
            ?></p>
    </section>
    <p><a href="index.html">Volver al centro de mando</a></p>
</body>

</html>