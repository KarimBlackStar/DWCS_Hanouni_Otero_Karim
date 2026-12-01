<?php
define("DB_DSN", "mysql:host=db;dbname=e_335");
define("DB_USER","usuarioe_335");
define("DB_PASS","abc1234");

function getConnection():PDO{
    try {
        $db=new PDO(DB_DSN, DB_USER,DB_PASS);
    } catch (PDOException $e) {
        die('Fallo en la conexion con la base de datos ' . $e->getMessage());
    }
    return $db;
}

function listaProductos() : array{

    $lista=[];
    $sql="SELECT * FROM `PRODUCTO`";
    $db = getConnection();
    $stm=$db->query($sql);/*Consulta la BD y devuelve el PDO_statement*/

    try {
        if($stm !== false){
            /*Devuelve un array con los datos de la consulta */
            $lista=$stm->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        die("Error al leer la lista de productos");
    }

    return $lista;
}

?>