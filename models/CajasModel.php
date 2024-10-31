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
    public function registrarGasto($monto, $descripcion, $destino, $id_usuario){
        $sql = "INSERT INTO gastos(monto, descripcion, foto, id_usuario) VALUES (?,?,?,?)";
        $array = array($monto, $descripcion, $destino, $id_usuario);
        return $this->insertar($sql, $array);
    }

    // listar gasto
    public function getGastos(){
        $sql = "SELECT * FROM gastos";
        return $this->consultarTodos($sql);
    }

     // Obtener la informacion de la empresa
     public function getEmpresa()
     {
         $sql = "SELECT * FROM configuraciones";
         return $this->consultar($sql);
     }


    //
    // movimientos ventas
    public function getVentas($campo, $id_usuario){
        $sql = "SELECT SUM($campo) AS total FROM ventas
                WHERE metodo = 'CONTADO' AND id_usuario=$id_usuario";
        return $this->consultar($sql);
    }

    // movimientos compras
    public function getCompras($id_usuario){
        $sql = "SELECT SUM(total) AS total FROM compras
                WHERE id_usuario=$id_usuario";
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
                WHERE id_usuario=$id_usuario";
        return $this->consultar($sql);
    }

    // movimientos gastos
    public function getAbonos($id_usuario){
        $sql = "SELECT SUM(a.abono) AS total 
                FROM abonos a
                INNER JOIN creditos c ON  a.id_credito = c.id_credito
                INNER JOIN ventas v ON c.id_venta = v.id_venta AND v.id_usuario=$id_usuario";
        return $this->consultar($sql);
    }
}
?>