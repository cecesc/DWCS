<?php
session_start();
/** @var array $catalogo */ //Inicializa en modo ocultao😶‍🌫️

// Si es la primera vez que entra, inicializamos el carrito como un array vacío
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Cargamos el catálogo y las funciones desde la carpeta privada src
require_once "../src/funciones.php";

// Mostramos la vista del catálogo
require_once "../src/catalogo.php";

$nombre = $_GET["nombre"] ?? "";
$categoria = $_GET["categoria"] ?? "";
$idDetalle = $_GET["id"] ?? "";

$productos = buscarProductos(
    $catalogo,
    $nombre,
    $categoria
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Fidget Toys</title>
</head>
<body>

    <h1 style="color: #722f37;">Tienda Fidget Toys</h1>
    <p>
        <a href="carrito.php" style="color: #722f37; font-weight: bold;">Ver carrito</a> | 
        <a href="pedidos.php" style="color: #722f37; font-weight: bold;">Ver pedidos</a>
    </p>

    <h2 style="color: #722f37;">Filtrar productos</h2>
    
    <form method="GET" action="index.php">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>">

        <label for="categoria">Categoría:</label>
        <select name="categoria" id="categoria">
            <option value="">Todas</option>
            <option value="Teclados" <?= $categoria === "Teclados" ? "selected" : "" ?>>Teclados</option>
            <option value="Spinners" <?= $categoria === "Spinners" ? "selected" : "" ?>>Spinners</option>
            <option value="Cubos" <?= $categoria === "Cubos" ? "selected" : "" ?>>Cubos</option>
            <option value="Antiestrés" <?= $categoria === "Antiestrés" ? "selected" : "" ?>>Antiestrés</option>
            <option value="Articulados" <?= $categoria === "Articulados" ? "selected" : "" ?>>Articulados</option>
        </select>

        <button type="submit" style="background: #722f37; color: white; padding: 5px 12px;">Filtrar</button>
    </form>

    <h2 style="color: #722f37;">Catálogo de productos</h2>

    <table style="border-collapse: collapse; width: 100%;">
        <tr style="background: #753c4386; color: white;">
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Detalles</th>
            <th>Añadir al carrito</th>
        </tr>

        <?php foreach ($productos as $id => $producto): ?>
            <tr>
                <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                <td><?= htmlspecialchars($producto["categoria"]) ?></td>
                <td><?= number_format($producto["precio"], 2) ?> €</td>
                <td><?= $producto["stock"] ?></td>
                <td>
                    <a href="index.php?id=<?= $id ?>" style="color: #722f37;">Ver detalles</a>
                </td>
                <td>
                    <form action="accion.php" method="POST">
                        <input type="hidden" name="accion" value="anadir">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="number" name="cantidad" min="1" max="<?= $producto["stock"] ?>" value="1" required style="width: 50px;">
                        <button type="submit" style="background: #722f37; color: white;  padding: 5px 10px;">Añadir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($idDetalle != ""): ?>

        <?php $detalle = buscarProducto($catalogo, $idDetalle); ?>
        <h2 style="color: #722f37;">Detalles del producto</h2>

        <?php if ($detalle != null): ?>
            <div style="background: #f9ebed; border-left: 4px solid #722f37; padding: 12px;">
                <p><strong><?= htmlspecialchars($detalle["nombre"]) ?></strong></p>
                <p><?= htmlspecialchars($detalle["descripcion"]) ?></p>
                <p>Categoría: <?= htmlspecialchars($detalle["categoria"]) ?></p>
                <p>Precio: <strong><?= number_format($detalle["precio"], 2) ?> €</strong></p>
            </div>
        <?php else: ?>
            <p style="background: #f9ebed; color: #722f37; border-left: 4px solid #722f37; padding: 10px;">
                Producto no encontrado.
            </p>
        <?php endif; ?>
        
    <?php endif; ?>

</body>
</html>
