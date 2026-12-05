# Ejercicio 1

## Proteccion contra inyeccion sql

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
