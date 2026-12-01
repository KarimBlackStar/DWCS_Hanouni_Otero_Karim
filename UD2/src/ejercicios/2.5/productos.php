<?php
    require_once("funciones.php");
    $lista=listaProductos();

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
        <?php
            foreach ($lista as $value) {
                echo"<tr>";
                echo "<td>". $value["nombre"] .  "</td>";
                echo "<td>". $value["descripcion"] .  "</td>";
                echo "<td>". $value["precio"] .  "</td>";
                echo"</tr>";
            }
        ?>
    </table>
</body>
</html>