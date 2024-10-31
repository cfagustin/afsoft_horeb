<?php

// Cargar de forma automatica los archivos a utilizar (clases)
spl_autoload_register(function ($class){
    // validar si el archivo existe
    if(file_exists('config/app/'. $class.'.php')){
        // Requerimos del archivo solicitado
        require_once 'config/app/'. $class.'.php';
    }
})

?>