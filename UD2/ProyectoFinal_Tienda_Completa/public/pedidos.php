<?php
session_start();

$pedidoConfirmado = $_SESSION["pedidoConfirmado"] ?? null;
unset($_SESSION["pedidoConfirmado"]);

$archivo = "../data/pedidos.json";
$pedidos = [];

if (file_exists($archivo)) {
    $contenido = file_get_contents($archivo);
    if ($contenido !== false) {
        $decodificado = json_decode($contenido, true);
        if (is_array($decodificado)) {
            $pedidos = $decodificado;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Pedidos - Tienda Fidget Toys</title>
</head>
<body>

    <h1 style="color: #722f37;">Historial de Pedidos</h1>
    <p>
        <a href="index.php" style="color: #722f37; font-weight: bold;">← Catálogo</a> | 
        <a href="carrito.php" style="color: #722f37; font-weight: bold;">Ver carrito</a>
    </p>

    <?php if ($pedidoConfirmado !== null): ?>

        <div style="background: #f9ebed; color: #722f37; border-left: 4px solid #722f37; padding: 12px; margin-bottom: 20px;">
            <strong>¡Pedido confirmado correctamente!</strong><br>
            Gracias por tu compra, <?= htmlspecialchars($pedidoConfirmado["cliente"]) ?>. 
            Total: <strong><?= number_format($pedidoConfirmado["total"], 2) ?> €</strong>
        </div>

    <?php endif; ?>


    <?php if (empty($pedidos)): ?>
        <p>Todavía no hay pedidos registrados.</p>
    <?php else: ?>

        <?php foreach (array_reverse($pedidos) as $pedido): ?>
            <div style="margin-bottom: 25px;">
                
                <h3 style="color: #722f37; margin-bottom: 5px;">Pedido del <?= htmlspecialchars($pedido["fecha"]) ?></h3>
                <p style="margin-top: 0;">
                    <strong>Cliente:</strong> <?= htmlspecialchars($pedido["cliente"]) ?> | 
                    <strong>Entrega:</strong> <?= htmlspecialchars($pedido["entrega"]) ?> | 
                    <strong>Pago:</strong> <?= htmlspecialchars($pedido["pago"]) ?> | 
                    <strong>Regalo:</strong> <?= !empty($pedido["regalo"]) ? "Sí" : "No" ?>
                </p>

                <table style="border-collapse: collapse; width: 100%;">
                    <tr style="background: #722f37; color: white;">
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                    <?php foreach ($pedido["productos"] as $prod): ?>
                        <tr>
                            <td><?= htmlspecialchars($prod["nombre"]) ?></td>
                            <td><?= number_format($prod["precio"], 2) ?> €</td>
                            <td><?= $prod["cantidad"] ?></td>
                            <td><?= number_format($prod["subtotal"], 2) ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </table>

                <p>
                    Subtotal: <?= number_format($pedido["subtotal"], 2) ?> € | 
                    Descuento: -<?= number_format($pedido["descuento"], 2) ?> € | 
                    Envío: <?= number_format($pedido["envio"], 2) ?> € | 
                    Regalo: <?= number_format($pedido["coste_regalo"] ?? 0, 2) ?> € | 
                    <strong style="color: #722f37;">Total: <?= number_format($pedido["total"], 2) ?> €</strong>
                </p>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>
