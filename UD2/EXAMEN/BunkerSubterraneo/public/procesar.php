<?php
session_start(); // Obligatorio antes de acceder a $_SESSION

// Solo aceptamos peticiones POST; si entran por GET redirigimos a la vista
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: raciones.php');
    exit;
}

$catalogo = require_once __DIR__ . '/../src/datos.php';
require_once __DIR__ . '/../src/funciones.php';

if (!isset($_SESSION['cesta'])) {
    $_SESSION['cesta'] = [];
}

$accion = $_POST['accion'] ?? '';

// ACCIÓN 1: AÑADIR RACIÓN A LA CESTA EN SESIÓN
if ($accion === 'anadir') {
    $codigo   = trim($_POST['codigo'] ?? '');
    $cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);

    $racion = buscarRacion($catalogo, $codigo);

    if ($racion === null) {
        $_SESSION['alerta'] = "Error: La ración seleccionada no existe.";
        header('Location: raciones.php');
        exit;
    }

    if ($cantidad === false) {
        $_SESSION['alerta'] = "Error: La cantidad debe ser un número entero mayor o igual a 1.";
        header('Location: raciones.php');
        exit;
    }

    // Validamos que la suma con lo que ya estaba en sesión no supere el stock
    $en_cesta = $_SESSION['cesta'][$codigo] ?? 0;
    if (($en_cesta + $cantidad) > $racion['stock']) {
        $_SESSION['alerta'] = "Error: Stock insuficiente para {$racion['nombre']} (máximo {$racion['stock']}).";
        header('Location: raciones.php');
        exit;
    }

    $_SESSION['cesta'][$codigo] = $en_cesta + $cantidad;
    $_SESSION['alerta'] = "Añadido a la cesta: {$cantidad} x {$racion['nombre']}.";
    header('Location: raciones.php'); // Patrón POST-Redirect-GET
    exit;
}

// ACCIÓN 2: VACIAR CESTA
if ($accion === 'vaciar') {
    unset($_SESSION['cesta']);
    $_SESSION['alerta'] = "Cesta vaciada correctamente.";
    header('Location: raciones.php');
    exit;
}

// ACCIÓN 3: CONFIRMAR LOTE Y GUARDAR EN JSON
if ($accion === 'confirmar') {
    $responsable = trim($_POST['responsable'] ?? '');

    if (empty($_SESSION['cesta'])) {
        $_SESSION['alerta'] = "Error: No se puede confirmar una cesta vacía.";
        header('Location: raciones.php');
        exit;
    }

    if ($responsable === '') {
        $_SESSION['alerta'] = "Error: Debes indicar el nombre del responsable del lote.";
        header('Location: raciones.php');
        exit;
    }

    // Calculamos calorías reales en el servidor
    $calorias_brutas  = calcularCaloriasTotales($catalogo, $_SESSION['cesta']);
    $calorias_finales = round(aplicarBonoSupervivencia($calorias_brutas), 2);

    $nuevo_lote = [
        'fecha'            => date('Y-m-d H:i:s'),
        'responsable'      => $responsable,
        'cesta'            => $_SESSION['cesta'],
        'calorias_finales' => $calorias_finales
    ];

    $ruta_json = __DIR__ . '/../datos/lotes.json';

    // Creamos el directorio datos/ si aún no existe
    if (!is_dir(dirname($ruta_json))) {
        mkdir(dirname($ruta_json), 0755, true);
    }

    $lotes = leerLotesJson($ruta_json);
    $lotes[] = $nuevo_lote;

    $guardado = file_put_contents(
        $ruta_json,
        json_encode($lotes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    if ($guardado === false) {
        $_SESSION['alerta'] = "Error del sistema: No se pudo escribir en el archivo de lotes.";
        header('Location: raciones.php');
        exit;
    }

    // Vaciamos la cesta tras guardar con éxito y redirigimos
    unset($_SESSION['cesta']);
    $_SESSION['alerta'] = "Lote confirmado y guardado en el historial correctamente.";
    header('Location: raciones.php');
    exit;
}

header('Location: raciones.php');
exit;
