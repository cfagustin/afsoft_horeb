<?php

/* 
ENCRIPTAR UNA CONTRASEÑA
echo password_hash('admin', PASSWORD_DEFAULT);
exit;
*/

// Requerir de los archivos Config / Helpers
require_once 'config/Config.php';
require_once 'config/Helpers.php';


// Obtener ruta
// Valida que la url enviada, no este vacia
$ruta = (!empty($_GET['url'])) ? $_GET['url'] : "principal/index";
// Convertir ruta en un array de string 
$arreglo = explode('/', $ruta); // por ej: $ruta =  Array ( [0] => home [1] => index )

// $arreglo[0] : Array ( [0] => home )
// ucfirst : Convertir a mayuscula la primer letra (Home) 
$controlador = ucfirst($arreglo[0]);

$metodo = 'index';
$parametro = '';

// Validar Metodos
// Valida si en la posicion 1 del arreglo no esta vacia
if (!empty($arreglo[1])) {
    // Valida si en la posicion 1 del arreglo es diferente a vacio
    if ($arreglo[1] != '') {
        // Asignamos la posicion 1 del arreglo, es decir: Array ( [0] => home [1] => index )
        $metodo = $arreglo[1];
    }
}

// Validar parametros
// Valida si en la posicion 2 del arreglo no esta vacia
if (!empty($arreglo[2])) {
    // Valida si en la posicion 2 del arreglo es diferente a vacio
    if ($arreglo[2] != '') {
        // Recorremos con un for la cantidad de parametro que son enviados a traves de la url
        for ($i = 2; $i < count($arreglo); $i++) {
            // Asignamos la posicion 2 del arreglo, es decir los parametros enviados a traves de la url 
            $parametro .= $arreglo[$i] . ',';
        }
        // trim :  Quitar la ultima coma 
        $parametro = trim($parametro, ',');
    }
}

// Requerir del archivo Autoload
require_once 'config/app/Autoload.php';

// Crear la ruta del controlador
$dirControllers = 'controllers/' . $controlador . '.php';

// Valida si existe el controlador (controllers/Home.php)
if (file_exists($dirControllers)) {
    // Requerir el archivo Home.php de la carpeta controllers
    require_once $dirControllers;
    // Crear instancia del controlador
    $controlador = new $controlador();
    // Valida si existe un metodo dentro de ese controlador (controllers/Home.php)
    if (method_exists($controlador, $metodo)) {
        // A traves de la instancia llamamos al metodo (index del archivo Home.php), pasandole parametro si existen
        // LLama a la funcion (index) que se encuentra en controllers/Home.php
        $controlador->$metodo($parametro);
    } else {
        header('Location: ' . BASE_URL . 'principal/error');
    }
} else {
    header('Location: ' . BASE_URL . 'principal/error');
}
