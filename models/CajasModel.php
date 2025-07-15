<?php
class CajasModel extends Query{
    public function __construct(){
        parent::__construct();

    }

    public function abrirCaja($monto, $fecha_apertura, $id_usuario){
        $sql = "INSERT INTO cajas (monto_inicial, fecha_apertura, id_usuario) VALUES(?,?,?)";
        $array = array($monto, $fecha_apertura, $id_usuario);
        return $this->insertar($sql, $array);
    } 

    public function getCaja($id_usuario){
        $sql = "SELECT * FROM cajas WHERE estado = 1 AND id_usuario = $id_usuario";
        return $this->consultar($sql);
    }

    public function getCajas(){
        $sql = "SELECT c.*, u.perfil 
                FROM cajas c
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario";
        return $this->consultarTodos($sql);
    }

    // registrar gasto
    public function registrarGasto($monto, $destino, $idTipoGasto, $id_usuario){
        $sql = "INSERT INTO gastos(monto, foto, tipo_gasto, id_usuario) VALUES (?,?,?,?)";
        $array = array($monto, $destino, $idTipoGasto, $id_usuario);
        return $this->insertar($sql, $array);
    }

    // listar gasto
    public function getGastos(){
        $sql = "SELECT *
                FROM gastos a
                INNER JOIN tipo_gasto b ON a.tipo_gasto = b.id_gasto";
        return $this->consultarTodos($sql);
    }

     // Obtener la informacion de la empresa
     public function getEmpresa()
     {
         $sql = "SELECT * FROM configuraciones";
         return $this->consultar($sql);
     }


    // movimientos ventas
    public function getVentas($campo, $id_usuario){
        $sql = "SELECT SUM($campo) AS total FROM ventas
                WHERE metodo = 'CONTADO' AND apertura=1 AND id_usuario=$id_usuario";
        return $this->consultar($sql);
    }

    // movimientos compras
    public function getCompras($id_usuario){
        $sql = "SELECT SUM(total) AS total FROM compras
                WHERE apertura=1 AND id_usuario=$id_usuario";
        return $this->consultar($sql);
    }

    // movimientos reservaciones
    public function getReservaciones($id_usuario){
        $sql = "SELECT SUM(abono) AS total FROM reservaciones
                WHERE metodo = 'CONTADO' AND id_usuario=$id_usuario";
        return $this->consultar($sql);
    }

    // movimientos gastos
    public function getTotalGastos($id_usuario){
        $sql = "SELECT SUM(monto) AS total FROM gastos
                WHERE apertura=1 AND id_usuario=$id_usuario";
        return $this->consultar($sql);
    }

    // 
    public function getAbonos($id_usuario){
        $sql = "SELECT SUM(a.abono) AS total 
                FROM abonos a
                INNER JOIN creditos c ON  a.id_credito = c.id_credito
                INNER JOIN ventas v ON c.id_venta = v.id_venta AND a.apertura=1 AND v.id_usuario=$id_usuario";
        return $this->consultar($sql);
    }
    
    public function getDatos($table){
        $sql = "SELECT * FROM $table WHERE estado = 1";
        return $this->consultarTodos($sql);
    }

    
    //
    public function getTotalVentas($idUsuario){
        $sql = "SELECT COUNT(*) AS total FROM ventas
                WHERE apertura=1 AND id_usuario=$idUsuario";
        return $this->consultar($sql);
    }

    // Funcion cierre de caja
    public function cierreCaja($fecha_cierre, $monto_final, $total_ventas, $egresos, $gastos, $id_usuario){
        $sql = "UPDATE cajas SET fecha_cierre = ?, monto_final = ?, total_ventas = ?, egresos = ?, gastos = ?, estado = ? 
                WHERE estado = ? 
                AND id_usuario = ?";
        
        $array = array($fecha_cierre, $monto_final, $total_ventas, $egresos, $gastos, 0, 1, $id_usuario);
        return $this->actualizar($sql, $array);
    }

    // Funcion actualizar apertura
    public function actualizarApertura($table, $id_usuario){
        $sql = "UPDATE $table SET apertura = ? 
                WHERE id_usuario = ?";
        
        $array = array(0, $id_usuario);
        return $this->actualizar($sql, $array);
    }

    //
    public function getHistorialCajas($idCaja){
        $sql = "SELECT * FROM cajas WHERE id_caja = $idCaja";
        return $this->consultar($sql);
    }

}
?>