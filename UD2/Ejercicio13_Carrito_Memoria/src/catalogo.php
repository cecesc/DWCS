<?php 
require_once __DIR__ . "funciones.php";

?>
<h1>Catálogo de productos</h1>

<!-- Mostrar mensajes de éxito (se borran tras mostrarse una vez) -->
<?php if (isset($_SESSION["mensaje"])): ?>
    <p style="color: green;"><b><?php echo $_SESSION["mensaje"]; unset($_SESSION["mensaje"]); ?></b></p>
<?php endif; ?>

<!--Mostrar mensajes de error -->
<?php if (isset($_SESSION["error"])): ?>
    <p style="color: red;"><b><?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?></b></p>
<?php endif; ?>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Cantidad</th>
    </tr>

    <!--DA ERROR HASTA QUE INICIALIZAS LA PÁGINA -->
    <?php foreach ($catalogo as $producto): ?>

        <tr>
            <td><?php echo $producto["id"]; ?></td>
            <td><?php echo $producto["nombre"]; ?></td>
            <td><?php echo $producto["precio"]; ?> €</td>
            <td><?php echo $producto["stock"]; ?></td>

            <td>
                <!-- Enviamos el formulario a public/carrito.php -->
                <form action="carrito.php" method="POST">
                    <!-- Indicamos qué acción queremos realizar -->
                    <input type="hidden" name="accion"  value="agregar" required>
                    <!--  Enviamos el ID oculto del producto (type="hidden" está oculto) -->
                    <input type="hidden" name="id" id="id" value="<?php echo $producto["id"] ?>">
                    <input type="number" name="cantidad" min="1" max="<?php echo $producto["stock"]; ?>" value="1" required>

                    <button type="submit">Añadir</button>
                </form>
            </td>
        </tr>

    <?php endforeach ?>

</table>

<p>
    <a href="../src/carrito.php">Ver carrito</a>
</p>
