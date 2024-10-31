<?php
class ComprasModel extends Query{
    public function __construct()
    {
        parent::__construct();
    }

    // Obtener productos
    public function getProducto($idProducto){
        $sql = "SELECT * 
                FROM productos
                WHERE id_producto = $idProducto";
        
        return $this->consultar($sql);
    }

    // INSERTAR COMPRA
    public function registrarCompra($datosProductos, $total, $fecha, $hora, $serie, $idProveedor, $idUsuario){
        $sql = "INSERT INTO compras (productos, total, fecha, hora, serie, estado, id_proveedor, id_usuario)
                VALUES (?,?,?,?,?,?,?,?)";
        
        $array = array($datosProductos, $total, $fecha, $hora, $serie, 1, $idProveedor, $idUsuario);
        $data = $this->insertar($sql, $array);
        return $data;
    }

    // Obtener la informacion de la empresa
    public function getEmpresa(){
        $sql = "SELECT * FROM configuraciones";
        return $this->consultar($sql);
    }

    // Obtener la informacion de la compra
    public function getCompra($idCompra){
        $sql = "SELECT c.*, p.nit, p.nombre, p.telefono, p.direccion 
                FROM compras c INNER JOIN proveedores p ON p.id_proveedor = c.id_proveedor
                WHERE c.id_compra = $idCompra";
        return $this->consultar($sql);
    }

    // Actualizar stock al comprar
    public function actualizaStock($cantidad, $idProducto){
        $sql = "UPDATE productos SET cantidad = ? 
                WHERE id_producto = ?";
        $array = array($cantidad, $idProducto);
        return $this->actualizar($sql, $array);
    }

    // Lista Historial Compras
    public function getHistorialCompras(){
        $sql = "SELECT c.*, p.nit, p.nombre
                FROM compras c INNER JOIN proveedores p ON p.id_proveedor = c.id_proveedor";
        return $this->consultarTodos($sql);
    }


    // Anular compra
    public function anular($idCompra){
        $sql = "UPDATE compras SET estado = ? 
                WHERE id_compra = ?";
        $array = array(0, $idCompra);   
        return $this->actualizar($sql, $array);
    }


    // Registrar movimiento
    public function registrarMovimiento($movimiento, $accion, $cantidad, $stockActual, $idProducto, $idUsuario){
        $sql = "INSERT INTO inventarios (movimiento, accion, cantidad, stock_actual, id_producto, id_usuario)
                VALUES(?,?,?,?,?,?)";
        $array = array($movimiento, $accion, $cantidad, $stockActual, $idProducto, $idUsuario);
        $data = $this->insertar($sql, $array);
        return $data;
    }
}
?>