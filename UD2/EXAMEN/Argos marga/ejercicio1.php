<?php
// TODO: implementar recepción, validación y lógica del ejercicio.
$nombre = $edad = $especialidad = $experiencia = "";
$procesados = $nombreValido = $edadValido = $especialidadValido = $experienciaValido = false;

// Comprueba el método
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // nombre no vacío
    $nombre = trim($_POST["nombre"]);
    if ($nombre != "") {
        $nombreValido = true;
    }
        
    // edad entera de 18 a 70
    $edad = trim($_POST["edad"]);
    $edadIsInt = filter_var((int) $edad, FILTER_VALIDATE_INT);
    if ($edadIsInt && $edad >= 18 && $edad <= 70) {
        $edadValido = true;
    }

    // especialidad entre ingenieria, medicina, seguridad y ciencia
    $especialidad = trim($_POST["especialidad"]);
    if (in_array($especialidad, ["ingenieria", "medicina", "seguridad", "ciencia"])) {
        $especialidadValido = true;
    }

    // experiencia entera entre 0 y edad menos 18.
    $experiencia = trim($_POST["experiencia"]);
    $experienciaIsInt = filter_var((int) $experiencia, FILTER_VALIDATE_INT);
    if ($experienciaIsInt && $experiencia <= $edad - 18 && $experiencia >= 0) {
        $experienciaValido = true;
    }

    if ($nombreValido && $edadValido && $especialidadValido && $experienciaValido) {
        $procesados = true;
    // Si hay errores, muestra un aviso y no proceses el registro. 
    } else {
        $procesados = false;
    }
}

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Movilización</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <h1>Movilización</h1>
    <section>
        <h2>Resultado del registro</h2>
        <?php // TODO: mostrar ficha o errores. 
            /* 
                Si es válido, muestra todos los datos y la asignación: 
                menos de 3 años, evacuación y apoyo logístico; 
                de 3 a 9, defensa de la estación; 
                desde 10, operaciones especiales.
            */
            if ($procesados) {
                echo "Nombre: $nombre";
                echo "Edad: $edad";
                echo "Especialidad: $especialidad";
                echo "Experiencia: $experiencia";
                if ($experiencia < 3) {
                    echo "evacuación y apoyo logístico";
                } else if ($experiencia <= 9 && $experiencia >= 3) {
                    echo "defensa de la estación";
                } else {
                    echo "operaciones especiales";
                }
            }

            // Errores
            if (!$nombreValido) {
                echo "El nombre no puede estar vacío";
            }
            if (!$edadValido) {
                if (!$edadIsInt) {
                    echo "Edad tiene que ser un integer";
                } 
                if ($edad < 18 || $edad > 70) {
                    echo "Edad tiene que estar entre 18 y 70 años";
                }
            }
            if (!$especialidadValido) {
                echo "La especialidad tiene que ser ingenieria, medicina, seguridad y ciencia";
            }
            if (!$experienciaValido) {
                if ($edadIsInt) {
                    echo "Experiencia tiene que ser un integer";
                } else { 
                    echo "La experiencia tiene que ser entre 0 y la edad menos 18 anños";
                }
            }
            
        ?>
    </section>
    <p><a href="index.html">Volver al centro de mando</a></p>
</body>

</html>