<?php
class ProductosModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los productos activos
    public function getProductos($estado)
    {
        $sql  = "SELECT a.id_producto, a.codigo, a.descripcion, a.precio_compra, a.precio_venta, a.cantidad, a.estado, a.foto,
                        b.id_medida, b.medida, 
                        c.id_categoria, c.categoria
                 FROM productos a
                 INNER JOIN medidas b ON a.id_medida = b.id_medida
                 INNER JOIN categorias c ON a.id_categoria = c.id_categoria
                 WHERE a.estado = $estado";

        return $this->consultarTodos($sql);
    }

    public function getDatos($table){
        $sql = "SELECT * FROM $table WHERE estado = 1";
        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarProducto($codigo, $descripcion, $precio_compra, $precio_venta, $cantidad, $id_medida, $id_categoria, $foto)
    {
        $sql = "INSERT INTO productos(codigo, descripcion, precio_compra, precio_venta, cantidad, id_medida, id_categoria, foto)
                VALUES (?,?,?,?,?,?,?,?)";

        $array = array($codigo, $descripcion, $precio_compra, $precio_venta, $cantidad, $id_medida, $id_categoria, $foto);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_producto, descripcion FROM productos WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_producto, descripcion FROM productos WHERE $campo = '$valor' AND id_producto != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE productos SET estado = ? WHERE id_producto = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_producto, codigo, descripcion, precio_compra, precio_venta, cantidad, id_medida, id_categoria, foto FROM productos WHERE id_producto = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar producto
    public function actualizarProducto($codigo, $descripcion, $precio_compra, $precio_venta, $cantidad, $id_medida, $id_categoria, $destino, $id)
    {
        $sql = "UPDATE productos SET codigo = ?, descripcion = ?, precio_compra = ?, precio_venta = ?, cantidad = ?, id_medida = ?, id_categoria = ?, foto = ? WHERE id_producto = ?";
        $array = array($codigo, $descripcion, $precio_compra, $precio_venta, $cantidad, $id_medida, $id_categoria, $destino, $id);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE productos SET estado = ? WHERE id_producto = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Buscar por codigo de producto (Compras)
    public function buscarPorCodigo($valor){
        $sql = "SELECT id_producto, descripcion, cantidad
                FROM productos 
                WHERE codigo = '$valor'";
        return $this->consultar($sql);
    }

    // Buscar por nombre de producto (Compras)
    public function buscarPorNombre($valor){
        $sql = "SELECT id_producto, codigo, descripcion, cantidad
                FROM productos 
                WHERE descripcion LIKE '%".$valor."%' AND estado = 1 LIMIT 10";
        return $this->consultarTodos($sql);
    }
}