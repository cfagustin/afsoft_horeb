<?php
class Views{

    // Llama a la vista correspondiente
    public function getViews($ruta, $nombreArchivo, $data=""){
        if($ruta == 'principal'){
            $vista = 'views/'.$nombreArchivo.'.php';
        }else{
            $vista = 'views/'.$ruta.'/'.$nombreArchivo.'.php';
        }
        // Requerir de la vista correspondiente
        require $vista;
    }
}
?>