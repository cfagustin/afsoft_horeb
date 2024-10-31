<?php
class InventariosModel extends Query
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getMovimientos($id_usuario)
    {
        $sql = "SELECT i.*, p.descripcion 
                FROM inventarios i
                INNER JOIN productos p ON p.id_producto = i.id_producto
                WHERE i.id_usuario = $id_usuario 
                ORDER BY i.id_inventario ASC";
        return $this->consultarTodos($sql);
    }

    public function getMovimientosMes($anio, $mes, $id_usuario)
    {
        $sql = "SELECT i.*, p.descripcion 
                FROM inventarios i
                INNER JOIN productos p ON p.id_producto = i.id_producto
                WHERE MONTH(i.fecha) = $mes  
                AND   YEAR(i.fecha) = $anio
                AND   i.id_usuario = $id_usuario 
                ORDER BY i.id_inventario ASC";
        return $this->consultarTodos($sql);
    }

    public function getEmpresa()
    {
        $sql = "SELECT * FROM configuraciones";
        return $this->consultar($sql);
    }

    public function getProducto($idProducto)
    {
        $sql = "SELECT * FROM productos WHERE id_producto = $idProducto";
        return $this->consultar($sql);
    }

    public function procesarAjuste($cantidad, $idProducto)
    {
        $sql = "UPDATE productos SET cantidad = ? WHERE id_producto = ?";

        $array = array($cantidad, $idProducto);
        return $this->actualizar($sql, $array);
    }

    // Registrar movimiento
    public function registrarMovimiento($movimiento, $accion, $cantidad, $stockActual, $idProducto, $idUsuario)
    {
        $sql = "INSERT INTO inventarios (movimiento, accion, cantidad, stock_actual, id_producto, id_usuario)
                    VALUES(?,?,?,?,?,?)";
        $array = array($movimiento, $accion, $cantidad, $stockActual, $idProducto, $idUsuario);
        $data = $this->insertar($sql, $array);
        return $data;
    }

    //####  KARDEX ####
    public function getkardex($idProducto, $idUsuario)
    {
        $sql = "SELECT i.accion, i.cantidad, i.stock_actual, i.fecha, p.descripcion 
                FROM inventarios i
                INNER JOIN productos p ON p.id_producto = i.id_producto
                WHERE i.id_producto = $idProducto
                AND   i.id_usuario = $idUsuario 
                ORDER BY i.id_inventario ASC";
        return $this->consultarTodos($sql);
    }
}
