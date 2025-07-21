<?php
class PrincipalModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }


    // datos para login
    public function getDatos($perfil){
        $sql  ="SELECT 
                id_usuario,
                nombres, 
                apellidos,
                correo, 
                perfil,
                clave,
                rol
                FROM usuarios
                WHERE perfil = '$perfil'";
        
        return $this->consultar($sql);
    }

    // registra Acceso LOGS
    public function registrarAcceso($evento, $ip, $detalle) {
        $sql = "INSERT INTO acceso (evento, ip, detalle) VALUES(?, ?, ?)";
        $array = array($evento, $ip, $detalle);
        return $this->insertar($sql, $array);
    }
}
?>