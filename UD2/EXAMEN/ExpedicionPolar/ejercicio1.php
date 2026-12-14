<?php
// 1. Comprobamos que la petición haya llegado mediante el método HTTP POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Acceso denegado. Debes enviar el formulario por POST.</p>";
    exit; // Detiene la ejecución del script para no procesar nada más
}

// 2. Recogemos los datos de $_POST usando el operador fusión de null (??) por si no existen
// trim() elimina espacios en blanco innecesarios al principio y al final del texto
$nombre       = trim($_POST['nombre'] ?? '');
$edad_raw     = $_POST['edad'] ?? '';
$rol          = $_POST['rol'] ?? '';
$misiones_raw = $_POST['misiones'] ?? '';

$errores = []; // Array donde acumularemos todos los mensajes de error detectados
$roles_validos = ['geologo', 'medico', 'mecanico', 'meteorologo']; // Lista blanca de roles permitidos

// 3. Validaciones de cada campo
if ($nombre === '') {
    $errores[] = "El nombre no puede estar vacío.";
}

// filter_var con FILTER_VALIDATE_INT comprueba que sea un número entero real y esté en el rango
$edad = filter_var($edad_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 21, 'max_range' => 65]
]);
if ($edad === false) {
    $errores[] = "La edad debe ser un número entero entre 21 y 65 años.";
}

// in_array(..., true) verifica en modo estricto que el rol esté dentro de los permitidos
if (!in_array($rol, $roles_validos, true)) {
    $errores[] = "El rol seleccionado no es válido.";
}

// Calculamos el máximo de misiones permitidas solo si la edad pasó la validación anterior
$max_misiones = ($edad !== false) ? ($edad - 20) : 0;
$misiones = filter_var($misiones_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => $max_misiones]
]);
if ($misiones === false) {
    $errores[] = "Las misiones deben ser un entero entre 0 y (edad - 20).";
}

// 4. Si el array de errores no está vacío, los mostramos y cortamos la ejecución
if (!empty($errores)) {
    echo "<h3>No se pudo completar el registro:</h3><ul>";
    foreach ($errores as $error) {
        // htmlspecialchars() evita inyección de código HTML/XSS
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// 5. Lógica de negocio: asignamos el destino según el número de misiones
if ($misiones <= 1) {
    $destino = "Base principal (interior)";
} elseif ($misiones <= 5) {
    $destino = "Exploración de perímetro";
} else {
    $destino = "Vanguardia en glaciar";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Expedición</title>
</head>
<body>
    <h2>Personal registrado correctamente</h2>
    <ul>
        <!-- Escapamos siempre los textos introducidos por el usuario al imprimirlos -->
        <li><strong>Nombre:</strong> <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Edad:</strong> <?= $edad ?> años</li>
        <li><strong>Rol:</strong> <?= htmlspecialchars($rol, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Misiones previas:</strong> <?= $misiones ?></li>
        <li><strong>Destino asignado:</strong> <?= $destino ?></li>
    </ul>
</body>
</html>