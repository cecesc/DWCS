<?php 
    // //Arranca el sistema de sesiones.Sin esto, la web no puede recordar quién eres en la siguiente página.
    session_start();

    //Si no existe (es la primera vez que entras), crea la variable y la pone a 0. Si ya existía, no hace nada.
    $_SESSION["entradas"] ??= 0;

    //Suma 1 al contador de la sesión.
    $_SESSION["entradas"]++;

    echo $_SESSION["entradas"];

    //Busca en las cookies del navegador. Si no existe la cookie llamada "entradas", la inicia en 0.
    $_COOKIE["entradas"] ??= 0;
    $_COOKIE["entradas"]++;
    echo "<br>" . $_COOKIE["entradas"];

    //Salta de línea y te muestra "las tripas" de todas las cookies que tiene guardadas tu navegador en ese momento (su nombre, su tipo y su valor)
    echo "<br>" . var_dump($_COOKIE);

    //Vacía el casillero de la sesión. Borra todos los datos que habías guardado (en este caso, olvida el contador de $_SESSION).
    session_unset();

    //Destruye por completo el casillero. Cierra la sesión del usuario en el servidor. Debido a estas dos últimas líneas, cada vez que recargues la página, el contador de la sesión volverá a empezar desde 1.
    session_destroy();


?>