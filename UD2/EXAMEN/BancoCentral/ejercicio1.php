<?php
// Comprobamos que la petición sea por método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Error: Acceso no permitido. Envía el formulario correctamente.</p>";
    exit;
}

// Recogida y limpieza básica de datos
$alias = trim($_POST['alias'] ?? '');
$nivel_raw = $_POST['nivel_acceso'] ?? '';
$departamento = $_POST['departamento'] ?? '';
$cert_raw = $_POST['certificaciones'] ?? '';

$errores = [];
$departamentos_validos = ['redes', 'criptografia', 'forense', 'auditoria'];

// Validaciones
if ($alias === '') {
    $errores[] = "El alias no puede estar vacío.";
}

$nivel_acceso = filter_var($nivel_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5]
]);
if ($nivel_acceso === false) {
    $errores[] = "El nivel de acceso debe ser un número entero entre 1 y 5.";
}

if (!in_array($departamento, $departamentos_validos, true)) {
    $errores[] = "El departamento seleccionado no es válido.";
}

// Solo validamos el máximo de certificaciones si el nivel es válido
$max_cert = ($nivel_acceso !== false) ? ($nivel_acceso * 2) : 0;
$certificaciones = filter_var($cert_raw, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => $max_cert]
]);
if ($certificaciones === false) {
    $errores[] = "Las certificaciones deben ser un entero entre 0 y el doble del nivel de acceso.";
}

// Mostrar errores o procesar
if (!empty($errores)) {
    echo "<h3>Se encontraron errores en el alta:</h3><ul>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    exit;
}

// Asignación de rol
if ($certificaciones === 0) {
    $rol = "Monitorización pasiva";
} elseif ($certificaciones <= 4) {
    $rol = "Respuesta a incidentes";
} else {
    $rol = "Contramedidas ofensivas";
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Alta Confirmada</title></head>
<body>
    <h2>Analista registrado con éxito</h2>
    <ul>
        <li><strong>Alias:</strong> <?= htmlspecialchars($alias, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Nivel de acceso:</strong> <?= $nivel_acceso ?></li>
        <li><strong>Departamento:</strong> <?= htmlspecialchars($departamento, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Certificaciones:</strong> <?= $certificaciones ?></li>
        <li><strong>Rol asignado:</strong> <?= $rol ?></li>
    </ul>
</body>
</html>
