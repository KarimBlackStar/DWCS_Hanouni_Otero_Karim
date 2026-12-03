<?php
define("DB_DSN", "mysql:host=db;dbname=e_335");
define("DB_USER", "usuarioe_335");
define("DB_PASS", "abc1234");

function getConnection(): PDO
{
    try {
        $db = new PDO(DB_DSN, DB_USER, DB_PASS);
    } catch (PDOException $e) {
        die('Fallo en la conexion con la base de datos ' . $e->getMessage());
    }
    return $db;
}

function listaProductos(): array
{

    $lista = [];
    $sql = "SELECT * FROM `PRODUCTO`";
    $db = getConnection();
    $stm = $db->query($sql);/*Consulta la BD y devuelve el PDO_statement*/

    try {
        if ($stm !== false) {
            /*Devuelve un array con los datos de la consulta */
            $lista = $stm->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        die("Error al leer la lista de productos");
    } finally {
        $db = null;
    }

    return $lista;
}

function getProductosCarrito(int $id){
    $sql = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio
    FROM `PRODUCTO` as p
    left JOIN CARRITO_PRODUCTO as cp
    on p.id_producto = cp.id_producto
    WHERE cp.id_carrito = :idCarrito";

    $db=getConnection();

    try {
        $stm=$db->prepare($sql);
        $stm->bindValue(":idCarrito", $id, PDO::PARAM_INT);
        $stm->execute();
        $lista=$stm->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("No se pudo obtener el carrito" . $e->getMessage());
    } finally{
        $db=null;
    }
    return $lista;
}

function insertarCarrito(): int
{
    $sql = 'INSERT INTO `CARRITO` values ()';
    $db = getConnection();
    try {
        $db->beginTransaction();
        $db->exec($sql);
        $id = $db->lastInsertId();
        $db->commit();
    } catch (PDOException $e) {
        $db->rollback();
        die("Error!: " . $e->getMessage());
    } finally {
        $db = null;
    }
    return $id;
}
