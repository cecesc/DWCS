<?php
session_start(); // Iniciamos sesión para leer mensajes flash y contar artículos en carrito

$catalogo = require_once __DIR__ . '/../src/catalogo.php';

// Recogida de parámetros GET
$cat_filtro  = $_GET['categoria'] ?? '';
$peso_raw    = $_GET['peso_max'] ?? '';

$categorias_validas = ['oxigeno', 'energia', 'sellado', 'todas'];
$errores_filtro = [];

// Validación de filtros GET sin romper la página
if ($cat_filtro !== '' && !in_array($cat_filtro, $categorias_validas, true)) {
    $errores_filtro[] = "La categoría seleccionada no es válida.";
}

$peso_max = null;
if ($peso_raw !== '') {
    if (!is_numeric($peso_raw) || (float)$peso_raw <= 0) {
        $errores_filtro[] = "El peso máximo debe ser un número mayor que 0.";
    } else {
        $peso_max = (float)$peso_raw;
    }
}

// Aplicamos filtrado solo si los filtros son válidos
$visibles = [];
if (empty($errores_filtro)) {
    foreach ($catalogo as $item) {
        if ($cat_filtro !== '' && $cat_filtro !== 'todas' && $item['categoria'] !== $cat_filtro) {
            continue;
        }
        if ($peso_max !== null && $item['peso_kg'] > $peso_max) {
            continue;
        }
        $visibles[] = $item;
    }
}

// Cálculo de estadísticas sobre artículos visibles
$total_refs = count($visibles);
$suma_stock = 0;
$suma_peso  = 0.0;

foreach ($visibles as $v) {
    $suma_stock += $v['stock'];
    $suma_peso  += $v['peso_kg'];
}

$peso_medio_texto = ($total_refs > 0)
    ? number_format($suma_peso / $total_refs, 2, ',', '.') . " kg"
    : "No disponible";

// Recuperamos y limpiamos mensaje flash de la sesión si existe
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['mensaje']);

$total_en_carrito = array_sum($_SESSION['carrito'] ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Estación Orbital Horizon - Suministros</title></head>
<body>
    <h1>Inventario de Emergencia · Estación Orbital Horizon</h1>
    <p><a href="carrito.php">Ver requisición actual (<?= $total_en_carrito ?> unidades)</a></p>

    <?php if ($mensaje !== ''): ?>
        <p><strong>Aviso:</strong> <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <!-- Formulario de filtrado por GET -->
    <form method="GET" action="index.php">
        <label>Categoría:
            <select name="categoria">
                <option value="todas" <?= $cat_filtro === 'todas' ? 'selected' : '' ?>>Todas</option>
                <option value="oxigeno" <?= $cat_filtro === 'oxigeno' ? 'selected' : '' ?>>Oxígeno</option>
                <option value="energia" <?= $cat_filtro === 'energia' ? 'selected' : '' ?>>Energía</option>
                <option value="sellado" <?= $cat_filtro === 'sellado' ? 'selected' : '' ?>>Sellado</option>
            </select>
        </label>
        <label>Peso máximo (kg):
            <input type="text" name="peso_max" value="<?= htmlspecialchars($peso_raw, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <?php if (!empty($errores_filtro)): ?>
        <ul>
            <?php foreach ($errores_filtro as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($total_refs === 0): ?>
        <p>No hay suministros que coincidan con los filtros aplicados.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" style="margin-top:10px;">
            <tr>
                <th>ID</th><th>Suministro</th><th>Categoría</th><th>Peso (kg)</th><th>Stock</th><th>Solicitar</th>
            </tr>
            <?php foreach ($visibles as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($item['peso_kg'], 2, ',', '.') ?></td>
                    <td><?= $item['stock'] ?></td>
                    <td>
                        <!-- Formulario POST independiente por artículo (solo envía ID y cantidad) -->
                        <form method="POST" action="accion.php">
                            <input type="hidden" name="accion" value="anadir">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <input type="number" name="cantidad" value="1" min="1" max="<?= $item['stock'] ?>" style="width:50px;">
                            <button type="submit">Añadir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h3>Estadísticas de vista</h3>
    <ul>
        <li><strong>Referencias visibles:</strong> <?= $total_refs ?></li>
        <li><strong>Unidades totales en stock:</strong> <?= $suma_stock ?></li>
        <li><strong>Peso medio:</strong> <?= $peso_medio_texto ?></li>
    </ul>
</body>
</html>
