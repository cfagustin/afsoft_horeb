<?php
class HomeModel extends Query{

    public function __construct(){
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    public function getDatos($perfil){
        $sql  ="SELECT 
                id_usuario,
                nombres, 
                apellidos,
                correo, 
                perfil,
                clave
                FROM usuarios
                WHERE perfil = '$perfil'";
        
        return $this->consultar($sql);
    }
}
?>