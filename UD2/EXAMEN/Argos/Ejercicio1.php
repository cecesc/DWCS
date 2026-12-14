<?php
$errores = [];
$valido = false;

// compruebo que me llegue por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $edad = $_POST['edad'] ?? '';
    $especialidad = $_POST['especialidad'] ?? '';
    $experiencia = $_POST['experiencia'] ?? '';

    // nombre no vacío
    if ($nombre === '') {
        $errores[] = "El nombre no puede estar vacío.";
    }

    // edad entera entre 18 y 70
    if (filter_var($edad, FILTER_VALIDATE_INT) === false || $edad < 18 || $edad > 70) {
        $errores[] = "La edad tiene que ser un entero entre 18 y 70.";
    }

    // especialidad válida
    $validas = ['ingenieria', 'medicina', 'seguridad', 'ciencia'];
    if (!in_array($especialidad, $validas)) {
        $errores[] = "La especialidad no es válida.";
    }

    // experiencia entera entre 0 y edad - 18
    $maxExp = is_numeric($edad) ? ($edad - 18) : 0;
    if (filter_var($experiencia, FILTER_VALIDATE_INT) === false || $experiencia < 0 || $experiencia > $maxExp) {
        $errores[] = "La experiencia debe ser un entero entre 0 y " . max(0, $maxExp) . " años.";
    }

    // si no hay errores calculo la asignación
    if (empty($errores)) {
        $valido = true;
        $edad = (int)$edad;
        $experiencia = (int)$experiencia;

        if ($experiencia < 3) {
            $asignacion = "Evacuación y apoyo logístico";
        } elseif ($experiencia <= 9) {
            $asignacion = "Defensa de la estación";
        } else {
            $asignacion = "Operaciones especiales";
        }
    }
} else {
    $errores[] = "Acceso no permitido, usa el formulario.";
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Movilización</title><link rel="stylesheet" href="estilo.css"></head><body><h1>Movilización</h1><section><h2>Resultado del registro</h2><?php
if ($valido) {
    // muestro la ficha escapando los datos
    echo "<p><strong>Nombre:</strong> " . htmlspecialchars($nombre) . "</p>";
    echo "<p><strong>Edad:</strong> $edad años</p>";
    echo "<p><strong>Especialidad:</strong> " . htmlspecialchars(ucfirst($especialidad)) . "</p>";
    echo "<p><strong>Experiencia:</strong> $experiencia años</p>";
    echo "<p><strong>Asignación:</strong> $asignacion</p>";
} else {
    // saco los fallos
    echo "<ul>";
    foreach ($errores as $err) {
        echo "<li class='alerta'>" . htmlspecialchars($err) . "</li>";
    }
    echo "</ul>";
}
?></section><p><a href="index.html">Volver al centro de mando</a></p></body></html>
