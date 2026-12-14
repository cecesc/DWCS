<?php
// NO MODIFICAR ESTE ARRAY
$niveles = [
    ['nombre' => 'Nivel-1-Mando',   'sensores' => [92, 90, 94]],
    ['nombre' => 'Nivel-2-Vivienda','sensores' => [80, 82, 78]],
    ['nombre' => 'Nivel-3-Cultivos','sensores' => [88, 86, 87]],
    ['nombre' => 'Nivel-4-Reactor', 'sensores' =>]
];

$alertas = 0;

foreach ($niveles as $nivel) {
    $suma = 0;
    
    // CORRECCIÓN 1: Los arrays indexados empiezan en posición 0 (no en 1) y el límite debe ser '< count(...)' (no '<=') para no desbordar el índice
    for ($i = 0; $i < count($nivel['sensores']); $i++) {
        $suma += $nivel['sensores'][$i];
    }
    
    // CORRECCIÓN 2: Para hallar la pureza media de un nivel se divide entre el número de sensores de ese nivel (count($nivel['sensores'])), no entre el total de niveles
    $media = $suma / count($nivel['sensores']);
    
    // Buena práctica de seguridad: escapamos el nombre del nivel con htmlspecialchars()
    echo "<p>" . htmlspecialchars($nivel['nombre'], ENT_QUOTES, 'UTF-8') . ": " . round($media) . "% ";
    
    // CORRECCIÓN 3 y 4: Se usaba '=' (operador de asignación) en lugar de comparación, y el enunciado pide alerta cuando la media es inferior al 85% ('< 85')
    if ($media < 85) {
        echo "<strong>(AIRE CONTAMINADO)</strong>";
        // CORRECCIÓN 5: Faltaba incrementar el contador de alertas cuando se cumple la condición
        $alertas++;
    }
    echo "</p>";
}

echo "<p>Total de niveles en alerta: $alertas</p>";
?>
