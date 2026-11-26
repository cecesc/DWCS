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
    <h1>Tienda Fidget Toys</h1>
    <a href="carrito.php">Ver carrito</a>

    <h2>Filtrar productos</h2>

        <form method="GET" action="index.php">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" >

            <label for="categoria">Categoría:</label>
            <select name="categoria" id="categoria">
                <option value="">Todas</option>
                <option value="Teclados">Teclados</option>
                <option value="Spinners">Spinners</option>
                <option value="Cubos">Cubos</option>
                <option value="Antiestrés">Antiestrés</option>
                <option value="Articulados">Articulados</option>

            </select>

            <button type="submit">Filtrar</button>

        </form>


<h2>Catálogo de productos</h2>

<table border="1">

    <tr>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Detalles</th>
        <th>Añadir al carrito</th>
    </tr>

    <?php foreach ($productos as $id => $producto): ?>

        <tr>
            <td> <?= htmlspecialchars($producto["nombre"]) ?> </td>
            <td> <?= htmlspecialchars($producto["categoria"]) ?> </td>
            <td> <?= number_format($producto["precio"], 2) ?> € </td>
            <td> <?= $producto["stock"] ?> </td>
            <td><a href="index.php?id=<?= $id ?>"> Ver detalles </a></td>
            <td>
                <form action="accion.php" method="POST">
                    <input type="hidden" name="accion" value="anadir">
                    <input type="hidden" name="id" value="<?= $id ?>" >
                    <input type="number" name="cantidad" min="1" max="<?= $producto["stock"] ?>" value="1" required>
                    <button type="submit"> Añadir </button>
                </form>
            </td>
        </tr>

    <?php endforeach; ?>

</table>


<?php if ($idDetalle != ""): ?>

    <?php $detalle = buscarProducto($catalogo, $idDetalle); ?>

    <h2>Detalles del producto</h2>

    <?php if ($detalle != null): ?>
        <p><?= htmlspecialchars($detalle["nombre"]) ?></p>
        <p><?= htmlspecialchars($detalle["descripcion"]) ?></p>
        <p>Categoría: <?= htmlspecialchars($detalle["categoria"]) ?></p>
        <p>Precio: <?= number_format($detalle["precio"], 2) ?> €</p>

    <?php else: ?>
        <p>Producto no encontrado.</p>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>
