<?php
session_start();

// Solo aceptamos peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$catalogo = require_once __DIR__ . '/../src/catalogo.php';
require_once __DIR__ . '/../src/funciones.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$accion = $_POST['accion'] ?? '';

// ACCIÓN 1: AÑADIR SUMINISTRO AL CARRITO
if ($accion === 'anadir') {
    $id = trim($_POST['id'] ?? '');
    $cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);

    $producto = buscarSuministroPorId($catalogo, $id);

    if ($producto === null) {
        $_SESSION['mensaje'] = "Error: El suministro indicado no existe.";
        header('Location: index.php');
        exit;
    }

    if ($cantidad === false) {
        $_SESSION['mensaje'] = "Error: La cantidad debe ser un entero mayor o igual a 1.";
        header('Location: index.php');
        exit;
    }

    // Comprobamos stock acumulado (lo que ya tiene en sesión + lo nuevo)
    $ya_en_carrito = $_SESSION['carrito'][$id] ?? 0;
    if (($ya_en_carrito + $cantidad) > $producto['stock']) {
        $_SESSION['mensaje'] = "Error: Stock insuficiente para {$producto['nombre']} (máximo {$producto['stock']}).";
        header('Location: index.php');
        exit;
    }

    $_SESSION['carrito'][$id] = $ya_en_carrito + $cantidad;
    $_SESSION['mensaje'] = "Añadido: {$cantidad} x {$producto['nombre']}.";
    header('Location: index.php');
    exit;
}

// ACCIÓN 2: VACIAR REQUISICIÓN
if ($accion === 'vaciar') {
    unset($_SESSION['carrito']);
    $_SESSION['mensaje'] = "Requisición vaciada correctamente.";
    header('Location: carrito.php');
    exit;
}

// ACCIÓN 3: CONFIRMAR ENVÍO Y GUARDAR EN JSON
if ($accion === 'confirmar') {
    $oficial = trim($_POST['oficial_responsable'] ?? '');

    if (empty($_SESSION['carrito'])) {
        $_SESSION['mensaje'] = "Error: No puedes confirmar una requisición vacía.";
        header('Location: carrito.php');
        exit;
    }

    if ($oficial === '') {
        $_SESSION['mensaje'] = "Error: Debes indicar el nombre del oficial responsable.";
        header('Location: carrito.php');
        exit;
    }

    // Calculamos pesos reales en el servidor
    $peso_bruto = calcularPesoTotal($catalogo, $_SESSION['carrito']);
    $peso_final = round(aplicarReduccionGravedad($peso_bruto), 2);

    $nuevo_pedido = [
        'fecha'      => date('Y-m-d H:i:s'),
        'oficial'    => $oficial,
        'items'      => $_SESSION['carrito'],
        'peso_final' => $peso_final
    ];

    $ruta_json = __DIR__ . '/../datos/pedidos.json';
    
    // Aseguramos que exista la carpeta datos/
    if (!is_dir(dirname($ruta_json))) {
        mkdir(dirname($ruta_json), 0755, true);
    }

    $pedidos = leerPedidosJson($ruta_json);
    $pedidos[] = $nuevo_pedido;

    $guardado = file_put_contents(
        $ruta_json,
        json_encode($pedidos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    if ($guardado === false) {
        $_SESSION['mensaje'] = "Error interno: No se pudo registrar el pedido en el archivo.";
        header('Location: carrito.php');
        exit;
    }

    // Limpiamos carrito tras confirmar con éxito
    unset($_SESSION['carrito']);
    $_SESSION['mensaje'] = "Envío confirmado y registrado en el historial.";
    header('Location: carrito.php');
    exit;
}

// Acción desconocida
header('Location: index.php');
exit;
