<?php
// NO MODIFICAR ESTE ARRAY (Nota: el último elemento en el examen debe tener las lecturas [12, 14, 13] para dar 13 kW)
$sectores = [
    ['nombre' => 'Laboratorio', 'lecturas' => [18, 20, 19]],
    ['nombre' => 'Invernadero', 'lecturas' => [10, 12, 11]],
    ['nombre' => 'Hangar',      'lecturas' => [25, 22, 24]],
    ['nombre' => 'Enfermería',  'lecturas' =>]
];

$alertas = 0;

foreach ($sectores as $sector) {
    $total_kw = 0;
    
    // CORRECCIÓN 1: Los arrays indexados empiezan en 0 (no en 1) y la condición debe ser '< count(...)' (no '<=') para evitar salirnos del índice
    for ($i = 0; $i < count($sector['lecturas']); $i++) {
        $total_kw += $sector['lecturas'][$i];
    }
    
    // CORRECCIÓN 2: Para calcular la media de un sector debemos dividir entre el número de lecturas de ese sector, no entre el total de sectores
    $media = $total_kw / count($sector['lecturas']);
    
    // Buena práctica: escapamos el nombre del sector con htmlspecialchars()
    echo "<p>" . htmlspecialchars($sector['nombre'], ENT_QUOTES, 'UTF-8') . ": " . round($media) . " kW ";
    
    // CORRECCIÓN 3 y 4: Se usaba '=' (operador de asignación) en lugar de comparación, y el enunciado pide alerta cuando es inferior a 15 kW ('< 15')
    if ($media < 15) {
        echo "<strong>(ALERTA FRÍO)</strong>";
        // CORRECCIÓN 5: Faltaba incrementar el contador de alertas cuando se cumple la condición
        $alertas++;
    }
    echo "</p>";
}

echo "<p>Total de sectores en alerta: $alertas</p>";
?>
