<?php
// 1. Verificamos que la petición haya llegado mediante el método HTTP POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Acceso denegado. Debes enviar el formulario mediante POST.</p>";
    exit; // Detenemos la ejecución del script
}

// 2. Recogemos los datos del formulario usando el operador fusión de null (??)
// trim() elimina espacios en blanco al inicio y al final de la cadena
$identificador   = trim($_POST['identificador'] ?? '');
$nivel_raw       = $_POST['nivel_seguridad'] ?? '';
$sector          = $_POST['sector'] ?? '';
$dias_raw        = $_POST['dias_aislamiento'] ?? '';

$errores = []; // Array para acumular los mensajes de error
$sectores_validos = ['mandos', 'energia', 'botanica', 'enfermeria']; // Lista blanca permitida

// 3. Validaciones de cada campo
if ($identificador === '') {
    $errores[] = "El identificador no puede estar vacío.";
}

// filter_var con FILTER_VALIDATE_INT valida que sea un entero real dentro del rango [1, 4]
$nivel_seguridad = filter_var($nivel_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 4]
]);
if ($nivel_seguridad === false) {
    $errores[] = "El nivel de seguridad debe ser un número entero entre 1 y 4.";
}

// in_array(..., true) verifica en modo estricto que el sector sea válido
if (!in_array($sector, $sectores_validos, true)) {
    $errores[] = "El sector seleccionado no es válido.";
}

// Calculamos el tope máximo de días solo si el nivel de seguridad es válido
$max_dias = ($nivel_seguridad !== false) ? ($nivel_seguridad * 15) : 0;
$dias_aislamiento = filter_var($dias_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => $max_dias]
]);
if ($dias_aislamiento === false) {
    $errores[] = "Los días de aislamiento deben ser un entero entre 0 y (nivel_seguridad × 15).";
}

// 4. Si hay errores, los mostramos escapados y detenemos el proceso sin conceder acceso
if (!empty($errores)) {
    echo "<h3>Acceso denegado. Se encontraron los siguientes errores:</h3><ul>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// 5. Lógica de asignación de protocolo según los días de aislamiento
if ($dias_aislamiento <= 7) {
    $protocolo = "Cuarentena estándar (Nivel Verde)";
} elseif ($dias_aislamiento <= 25) {
    $protocolo = "Descontaminación prolongada (Nivel Ámbar)";
} else {
    $protocolo = "Aislamiento biológico estricto (Nivel Rojo)";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Acceso · Búnker Aegis</title>
</head>
<body>
    <h2>Acceso a esclusa autorizado</h2>
    <ul>
        <!-- Escapamos todas las salidas de texto para evitar ataques XSS -->
        <li><strong>Identificador:</strong> <?= htmlspecialchars($identificador, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Nivel de seguridad:</strong> <?= $nivel_seguridad ?></li>
        <li><strong>Sector destino:</strong> <?= htmlspecialchars($sector, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Días de aislamiento:</strong> <?= $dias_aislamiento ?></li>
        <li><strong>Protocolo asignado:</strong> <?= $protocolo ?></li>
    </ul>
</body>
</html>
