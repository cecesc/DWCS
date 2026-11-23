<?php
require_once "../src/funciones.php";
$rutaCatalogo=  __DIR__ . "/../data/catalogo.json";
$rutaPedidos = __DIR__ . "/../data/pedidos.json";
$pedidos = [];
$error = "";

// Convertir el array a JSON legible
$json =json_encode($catalogo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);


//echo  __DIR__ . "/datos/catalogo.json";

// Comprobar que no falla y guardar el JSON en el archivo catalogo.json
if ($json === false) {
    //error de codificacion

}else{
    // $bytes -> devuelve un número entero (int) con la cantidad de bytes que se han escrito realmente en el fichero $ruta. Si $json está vacío (""), devolverá 0.
    $bytes= file_put_contents($rutaCatalogo, $json, LOCK_EX); 
    //LOCK_EX reduce conflictos de escritura, pero no hace una BD
}

// Leer el contenido del archivo JSON
$contenido = file_get_contents($rutaCatalogo);

//convierte una cadena JSON almacenada en la variable $contenido en un array asociativo PHP
$productos = json_decode($contenido, true);



// Comprobamos si el archivo pedidos.json existe en la carpeta data/
if (!file_exists($rutaPedidos)) {
    $error = "No hay pedidos registrados o no se encuentra el archivo.";
} else {
    $contenidoPedidos = file_get_contents($rutaPedidos);
    //Comprobamos si hubo algún fallo de lectura
    if ($contenidoPedidos === false) {
        $error = "Error al leer el archivo de pedidos.";
    } else {
        $pedidos = json_decode($contenidoPedidos, true);
        if (!is_array($pedidos)) {
            $error = "Error en el formato de los datos del archivo.";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo y Pedidos (Ejercicios 13 y 14)</title>
</head>
<body>

    <!-- TABLA EJERCICIO 13 -->
    <h1>Catálogo de productos (desde JSON)</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>

        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?php echo $producto["id"]; ?></td>
                <td><?php echo $producto["nombre"]; ?></td>
                <td><?php echo $producto["precio"]; ?> €</td>
                <td><?php echo $producto["stock"]; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <!-- TABLA EJERCICIO 14 -->
    <h1>Pedidos registrados</h1>

    <?php if ($error !== ""): ?>
        <p style="color: red;"><b><?php echo $error; ?></b></p>
    <?php else: ?>
        <?php foreach ($pedidos as $pedido): ?>
            <table border="1">
                <tr>
                    <th colspan="4">
                        Cliente: <?php echo $pedido["nombre"]; ?> | 
                        Fecha: <?php echo $pedido["fecha"]; ?>
                    </th>
                </tr>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($pedido["productos"] as $prod): ?>
                    <tr>
                        <td><?php echo $prod["nombre"]; ?></td>
                        <td><?php echo $prod["precio"]; ?> €</td>
                        <td><?php echo $prod["cantidad"]; ?></td>
                        <td><?php echo $prod["subtotal"]; ?> €</td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><b>Importe final</b></td>
                    <td><b><?php echo $pedido["importe"]; ?> €</b></td>
                </tr>
            </table>
            <br>
        <?php endforeach; ?>
    <?php endif; ?>

    <p>
        <a href="index.php">Volver al catálogo</a> | 
        <a href="carrito.php">Ir al carrito</a>
    </p>

</body>
</html>