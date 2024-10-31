<?php
class AdminModel extends Query{

    public function __construct(){
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener datos de configuracion
    public function getDatosConfiguracion(){
        $sql  ="SELECT * FROM configuraciones";
        
        return $this->consultar($sql);
    }


    // Actualizar datos de configuracion
    public function actualizarConfiguracion($nit_empresa, $nombre_empresa, $telefono1, $telefono2, $correo, $direccion, $mensaje, $impuesto, $id_configuracion){
        $sql = "UPDATE configuraciones SET nit_empresa = ?, nombre_empresa = ?, telefono1 = ?, telefono2 = ?, correo = ?, direccion = ?, mensaje = ?, impuesto = ?
                WHERE id_configuracion = ?";

        $array = array($nit_empresa, $nombre_empresa, $telefono1, $telefono2, $correo, $direccion, $mensaje, $impuesto, $id_configuracion);
        return $this->actualizar($sql, $array);
    }

}
?>