<?php
// NO MODIFICAR ESTE ARRAY (Nota: asegúrate de que FW-Backup tenga sus datos [75, 80, 85] como en el cálculo esperado)
$cortafuegos = [
    ['nombre' => 'FW-Perimetro', 'bloqueos' => [60, 70, 65]],
    ['nombre' => 'FW-BaseDatos', 'bloqueos' => [80, 85, 90]],
    ['nombre' => 'FW-Interno',   'bloqueos' => [40, 50, 45]],
    ['nombre' => 'FW-Backup',    'bloqueos' =>]
];

$alertas = 0;

foreach ($cortafuegos as $fw) {
    $suma = 0;
    
    // CORRECCIÓN 1: Los arrays en PHP empiezan en índice 0, no en 1, y deben llegar hasta < count() (no <=)
    for ($i = 0; $i < count($fw['bloqueos']); $i++) {
        $suma += $fw['bloqueos'][$i];
    }
    
    // CORRECCIÓN 2: Se debe dividir entre el total de mediciones de ese servidor (count($fw['bloqueos'])), no entre el total de servidores
    $media = $suma / count($fw['bloqueos']);
    
    // Buena práctica: escapar salida HTML
    echo "<p>" . htmlspecialchars($fw['nombre'], ENT_QUOTES, 'UTF-8') . ": " . round($media) . "% ";
    
    // CORRECCIÓN 3 y 4: Se usaba '=' (asignación) en lugar de comparación, y el enunciado pide superar el 75% ('> 75')
    if ($media > 75) {
        echo "<strong>(ALERTA)</strong>";
        // CORRECCIÓN 5: Faltaba incrementar el contador de alertas
        $alertas++;
    }
    echo "</p>";
}

echo "<p>Total de servidores en alerta: $alertas</p>";
?>
