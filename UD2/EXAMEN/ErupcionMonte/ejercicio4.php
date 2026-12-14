<?php
// NO MODIFICAR ESTE ARRAY
$turbinas = [
    ['nombre' => 'Turbina-Alfa',  'presiones' => [100, 110, 105]],
    ['nombre' => 'Turbina-Beta',  'presiones' => [125, 130, 135]],
    ['nombre' => 'Turbina-Gamma', 'presiones' => [90, 95, 85]],
    ['nombre' => 'Turbina-Delta', 'presiones' =>]
];

$alertas = 0;

foreach ($turbinas as $turbina) {
    $suma_presion = 0;
    
    // CORRECCIÓN 1: Los arrays indexados en PHP comienzan en la posición 0 (no en 1) y el límite debe ser '< count(...)' (no '<=') para no salirse del índice máximo
    for ($i = 0; $i < count($turbina['presiones']); $i++) {
        $suma_presion += $turbina['presiones'][$i];
    }
    
    // CORRECCIÓN 2: Para hallar la presión media de una turbina se divide entre el total de lecturas de esa turbina (count($turbina['presiones'])), no entre el total de turbinas
    $media = $suma_presion / count($turbina['presiones']);
    
    // Buena práctica de seguridad: escapamos el texto del nombre con htmlspecialchars()
    echo "<p>" . htmlspecialchars($turbina['nombre'], ENT_QUOTES, 'UTF-8') . ": " . round($media) . " bares ";
    
    // CORRECCIÓN 3 y 4: Se utilizaba '=' (asignación) en lugar de comparación, y el enunciado pide alerta cuando la media es superior o igual a 120 bares ('>= 120')
    if ($media >= 120) {
        echo "<strong>(SOBREPRESIÓN)</strong>";
        // CORRECCIÓN 5: Faltaba incrementar el contador de alertas cuando se supera el umbral
        $alertas++;
    }
    echo "</p>";
}

echo "<p>Total de turbinas en alerta: $alertas</p>";
?>
