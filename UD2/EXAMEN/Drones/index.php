<?php
// Iniciamos sesión para guardar los drones añadidos y los filtros entre peticiones
session_start();

// Cargamos los datos iniciales y las funciones
require_once 'datos.php';
require_once 'funciones.php';

// Si todavía no están en sesión, cargamos los drones iniciales
if (!isset($_SESSION['drones'])) {
    $_SESSION['drones'] = obtenerDronesIniciales();
}

// Si todavía no hay filtros guardados en sesión, creamos unos vacíos por defecto
if (!isset($_SESSION['filtros'])) {
    $_SESSION['filtros'] = [
        'estado' => '',
        'autonomia_min' => null,
        'autonomia_texto' => ''
    ];
}

// Listas de valores permitidos para validar las entradas
$estadosValidos = ['operativa', 'bateria_baja', 'averiada'];
$zonasValidas = ['norte', 'sur', 'este', 'oeste'];

$erroresFiltro = [];
$erroresAlta = [];
$mensajeExito = '';

// Si existe un mensaje de éxito tras redirigir (PRG), lo recuperamos y lo borramos
if (isset($_SESSION['mensaje_exito'])) {
    $mensajeExito = $_SESSION['mensaje_exito'];
    unset($_SESSION['mensaje_exito']);
}

// Comprobamos si el formulario se envió usando el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Leemos el campo oculto "accion" para saber qué formulario se envió
    $accion = $_POST['accion'] ?? '';

    // --- ACCIÓN 1: FILTRAR POR POST ---
    if ($accion === 'filtrar') {
        $estadoFiltro = trim($_POST['estado_filtro'] ?? '');
        $autonomiaFiltroTexto = trim($_POST['autonomia_filtro'] ?? '');

        $estadoValido = '';
        $autonomiaValida = null;

        // Validamos el estado si se ha elegido alguno
        if ($estadoFiltro !== '') {
            if (!in_array($estadoFiltro, $estadosValidos, true)) {
                $erroresFiltro[] = 'El estado del filtro no es válido.';
            } else {
                $estadoValido = $estadoFiltro;
            }
        }

        // Validamos la autonomía mínima si se ha escrito algo
        if ($autonomiaFiltroTexto !== '') {
            // Comprobamos que sea numérico y que no tenga decimales
            if (!is_numeric($autonomiaFiltroTexto) || (float)$autonomiaFiltroTexto != (int)$autonomiaFiltroTexto) {
                $erroresFiltro[] = 'La autonomía mínima debe ser un número entero.';
            } else {
                $valorEntero = (int)$autonomiaFiltroTexto;
                if ($valorEntero < 0) {
                    $erroresFiltro[] = 'La autonomía mínima no puede ser negativa.';
                } else {
                    $autonomiaValida = $valorEntero;
                }
            }
        }

        // Si no hay errores, guardamos los filtros en sesión y redirigimos (PRG)
        if (count($erroresFiltro) === 0) {
            $_SESSION['filtros'] = [
                'estado' => $estadoValido,
                'autonomia_min' => $autonomiaValida,
                'autonomia_texto' => $autonomiaFiltroTexto
            ];
            header('Location: index.php');
            exit;
        }
    }

    // --- ACCIÓN 2: LIMPIAR FILTROS POR POST ---
    if ($accion === 'limpiar_filtros') {
        $_SESSION['filtros'] = [
            'estado' => '',
            'autonomia_min' => null,
            'autonomia_texto' => ''
        ];
        header('Location: index.php');
        exit;
    }

    // --- ACCIÓN 3: AÑADIR NUEVO DRON POR POST ---
    if ($accion === 'alta_dron') {
        $idTexto = trim($_POST['id'] ?? '');
        $modelo = trim($_POST['modelo'] ?? '');
        $zona = trim($_POST['zona'] ?? '');
        $autonomiaTexto = trim($_POST['autonomia_min'] ?? '');
        $estado = trim($_POST['estado'] ?? '');

        $id = null;
        $autonomia = null;

        // Validamos ID: debe ser número entero >= 1 y no repetido
        if ($idTexto === '' || !is_numeric($idTexto) || (float)$idTexto != (int)$idTexto) {
            $erroresAlta[] = 'El ID debe ser un número entero.';
        } else {
            $id = (int)$idTexto;
            if ($id < 1) {
                $erroresAlta[] = 'El ID debe ser mayor o igual que 1.';
            } else {
                // Comprobamos que no exista ya otro dron con ese ID
                foreach ($_SESSION['drones'] as $dronExistente) {
                    if ($dronExistente['id'] === $id) {
                        $erroresAlta[] = 'Ya existe un dron con ese ID.';
                        break;
                    }
                }
            }
        }

        // Validamos modelo usando strlen: no vacío y entre 2 y 60 caracteres
        $longitudModelo = strlen($modelo);
        if ($modelo === '' || $longitudModelo < 2 || $longitudModelo > 60) {
            $erroresAlta[] = 'El modelo es obligatorio y debe tener entre 2 y 60 caracteres.';
        }

        // Validamos zona: debe estar dentro de las zonas permitidas
        if (!in_array($zona, $zonasValidas, true)) {
            $erroresAlta[] = 'La zona seleccionada no es válida.';
        }

        // Validamos autonomía: número entero entre 1 y 240
        if ($autonomiaTexto === '' || !is_numeric($autonomiaTexto) || (float)$autonomiaTexto != (int)$autonomiaTexto) {
            $erroresAlta[] = 'La autonomía debe ser un número entero.';
        } else {
            $autonomia = (int)$autonomiaTexto;
            if ($autonomia < 1 || $autonomia > 240) {
                $erroresAlta[] = 'La autonomía debe estar entre 1 y 240.';
            }
        }

        // Validamos estado: debe estar dentro de los estados permitidos
        if (!in_array($estado, $estadosValidos, true)) {
            $erroresAlta[] = 'El estado seleccionado no es válido.';
        }

        // Si no hubo ningún error, añadimos el dron y redirigimos (patrón PRG)
        if (count($erroresAlta) === 0 && $id !== null && $autonomia !== null) {
            $_SESSION['drones'][] = [
                'id' => $id,
                'modelo' => $modelo,
                'zona' => $zona,
                'autonomia_min' => $autonomia,
                'estado' => $estado
            ];

            $_SESSION['mensaje_exito'] = 'Dron añadido correctamente.';
            header('Location: index.php');
            exit;
        }
    }
}

// Aplicamos los filtros guardados en sesión sobre el array de drones
$estadoActual = $_SESSION['filtros']['estado'];
$autonomiaActual = $_SESSION['filtros']['autonomia_min'];
$autonomiaTextoActual = $_SESSION['filtros']['autonomia_texto'];

$dronesFiltrados = filtrarDrones($_SESSION['drones'], $estadoActual, $autonomiaActual);
$totalDrones = count($dronesFiltrados);
$totalCriticos = contarAutonomiaCritica($dronesFiltrados);
$mediaAutonomia = calcularAutonomiaMedia($dronesFiltrados);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Flota de Drones (POST)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .critico { background-color: #ffd6d6; } /* Resalta drones con autonomía < 15 min */
        .error { color: #900; background: #ffeaea; padding: 10px; margin: 10px 0; }
        .exito { color: #060; background: #e6f7e6; padding: 10px; margin: 10px 0; }
        .inline-form { display: inline-block; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Flota de Drones de Rescate</h1>

    <!-- Mostramos el mensaje de éxito si se acaba de añadir un dron -->
    <?php if ($mensajeExito !== ''): ?>
        <p class="exito"><?= escapar($mensajeExito) ?></p>
    <?php endif; ?>

    <h2>Filtrar drones (POST)</h2>

    <!-- Formulario para filtrar usando POST -->
    <form method="post" action="index.php" class="inline-form">
        <input type="hidden" name="accion" value="filtrar">

        <label>
            Estado:
            <select name="estado_filtro">
                <option value="" <?= $estadoActual === '' ? 'selected' : '' ?>>Todos</option>
                <option value="operativa" <?= $estadoActual === 'operativa' ? 'selected' : '' ?>>Operativa</option>
                <option value="bateria_baja" <?= $estadoActual === 'bateria_baja' ? 'selected' : '' ?>>Batería baja</option>
                <option value="averiada" <?= $estadoActual === 'averiada' ? 'selected' : '' ?>>Averiada</option>
            </select>
        </label>

        <label>
            Autonomía mínima:
            <input type="number" name="autonomia_filtro" value="<?= escapar($autonomiaTextoActual) ?>">
        </label>

        <button type="submit">Filtrar</button>
    </form>

    <!-- Formulario para quitar filtros usando POST -->
    <form method="post" action="index.php" class="inline-form">
        <input type="hidden" name="accion" value="limpiar_filtros">
        <button type="submit">Quitar filtros</button>
    </form>

    <!-- Errores de validación de los filtros -->
    <?php if (count($erroresFiltro) > 0): ?>
        <div class="error">
            <ul>
                <?php foreach ($erroresFiltro as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Resumen con contadores y media -->
    <p>
        Total de drones: <strong><?= escapar($totalDrones) ?></strong> |
        Autonomía crítica (&lt; 15 min): <strong><?= escapar($totalCriticos) ?></strong> |
        Autonomía media:
        <strong>
            <?php if ($mediaAutonomia === null): ?>
                No disponible
            <?php else: ?>
                <?= escapar(number_format($mediaAutonomia, 2, ',', '.')) ?> min
            <?php endif; ?>
        </strong>
    </p>

    <!-- Tabla con los drones mostrados -->
    <?php if ($totalDrones === 0): ?>
        <p>No se encontraron drones con esos filtros.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Modelo</th>
                    <th>Zona</th>
                    <th>Autonomía (min)</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dronesFiltrados as $dron): ?>
                    <!-- Pintamos de rojo claro los drones con menos de 15 minutos -->
                    <tr class="<?= $dron['autonomia_min'] < 15 ? 'critico' : '' ?>">
                        <td><?= escapar($dron['id']) ?></td>
                        <td><?= escapar($dron['modelo']) ?></td>
                        <td><?= escapar($dron['zona']) ?></td>
                        <td><?= escapar($dron['autonomia_min']) ?></td>
                        <td><?= escapar($dron['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Añadir nuevo dron (POST)</h2>

    <!-- Errores de validación del formulario de alta -->
    <?php if (count($erroresAlta) > 0): ?>
        <div class="error">
            <ul>
                <?php foreach ($erroresAlta as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Formulario de alta usando POST -->
    <form method="post" action="index.php">
        <input type="hidden" name="accion" value="alta_dron">

        <p>
            <label>
                ID:
                <input type="number" name="id" value="<?= escapar($_POST['id'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>
                Modelo:
                <input type="text" name="modelo" value="<?= escapar($_POST['modelo'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>
                Zona:
                <select name="zona">
                    <option value="norte" <?= (($_POST['zona'] ?? '') === 'norte') ? 'selected' : '' ?>>Norte</option>
                    <option value="sur" <?= (($_POST['zona'] ?? '') === 'sur') ? 'selected' : '' ?>>Sur</option>
                    <option value="este" <?= (($_POST['zona'] ?? '') === 'este') ? 'selected' : '' ?>>Este</option>
                    <option value="oeste" <?= (($_POST['zona'] ?? '') === 'oeste') ? 'selected' : '' ?>>Oeste</option>
                </select>
            </label>
        </p>
        <p>
            <label>
                Autonomía (min):
                <input type="number" name="autonomia_min" value="<?= escapar($_POST['autonomia_min'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>
                Estado:
                <select name="estado">
                    <option value="operativa" <?= (($_POST['estado'] ?? '') === 'operativa') ? 'selected' : '' ?>>Operativa</option>
                    <option value="bateria_baja" <?= (($_POST['estado'] ?? '') === 'bateria_baja') ? 'selected' : '' ?>>Batería baja</option>
                    <option value="averiada" <?= (($_POST['estado'] ?? '') === 'averiada') ? 'selected' : '' ?>>Averiada</option>
                </select>
            </label>
        </p>
        <button type="submit">Guardar dron</button>
    </form>
</body>
</html>