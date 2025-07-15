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



    //
    public function getTotales($table){
        $sql = "SELECT COUNT(*) AS total
                FROM $table WHERE estado = 1";
        return $this->consultar($sql);
    }


    // Obtener el calculo de ventas/compras por mes
    public function calcularVentasCompras($table, $desde, $hasta, $idUsuario){
        $sql = "SELECT SUM(IF(MONTH(fecha) = 1, total, 0)) as ene,
                       SUM(IF(MONTH(fecha) = 2, total, 0)) as feb,
                       SUM(IF(MONTH(fecha) = 3, total, 0)) as mar,
                       SUM(IF(MONTH(fecha) = 4, total, 0)) as abr,
                       SUM(IF(MONTH(fecha) = 5, total, 0)) as may,
                       SUM(IF(MONTH(fecha) = 6, total, 0)) as jun,
                       SUM(IF(MONTH(fecha) = 7, total, 0)) as jul,
                       SUM(IF(MONTH(fecha) = 8, total, 0)) as ago,
                       SUM(IF(MONTH(fecha) = 9, total, 0)) as sep,
                       SUM(IF(MONTH(fecha) = 10, total, 0)) as oct,
                       SUM(IF(MONTH(fecha) = 11, total, 0)) as nov,
                       SUM(IF(MONTH(fecha) = 12, total, 0)) as dic
                FROM $table
                WHERE fecha 
                BETWEEN '$desde' AND '$hasta' 
                AND id_usuario = $idUsuario";
        return $this->consultar($sql);
    }


    //
    public function totalVentasCompras($table, $desde, $hasta, $idUsuario){
        $sql = "SELECT COUNT(*) AS total
                FROM $table 
                WHERE fecha 
                BETWEEN '$desde' AND '$hasta'
                AND estado = 1 
                AND id_usuario = $idUsuario";
        return $this->consultar($sql);
    }


     // top productos
    public function modelTopProductos($cantidad){
        $sql = "SELECT p.*, c.categoria
                FROM productos p
                INNER JOIN categorias c
                ON p.id_categoria = c.id_categoria
                ORDER BY p.ventas DESC
                LIMIT $cantidad";
        return $this->consultarTodos($sql);
    }

     // nuevos productos
    public function modelNuevosProductos($cantidad){
        $sql = "SELECT p.*, c.categoria
                FROM productos p
                INNER JOIN categorias c
                ON p.id_categoria = c.id_categoria
                ORDER BY p.id_producto DESC
                LIMIT $cantidad";
        return $this->consultarTodos($sql);
    }


    // Obtener datos de gastos
    public function modelCalcularGastos($desde, $hasta, $idUsuario){
        $sql = "SELECT SUM(IF(MONTH(fecha) = 1, monto, 0)) as ene,
                       SUM(IF(MONTH(fecha) = 2, monto, 0)) as feb,
                       SUM(IF(MONTH(fecha) = 3, monto, 0)) as mar,
                       SUM(IF(MONTH(fecha) = 4, monto, 0)) as abr,
                       SUM(IF(MONTH(fecha) = 5, monto, 0)) as may,
                       SUM(IF(MONTH(fecha) = 6, monto, 0)) as jun,
                       SUM(IF(MONTH(fecha) = 7, monto, 0)) as jul,
                       SUM(IF(MONTH(fecha) = 8, monto, 0)) as ago,
                       SUM(IF(MONTH(fecha) = 9, monto, 0)) as sep,
                       SUM(IF(MONTH(fecha) = 10, monto, 0)) as oct,
                       SUM(IF(MONTH(fecha) = 11, monto, 0)) as nov,
                       SUM(IF(MONTH(fecha) = 12, monto, 0)) as dic
                FROM gastos
                WHERE fecha 
                BETWEEN '$desde' AND '$hasta' 
                AND id_usuario = $idUsuario";
        return $this->consultar($sql);
    }


      // minimo de productos
    public function modelMinimoProductos(){
        $sql = "SELECT descripcion, cantidad
                FROM productos p
                WHERE cantidad < 15
                LIMIT 5";
        return $this->consultarTodos($sql);
    }

    // reporte pdf minimo producto pdf
    public function modelMinimoProductosPDF($cantidad){
        $sql = "SELECT p.*, c.categoria
                FROM productos p
                INNER JOIN categorias c
                ON p.id_categoria = c.id_categoria
                WHERE p.cantidad < 15
                LIMIT $cantidad";
        return $this->consultarTodos($sql);
    }

    // empresa
    public function getEmpresa(){
        $sql = "SELECT *
                FROM configuraciones";
    return $this->consultar($sql);
    }

}
?>