<?php
    /**
     * Configuracion General, es decir definir constantes
     * El valor de una constante no se puede cambiar una vez definida
     * No llevan signo de $
     * Se puede acceder a una constante desde cualquier archivo
     */
    //LOCAL
    define('BASE_URL', 'http://localhost/softventas_horeb/');
    define('HOST', 'localhost');
    define('USER', 'root'); // LOCAL: root
    define('PASS', ''); // LOCAL: ''
    define('DBNAME', 'softventas_horeb');
    
    // HOSTING
    /*
    define('BASE_URL', 'https://horebguatemala.com/afsoft/');
    define('HOST', 'localhost');
    define('USER', 'horexcjk_cfagustin'); // LOCAL: root
    define('PASS', 'Ch@rli.2023.'); // LOCAL: ''
    define('DBNAME', 'horexcjk_sofventas');
    */
    define('CHARSET', '');
    define('TITLE', 'POS VENTA');
    define('MONEDA', 'Q');
?>