<?php
    if(!isset($_SESSION["last_id_regen"])){
        $_SESSION['last_id_regen'] = time();
    }

    $lifetime=10*60;
    if(time() - $_SESSION['last_id_regen'] >= $lifetime){
        session_regenerate_id(true);
        $_SESSION['last_id_regen'] = time();
    }
?>