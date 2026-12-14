<?php
session_start();

$catalogo = require_once __DIR__ . '/../src/catalogo.php';
require_once __DIR__ . '/../src/funciones.php';

$carrito = $_SESSION['carrito'] ?? [];
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['mensaje']);

// Cálculos de totales
$peso_bruto = calcularPesoTotal($catalogo, $carrito);
$peso_final = aplicarReduccionGravedad($peso_bruto);
$descuento  = $peso_bruto - $peso_final;

// Lectura del historial persistente
$ruta_json = __DIR__ . '/../datos/pedidos.json';
$historial = leerPedidosJson($ruta_json);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Requisición y Envíos · Horizon</title></head>
<body>
    <h1>Requisición de Suministros</h1>
    <p><a href="index.php">← Volver al inventario</a></p>

    <?php if ($mensaje !== ''): ?>
        <p><strong>Aviso:</strong> <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (empty($carrito)): ?>
        <p>La requisición actual está vacía.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Suministro</th><th>Cantidad</th><th>Peso unitario (kg)</th><th>Subtotal (kg)</th>
            </tr>
            <?php foreach ($carrito as $id => $cantidad): ?>
                <?php $prod = buscarSuministroPorId($catalogo, $id); ?>
                <?php if ($prod !== null): ?>
                    <tr>
                        <td><?= htmlspecialchars($prod['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $cantidad ?></td>
                        <td><?= number_format($prod['peso_kg'], 2, ',', '.') ?></td>
                        <td><?= number_format($prod['peso_kg'] * $cantidad, 2, ',', '.') ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </table>

        <ul>
            <li><strong>Peso bruto total:</strong> <?= number_format($peso_bruto, 2, ',', '.') ?> kg</li>
            <li><strong>Bonificación gravedad (> 50 kg):</strong> -<?= number_format($descuento, 2, ',', '.') ?> kg</li>
            <li><strong>Peso final a embarcar:</strong> <?= number_format($peso_final, 2, ',', '.') ?> kg</li>
        </ul>

        <!-- Formulario POST para vaciar -->
        <form method="POST" action="accion.php" style="display:inline-block; margin-right:15px;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit">Vaciar requisición</button>
        </form>

        <!-- Formulario POST para confirmar pedido -->
        <form method="POST" action="accion.php" style="display:inline-block;">
            <input type="hidden" name="accion" value="confirmar">
            <label>Oficial responsable:
                <input type="text" name="oficial_responsable" required>
            </label>
            <button type="submit">Confirmar envío</button>
        </form>
    <?php endif; ?>

    <hr>
    <h2>Historial de envíos confirmados (JSON)</h2>
    <?php if (empty($historial)): ?>
        <p>Aún no se ha registrado ningún envío.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Fecha</th><th>Oficial responsable</th><th>Artículos (ID: Cant.)</th><th>Peso final (kg)</th>
            </tr>
            <?php foreach ($historial as $pedido): ?>
                <tr>
                    <td><?= htmlspecialchars($pedido['fecha'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <!-- Escape crítico para evitar XSS si el nombre contiene < o & -->
                    <td><?= htmlspecialchars($pedido['oficial'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php
                        $detalles = [];
                        foreach (($pedido['items'] ?? []) as $itemId => $cant) {
                            $detalles[] = htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8') . ": " . (int)$cant;
                        }
                        echo implode(', ', $detalles);
                        ?>
                    </td>
                    <td><?= number_format((float)($pedido['peso_final'] ?? 0), 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
