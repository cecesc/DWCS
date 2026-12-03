<?php
session_start();
/** @var array $catalogo */ //Inicializa en modo ocultao😶‍🌫️

require_once "../src/catalogo.php";
require_once "../src/funciones.php";

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

$mensaje = $_SESSION["mensaje"] ?? "";
unset($_SESSION["mensaje"]);

// Recuperamos valores previos del formulario si hubo un error al enviar
$formPrevio = $_SESSION["form_pedido"] ?? [];
unset($_SESSION["form_pedido"]);

$cliente_input = $formPrevio["cliente"] ?? "";
$entrega_input = $formPrevio["entrega"] ?? "normal";

// Si está vacío (primera carga) marca tarjeta por defecto; si se envió, recuerda la selección
$pago_input = $formPrevio["pago"] ?? "tarjeta";
$regalo_input = $formPrevio["regalo"] ?? false;

$carrito = $_SESSION["carrito"];
$resumen = calcularResumenPedido($catalogo, $carrito, $entrega_input, $regalo_input);
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - Tienda Fidget Toys</title>
</head>
<body>

    <h1 style="color: #722f37;">Tu Carrito</h1>

    <p>
        <a href="index.php" style="color: #722f37; font-weight: bold;">← Volver al catálogo</a> | 
        <a href="pedidos.php" style="color: #722f37; font-weight: bold;">Ver pedidos</a>
    </p>

    <?php if ($mensaje !== ""): ?>
        <p style="background: #f9ebed; color: #722f37; border-left: 4px solid #722f37; padding: 10px;">
            <strong>Aviso:</strong> <?= htmlspecialchars($mensaje) ?>
        </p>
    <?php endif; ?>


    <?php if (empty($carrito)): ?>
        <p>El carrito está vacío.</p>
    <?php else: ?>
        <table style="border-collapse: collapse; width: 100%; margin-bottom: 15px;">
            <tr style="background: #722f37; color: white;">
                <th>Producto</th>
                <th>Precio unitario</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acción</th>
            </tr>
            <?php foreach ($carrito as $id => $cantidad): ?>
                <?php if (isset($catalogo[$id])): ?>
                    <?php 
                        $producto = $catalogo[$id];
                        $subtotal = $producto["precio"] * $cantidad;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                        <td><?= number_format($producto["precio"], 2) ?> €</td>
                        <td><?= $cantidad ?></td>
                        <td><?= number_format($subtotal, 2) ?> €</td>
                        <td>
                            <form action="accion.php" method="POST">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button type="submit" style="background: #722f37; color: white; padding: 5px 10px; ">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </table>

        <p><strong>Subtotal productos:</strong> <?= number_format($resumen["subtotal"], 2) ?> €</p>
        
        <?php if ($resumen["descuento"] > 0): ?>
            <p style="color: #722f37;"><strong>Descuento aplicado (10 % por compra ≥ 100 €):</strong> -<?= number_format($resumen["descuento"], 2) ?> €</p>
        <?php endif; ?>

        <form action="accion.php" method="POST" style="margin-bottom: 20px;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" style="background: #722f37; color: white;  padding: 6px 12px;">Vaciar carrito</button>
        </form>

        <hr>

        <h2 style="color: #722f37;">Finalizar compra</h2>
        
        <form action="accion.php" method="POST">
            <input type="hidden" name="accion" value="confirmar">

            <label for="cliente">Tu nombre:</label><br/>
            <input type="text" id="cliente" name="cliente" value="<?= htmlspecialchars($cliente_input) ?>" required>
            <br/><br/>

            <!-- Entrega: Comprueba qué opción se seleccionó -->
            <label for="entrega">Entrega:</label><br/>
            <select id="entrega" name="entrega">
                <option value="normal" <?php if ($entrega_input === 'normal') echo 'selected'; ?>>Normal (3 €)</option>
                <option value="urgente" <?php if ($entrega_input === 'urgente') echo 'selected'; ?>>Urgente (7 €)</option>
            </select>
            <br/><br/>

            
            <!-- Pago: Si está vacío (primera carga) marca tarjeta por defecto; si se envió, recuerda la selección -->
            <label>Método de pago:</label><br/>
            
            <label>
                <input type="radio" name="pago" value="tarjeta" <?php if ($pago_input === 'tarjeta') echo 'checked'; ?>> Tarjeta
            </label>
           
            <label>
                <input type="radio" name="pago" value="transferencia" <?php if ($pago_input == 'transferencia') echo 'checked'; ?>> Transferencia
            </label>
            <br/><br/>


            <!-- Regalo: Si se marcó previamente, se añade el atributo checked -->
            <label>Extra:</label><br/>
           
            <label>
                <input type="checkbox" name="regalo" value="1" <?php if ($regalo_input) echo 'checked'; ?>> Envolver para regalo (+2 €)
            </label>
            <br/><br/>

            <button type="submit" style="background: #722f37; color: white; padding: 8px 16px;  font-weight: bold;">Confirmar pedido</button>
        </form>
    <?php endif; ?>

</body>
</html>
