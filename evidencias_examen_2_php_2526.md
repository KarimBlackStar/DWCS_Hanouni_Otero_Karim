## Ejercicio 1

### Proteccion contra inyeccion sql

- Lo primero es comprobar en la pagina web del ejercicio de meter una inyeccion como OR '1'='1' -- (deberia mostra todo)
para posteriormente comprobarlo otra vez y comprobar que la pagina web esta protegida

```php
    $sql = "SELECT m.cod_municipio, m.nombre AS muni, m.cod_provincia, p.nombre AS prov 
    FROM municipio m 
    INNER JOIN provincia p ON p.cod_provincia=m.cod_provincia 
    WHERE p.cod_provincia=$cod_provincia";

    if (isset($nombre) && '' != $nombre) {
        $sql .= " AND m.nombre LIKE $nombre";
    }
```
Aqui deberemos convertir las variables $cod_provincia y $nombre a :cod_provincia :nombre

- Sustituimos el ->query por ->prepare
y añadimos un if de control con bindValue

```php
try {
        $statement = $pdo->query($sql);
        //etc...
```

```php
    try {
        //Meto el producto en el paquete
        $statement = $pdo->prepare($sql);
        //Poner la etiqueta de la direccion 
        $statement->bindValue(":cod_provincia", $cod_provincia, PDO::PARAM_INT);
        if (isset($nombre) && '' != $nombre) {
            $statement->bindValue(':nombre', "$nombre%", PDO::PARAM_STR);
        }
        //Mandar el paquete a su destino
        $statement->execute();
``` 

- Comprobamos otra vez la inyeccion sql anterior(No deberia mostrar nada)

- Y finalmente ponemos en el campo un nombre normal y deberia mostrarnos lo que pedimos

---

## Ejercicio 2

- Primero escribimos el `session_start()`

- En el `index.php`
  ```php
    //Ya estoy logeado
    if(isset($_SESSION['nic'])){

        if(time() - $_SESSION["inicio_sesion"] >= 5){
          //Version manual, mejor usar sesion_regenerate_id
            session_unset();
            session_destroy();
            //Borrar la cookie de sesion para generar una nueva ID de sesion
            setcookie(name:session_name(),
                    value: "", 
                    expires_or_options:time() - 3600,
                    path:"/"
                    );
        } else{
          header('Location: restringido.php');
        exit;  
        }
    }

  //El resto

  if (isset($_POST['nic']) && isset($_POST['pass'])) {
        include("funciones.php");
        if (comprobar_usuario($_POST['nic'], $_POST['pass'])) {
            //Esto tienes que modificarlo
            //echo "Login correcto!";
            //Guardamos en la sesion el nic en el que nos loggeamos
            $_SESSION['nic'] = $_POST['nic'];
            $_SESSION['inicio_sesion'] = time();
            header('Location: restringido.php');
            exit;//es un break
        } else {
            echo '<h2 style="color:white;background-color:red;">Usuario y contraseña incorrectos.</h2>';
        }
    }
  ```
- Y en `restringido.php`
```php

session_start();
//No estoy loggeado
if (!isset($_SESSION['nic'])) {
    header('Location: index.php');
    exit;
}
//Al caducarse la cookie me manda para el logging otra vez
if (time() - $_SESSION["inicio_sesion"] >= 5) {
    session_unset();
    session_destroy();
    setcookie(
        name: session_name(),
        value: "",
        expires_or_options: time() - 3600,
        path: "/"
    );
    header('Location: index.php');
    exit;
}

```

---

## Ejercicio 3

```php

<?php
include_once("tarea.php");

define("TAREAS_COOKIE_KEY", "tareas");
$sep_tareas = "|";
$sep_campos = ";";

if (!empty($_COOKIE[TAREAS_COOKIE_KEY])) { // "timestamp;desc|timestamp;desc|timestamp;desc"

    // [ "timestamp;desc", "timestamp;desc", "timestamp;desc" ]
    $tareas_texto = explode($sep_tareas, $_COOKIE[TAREAS_COOKIE_KEY]);

    foreach ($tareas_texto as $item) {
        // [
        //   ["timestamp", "desc"],
        //   ["timestamp", "desc"],
        //   ["timestamp", "desc"],
        // ]
        $partes = explode($sep_campos, $item, 2);

        if (count($partes) === 2) {
            // [
            //   {"timestamp", "desc"},
            //   {"timestamp", "desc"},
            //   {"timestamp", "desc"},
            // ]
            $tareas[] = new Tarea(DateTimeImmutable::createFromTimestamp($partes[0]), $partes[1]);
        }
    }
}

//Recuperar datos del formulario
if (isset($_POST['fecha']) && isset($_POST['desc'])) {
    //Creamos la nueva tarea
    $tarea_nueva = new Tarea(new DateTimeImmutable($_POST['fecha']), $_POST['desc']);

    // [
    //   {"timestamp", "desc"},
    //   {"timestamp", "desc"},
    //   {"timestamp", "desc"},
    // ]
    $tareas[] = $tarea_nueva;

    // [ "timestamp;desc", "timestamp;desc", "timestamp;desc" ]
    $tareas_texto = [];
    foreach ($tareas as $t) {
        $tareas_texto[] = $t->getFecha()->getTimestamp() . $sep_campos . $t->getTexto();
    }

    // "timestamp;desc|timestamp;desc|timestamp;desc"
    $valor_cookie = implode($sep_tareas, $tareas_texto);

    setcookie(
        name: TAREAS_COOKIE_KEY,
        value: $valor_cookie,
        expires_or_options: time() + (2 * 24 * 60 * 60)
    );
}

?>

```
