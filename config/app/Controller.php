<?php
class Controller{

    public function __construct(){
        // Crea instancia de la clase (Views)
        $this->instanciaViews = new Views();
        // llamada a la funcion 
        $this->cargarModel();  
    }

    public function cargarModel(){
        // get_class :  Devuelve el nombre de la clase de un objeto
        $model = get_class($this).'Model';
        // Crea la ruta de los modelos
        $ruta = 'models/'.$model.'.php';
        // Valida si existe la ruta
        if(file_exists($ruta)){
            // Requerir el archivo 
            require_once $ruta;
            // Crea una instancia de la clase (HomeModel)
            $this->model = new $model();
        }else{
            echo 'No existe el archivo';
        }
    }
}

?>