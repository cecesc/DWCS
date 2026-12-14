<?php
// 1. Verificamos que la petición haya llegado mediante el método HTTP POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Acceso denegado. Debes enviar el formulario por POST.</p>";
    exit; // Detenemos la ejecución inmediatamente
}

// 2. Recogemos los datos del formulario usando el operador fusión de null (??)
// trim() elimina espacios en blanco al inicio y al final de la cadena
$jefe_brigada   = trim($_POST['jefe_brigada'] ?? '');
$efectivos_raw  = $_POST['efectivos'] ?? '';
$division       = $_POST['division'] ?? '';
$simulacros_raw = $_POST['simulacros'] ?? '';

$errores = []; // Array para acumular los mensajes de error
$divisiones_validas = ['geologia', 'rescate', 'sanidad', 'logistica']; // Lista blanca permitida

// 3. Validaciones de cada campo
if ($jefe_brigada === '') {
    $errores[] = "El nombre del jefe de brigada no puede estar vacío.";
}

// filter_var con FILTER_VALIDATE_INT valida que sea un número entero real y esté dentro del rango
$efectivos = filter_var($efectivos_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 4, 'max_range' => 20]
]);
if ($efectivos === false) {
    $errores[] = "El número de efectivos debe ser un entero entre 4 y 20.";
}

// in_array(..., true) comprueba en modo estricto que la división exista en nuestra lista blanca
if (!in_array($division, $divisiones_validas, true)) {
    $errores[] = "La división seleccionada no es válida.";
}

// Calculamos el tope máximo de simulacros solo si el campo efectivos es válido
$max_simulacros = ($efectivos !== false) ? ($efectivos * 3) : 0;
$simulacros = filter_var($simulacros_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => $max_simulacros]
]);
if ($simulacros === false) {
    $errores[] = "Los simulacros deben ser un entero entre 0 y (efectivos × 3).";
}

// 4. Si hay algún error, los mostramos escapados y detenemos el proceso sin registrar
if (!empty($errores)) {
    echo "<h3>Errores en el registro de la brigada:</h3><ul>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// 5. Lógica de asignación de sector según el número de simulacros
if ($simulacros <= 2) {
    $sector = "Perímetro de seguridad (zona verde)";
} elseif ($simulacros <= 8) {
    $sector = "Apoyo en puertos y refugios";
} else {
    $sector = "Zona de exclusión volcánica";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Brigada</title>
</head>
<body>
    <h2>Brigada registrada con éxito</h2>
    <ul>
        <!-- Escapamos todas las salidas de texto para evitar ataques XSS -->
        <li><strong>Jefe de brigada:</strong> <?= htmlspecialchars($jefe_brigada, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Efectivos:</strong> <?= $efectivos ?></li>
        <li><strong>División:</strong> <?= htmlspecialchars($division, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Simulacros realizados:</strong> <?= $simulacros ?></li>
        <li><strong>Sector asignado:</strong> <?= $sector ?></li>
    </ul>
</body>
</html>
