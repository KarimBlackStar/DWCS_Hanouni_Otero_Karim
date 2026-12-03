<?php

require_once("funciones.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (empty($_COOKIE["carrito_id"])) {
        // El usuario no tiene un carrito asignado

        $carritoId = insertarCarrito();

        setcookie(
            name: "carrito_id",
            expires_or_options: time() + 22 * 24 * 60 * 60,
            value: $carritoId,
            httponly: true,
            secure: true
        );
    } else {
        // Refrescar la cookie
        setcookie(
            name:"carrito_id",
            value: $_COOKIE['']
        );
    }
}

$lista = listaProductos();
$listaCarrito = getProductosCarrito($_COOKIE["carrito_id"]);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>

<body>
    <table>
        <?php foreach ($lista as $producto) : ?>

            <tr>
                <td><?= $producto["nombre"] ?></td>
                <td><?= $producto["descripcion"] ?></td>
                <td><?= $producto["precio"] ?></td>

                <td>
                    <form action="" method="POST">
                        <input type="hidden" name="decrement" value="<?= $producto["id_producto"] ?>" />
                        <button type="submit">-</button>
                    </form>
                </td>

                <td>
                    <form action="" method="POST">
                        <input type="hidden" name="increment" value="<?= $producto["id_producto"] ?>" />
                        <button type="submit">+</button>
                    </form>
                </td>
            </tr>

        <?php endforeach ?>

    </table>

    <table>
        <?php foreach ($lista as $producto) : ?>

            <tr>
                <td><?= $producto["nombre"] ?></td>
                <td><?= $producto["descripcion"] ?></td>
                <td><?= $producto["precio"] ?></td>
            </tr>

        <?php endforeach ?>
    </table>
</body>

</html>