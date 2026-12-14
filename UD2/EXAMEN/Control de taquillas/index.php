<?php
// Iniciamos la sesión para mantener los datos y filtros entre peticiones
session_start();

// Incluimos los archivos de datos y funciones
require_once 'datos.php';
require_once 'funciones.php';

// Si aún no existen taquillas en sesión, cargamos las iniciales
if (!isset($_SESSION['taquillas'])) {
    $_SESSION['taquillas'] = obtenerTaquillasIniciales();
}

// Si aún no existen filtros en sesión, los iniciamos vacíos
if (!isset($_SESSION['filtros_taquillas'])) {
    $_SESSION['filtros_taquillas'] = [
        'estado' => '',
        'planta' => null,
        'planta_texto' => ''
    ];
}

// Valores válidos para validar lo que llega del usuario
$estadosValidos = ['libre', 'ocupada', 'mantenimiento'];

$erroresFiltro = [];
$erroresAlta = [];
$mensajeExito = '';

// Recuperamos y limpiamos el mensaje de éxito tras redirigir (PRG)
if (isset($_SESSION['mensaje_exito'])) {
    $mensajeExito = $_SESSION['mensaje_exito'];
    unset($_SESSION['mensaje_exito']);
}

// Comprobamos si se ha enviado algún formulario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // --- FILTRAR TAQUILLAS POR POST ---
    if ($accion === 'filtrar') {
        $estadoFiltro = trim($_POST['estado_filtro'] ?? '');
        $plantaTexto = trim($_POST['planta_filtro'] ?? '');

        $estadoValido = '';
        $plantaValida = null;

        // Validamos el estado si se ha seleccionado alguno
        if ($estadoFiltro !== '') {
            if (!in_array($estadoFiltro, $estadosValidos, true)) {
                $erroresFiltro[] = 'El estado del filtro no es válido.';
            } else {
                $estadoValido = $estadoFiltro;
            }
        }

        // Validamos la planta si se ha escrito un valor
        if ($plantaTexto !== '') {
            // Comprobamos que sea numérico y un número entero sin decimales
            if (!is_numeric($plantaTexto) || (float)$plantaTexto != (int)$plantaTexto) {
                $erroresFiltro[] = 'La planta del filtro debe ser un número entero.';
            } else {
                $plantaEntera = (int)$plantaTexto;
                if ($plantaEntera < 1 || $plantaEntera > 5) {
                    $erroresFiltro[] = 'La planta del filtro debe estar entre 1 y 5.';
                } else {
                    $plantaValida = $plantaEntera;
                }
            }
        }

        // Si no hay errores, guardamos los filtros en sesión y redirigimos (PRG)
        if (count($erroresFiltro) === 0) {
            $_SESSION['filtros_taquillas'] = [
                'estado' => $estadoValido,
                'planta' => $plantaValida,
                'planta_texto' => $plantaTexto
            ];
            header('Location: index.php');
            exit;
        }
    }

    // --- LIMPIAR FILTROS POR POST ---
    if ($accion === 'limpiar_filtros') {
        $_SESSION['filtros_taquillas'] = [
            'estado' => '',
            'planta' => null,
            'planta_texto' => ''
        ];
        header('Location: index.php');
        exit;
    }

    // --- AÑADIR NUEVA TAQUILLA POR POST ---
    if ($accion === 'alta_taquilla') {
        $codigo = trim($_POST['codigo'] ?? '');
        $plantaTexto = trim($_POST['planta'] ?? '');
        $horasTexto = trim($_POST['horas_alquiler'] ?? '');
        $estado = trim($_POST['estado'] ?? '');

        $planta = null;
        $horas = null;

        // Validamos el código: obligatorio, entre 2 y 10 caracteres y sin repetir
        $longitudCodigo = strlen($codigo);
        if ($codigo === '' || $longitudCodigo < 2 || $longitudCodigo > 10) {
            $erroresAlta[] = 'El código es obligatorio y debe tener entre 2 y 10 caracteres.';
        } else {
            foreach ($_SESSION['taquillas'] as $taquillaExistente) {
                if ($taquillaExistente['codigo'] === $codigo) {
                    $erroresAlta[] = 'Ya existe una taquilla con ese código.';
                    break;
                }
            }
        }

        // Validamos la planta: número entero entre 1 y 5
        if ($plantaTexto === '' || !is_numeric($plantaTexto) || (float)$plantaTexto != (int)$plantaTexto) {
            $erroresAlta[] = 'La planta debe ser un número entero.';
        } else {
            $planta = (int)$plantaTexto;
            if ($planta < 1 || $planta > 5) {
                $erroresAlta[] = 'La planta debe estar entre 1 y 5.';
            }
        }

        // Validamos las horas de alquiler: número entero entre 1 y 72
        if ($horasTexto === '' || !is_numeric($horasTexto) || (float)$horasTexto != (int)$horasTexto) {
            $erroresAlta[] = 'Las horas de alquiler deben ser un número entero.';
        } else {
            $horas = (int)$horasTexto;
            if ($horas < 1 || $horas > 72) {
                $erroresAlta[] = 'Las horas de alquiler deben estar entre 1 y 72.';
            }
        }

        // Validamos el estado
        if (!in_array($estado, $estadosValidos, true)) {
            $erroresAlta[] = 'El estado seleccionado no es válido.';
        }

        // Si no hay errores, añadimos la taquilla a la sesión y redirigimos (PRG)
        if (count($erroresAlta) === 0 && $planta !== null && $horas !== null) {
            $_SESSION['taquillas'][] = [
                'codigo' => $codigo,
                'planta' => $planta,
                'horas_alquiler' => $horas,
                'estado' => $estado
            ];

            $_SESSION['mensaje_exito'] = 'Taquilla añadida correctamente.';
            header('Location: index.php');
            exit;
        }
    }
}

// Obtenemos los filtros activos y calculamos resultados
$estadoActual = $_SESSION['filtros_taquillas']['estado'];
$plantaActual = $_SESSION['filtros_taquillas']['planta'];
$plantaTextoActual = $_SESSION['filtros_taquillas']['planta_texto'];

$taquillasMostradas = filtrarTaquillas($_SESSION['taquillas'], $estadoActual, $plantaActual);
$totalTaquillas = count($taquillasMostradas);
$totalHoras = calcularHorasTotales($taquillasMostradas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Taquillas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .mantenimiento { background-color: #fff0c2; } /* Resalta taquillas en mantenimiento */
        .error { color: #900; background: #ffeaea; padding: 10px; margin: 10px 0; }
        .exito { color: #060; background: #e6f7e6; padding: 10px; margin: 10px 0; }
        .inline-form { display: inline-block; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Control de Taquillas de la Estación</h1>

    <!-- Mostramos confirmación si se añadió una taquilla -->
    <?php if ($mensajeExito !== ''): ?>
        <p class="exito"><?= escapar($mensajeExito) ?></p>
    <?php endif; ?>

    <h2>Filtrar taquillas (POST)</h2>

    <!-- Formulario de filtrado por POST -->
    <form method="post" action="index.php" class="inline-form">
        <input type="hidden" name="accion" value="filtrar">

        <label>
            Estado:
            <select name="estado_filtro">
                <option value="" <?= $estadoActual === '' ? 'selected' : '' ?>>Todos</option>
                <option value="libre" <?= $estadoActual === 'libre' ? 'selected' : '' ?>>Libre</option>
                <option value="ocupada" <?= $estadoActual === 'ocupada' ? 'selected' : '' ?>>Ocupada</option>
                <option value="mantenimiento" <?= $estadoActual === 'mantenimiento' ? 'selected' : '' ?>>Mantenimiento</option>
            </select>
        </label>

        <label>
            Planta (1-5):
            <input type="number" name="planta_filtro" value="<?= escapar($plantaTextoActual) ?>">
        </label>

        <button type="submit">Filtrar</button>
    </form>

    <!-- Botón por POST para quitar filtros -->
    <form method="post" action="index.php" class="inline-form">
        <input type="hidden" name="accion" value="limpiar_filtros">
        <button type="submit">Quitar filtros</button>
    </form>

    <!-- Errores al filtrar -->
    <?php if (count($erroresFiltro) > 0): ?>
        <div class="error">
            <ul>
                <?php foreach ($erroresFiltro as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Totales del listado actual -->
    <p>
        Taquillas mostradas: <strong><?= escapar($totalTaquillas) ?></strong> |
        Horas totales de alquiler: <strong><?= escapar($totalHoras) ?> h</strong>
    </p>

    <!-- Tabla con las taquillas -->
    <?php if ($totalTaquillas === 0): ?>
        <p>No hay taquillas que cumplan los filtros.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Planta</th>
                    <th>Horas alquiler</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($taquillasMostradas as $taquilla): ?>
                    <tr class="<?= $taquilla['estado'] === 'mantenimiento' ? 'mantenimiento' : '' ?>">
                        <td><?= escapar($taquilla['codigo']) ?></td>
                        <td><?= escapar($taquilla['planta']) ?></td>
                        <td><?= escapar($taquilla['horas_alquiler']) ?></td>
                        <td><?= escapar($taquilla['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Registrar nueva taquilla (POST)</h2>

    <!-- Errores al registrar -->
    <?php if (count($erroresAlta) > 0): ?>
        <div class="error">
            <ul>
                <?php foreach ($erroresAlta as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Formulario de alta por POST -->
    <form method="post" action="index.php">
        <input type="hidden" name="accion" value="alta_taquilla">

        <p>
            <label>
                Código:
                <input type="text" name="codigo" value="<?= escapar($_POST['codigo'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>
                Planta (1-5):
                <input type="number" name="planta" value="<?= escapar($_POST['planta'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>
                Horas de alquiler (1-72):
                <input type="number" name="horas_alquiler" value="<?= escapar($_POST['horas_alquiler'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>
                Estado:
                <select name="estado">
                    <option value="libre" <?= (($_POST['estado'] ?? '') === 'libre') ? 'selected' : '' ?>>Libre</option>
                    <option value="ocupada" <?= (($_POST['estado'] ?? '') === 'ocupada') ? 'selected' : '' ?>>Ocupada</option>
                    <option value="mantenimiento" <?= (($_POST['estado'] ?? '') === 'mantenimiento') ? 'selected' : '' ?>>Mantenimiento</option>
                </select>
            </label>
        </p>
        <button type="submit">Añadir taquilla</button>
    </form>
</body>
</html>