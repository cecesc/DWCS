<?php
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Comprobamos si la petición llega mediante el envío de un formulario (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST["accion"] ?? "";
    //Los convetimos en int para prevenir errores
    $id = (int)($_POST["id"] ?? 0);
    $cantidad = (int)($_POST["cantidad"] ?? 0);
    

    // CASO 1: Vaciar todo el carrito
    if ($accion === "vaciar") {
        $_SESSION["carrito"] = [];
        $_SESSION["mensaje"] = "El carrito se ha vaciado correctamente.";
    }
    //CASO 2: Eliminar un solo producto del carrito
    elseif ($accion === "eliminar" && isset($_SESSION["carrito"][$id])) {
        unset($_SESSION["carrito"][$id]); // Borramos esa clave del array de sesión
        $_SESSION["mensaje"] = "Producto eliminado del carrito.";
    } 
    // CASO 3: Añadir desde el catálogo o actualizar cantidad desde el carrito
    elseif (($accion === "agregar" || $accion === "actualizar") && isset($catalogo[$id])) {
        $stockDisponible = $catalogo[$id]["stock"];
        // Si agregamos, sumamos a lo que ya había; si actualizamos, sustituimos el valor
        $cantidadPrevia = ($accion === "agregar") ? ($_SESSION["carrito"][$id] ?? 0) : 0;
        $cantidadFinal = $cantidadPrevia + $cantidad;

        // Validamos que la cantidad sea positiva y no supere el stock del catálogo
        if ($cantidad <= 0) {
            $_SESSION["error"] = "La cantidad debe ser mayor que cero.";
        } elseif ($cantidadFinal > $stockDisponible) {
            $_SESSION["error"] = "No hay suficiente stock. Máximo disponible: $stockDisponible unidades.";
        } else {
            $_SESSION["carrito"][$id] = $cantidadFinal;
            $_SESSION["mensaje"] = "Carrito actualizado correctamente.";
        }
    }
    // CASO 4: Confirmar compra y registrar pedido en data/pedidos.json
    elseif ($accion === "confirmar") {
        $nombre = $_POST["nombre"] ?? "";

        if ($nombre === "" || empty($_SESSION["carrito"])) {
            $_SESSION["error"] = "Faltan datos para confirmar el pedido.";
        } else {
            $productosPedido = [];
            $importeFinal = 0;

            foreach ($_SESSION["carrito"] as $idProd => $cant) {
                if (isset($catalogo[$idProd])) {
                    $subtotal = calcularSubtotal($catalogo[$idProd]["precio"], $cant);
                    $importeFinal += $subtotal;
                    $productosPedido[] = [
                        "nombre" => $catalogo[$idProd]["nombre"],
                        "precio" => $catalogo[$idProd]["precio"],
                        "cantidad" => $cant,
                        "subtotal" => $subtotal
                    ];
                }
            }

            $pedido = [
                "nombre" => $nombre,
                "fecha" => date("Y-m-d"),
                "productos" => $productosPedido,
                "importe" => $importeFinal
            ];

            $ruta = __DIR__ . "/../data/pedidos.json";
            $pedidos = [];

            if (file_exists($ruta)) {
                $contenido = file_get_contents($ruta);
                $pedidos = json_decode($contenido, true) ?? [];
            }

            $pedidos[] = $pedido;
            $json = json_encode($pedidos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            if ($json === false || file_put_contents($ruta, $json, LOCK_EX) === false) {
                $_SESSION["error"] = "Error al guardar el pedido en el archivo.";
            } else {
                $_SESSION["carrito"] = [];
                $_SESSION["mensaje"] = "Pedido registrado correctamente.";
            }
        }
    }

    // CASO 5: Cualquier otro dato manipulado o inválido
    else {
        $_SESSION["error"] = "Operación o producto no válido.";
    }
    
     // REDIRECCIÓN HTTP 303
    // Obliga al navegador a hacer una petición GET limpia a carrito.php
    // Así, si el usuario pulsa F5 (recargar), no se vuelve a enviar el POST ni se duplica la compra
    header("Location: carrito.php", true, 303);
    exit; // Detenemos la ejecución del script tras redirigir
}
    
$total=0;
?>

<h1>Carrito de la compra</h1>
<?php if (isset($_SESSION["mensaje"])): ?>
    <p style="color: green;"><b><?php echo $_SESSION["mensaje"]; unset($_SESSION["mensaje"]); ?></b></p>
<?php endif; ?>

<?php if (isset($_SESSION["error"])): ?>
    <p style="color: red;"><b><?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?></b></p>
<?php endif; ?>

<?php if (empty($_SESSION["carrito"])): ?>
    <p>El carrito está vacío.</p>
<?php else: ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
        </tr>

        <!-- Recorremos los productos guardados en la sesión ($id => $cantidad) -->
        <?php foreach ($_SESSION["carrito"] as $id => $cantidad): 
            // Si el ID no existiera en el catálogo por algún motivo, saltamos esta vuelta
            if (!isset($catalogo[$id])) continue;

            $producto = $catalogo[$id];
            $subtotal = calcularSubtotal($producto["precio"], $cantidad);
            $total += $subtotal; 
        ?>
            <tr>
                <td><?php echo $producto["id"]; ?></td>
                <td><?php echo $producto["nombre"]; ?></td>
                <td><?php echo $producto["precio"]; ?> €</td>
                <td>
                    <!-- Formulario individual para actualizar la cantidad de esta fila -->
                    <form action="carrito.php" method="POST" style="display:inline;">
                        <input type="hidden" name="accion" value="actualizar">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="number" name="cantidad" min="1" max="<?php echo $producto["stock"]; ?>" value="<?php echo $cantidad; ?>" required>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
                <td><?php echo $subtotal; ?> €</td>
                <td>
                    <!-- Formulario individual para eliminar solo esta fila -->
                    <form action="carrito.php" method="POST" style="display:inline;">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><b>Total a pagar: <?php echo $total; ?> €</b></p>

        <!-- Formulario para vaciar todo el carrito de golpe -->
    <form action="carrito.php" method="POST">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit">Vaciar carrito</button>
    </form>

    <br/>
    <!-- Formulario para confirmar compra -->
    <form action="carrito.php" method="POST">
        <input type="hidden" name="accion" value="confirmar">
        <label>Nombre: </label>
        <input type="text" name="nombre" required>
        <button type="submit">Confirmar compra</button>
    </form>
<?php endif; ?>

<p><a href="../public/index.php">Volver al catálogo</a></p>
<p><a href="Ejercicio14.php">Ver pedidos</a></p>