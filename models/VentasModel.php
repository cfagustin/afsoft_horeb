<?php
class VentasModel extends Query
{
    public function __construct()
    {
        parent::__construct();
    }

    // Obtener productos
    public function getProducto($idProducto)
    {
        $sql = "SELECT * 
                FROM productos
                WHERE id_producto = $idProducto";

        return $this->consultar($sql);
    }

    // INSERTAR VENTA
    public function registrarVenta($datosProductos, $total, $fecha, $hora, $metodo, $descuento, $idCliente, $idUsuario)
    {
        // Obtener el id_venta maximo previo a insertar la venta
        $query  = "SELECT MAX(id_venta) as id_venta FROM ventas";
        $result = $this->consultar($query);

        // validar si el resultado de la consulta para obtener el maximo es igual null con un ternario se le suma 1 de lo contrario toma el maximo obtenido
        $resultSerie = ($result['id_venta'] == null) ?  1  : $result['id_venta'] + 1;
        //$serie =$this->generateSerie($resultSerie, 1, 10);

        $sql = "INSERT INTO ventas (productos, total, fecha, hora, metodo, descuento, serie, estado, id_cliente, id_usuario)
        VALUES (?,?,?,?,?,?,?,?,?,?)";

        $array = array($datosProductos, $total, $fecha, $hora, $metodo, $descuento, $this->generateSerie($resultSerie, 1, 10), 1, $idCliente, $idUsuario);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Generar automaticamente el numero de serie
    public function generateSerie($start, $count, $digits)
    {
        $result = array();
        for ($n = $start; $n < $start + $count; $n++) {
            $result[] = str_pad($n, $digits, "0", STR_PAD_LEFT);
        }
        return $result[0];
    }


    // Obtener la informacion de la empresa
    public function getEmpresa()
    {
        $sql = "SELECT * FROM configuraciones";
        return $this->consultar($sql);
    }

    // Obtener la informacion de la venta
    public function getVenta($idVenta)
    {
        $sql = "SELECT v.*, c.nit, c.nombre, c.telefono, c.direccion 
                FROM ventas v INNER JOIN clientes c ON c.id_cliente = v.id_cliente
                WHERE v.id_venta = $idVenta";
        return $this->consultar($sql);
    }

    // Disminuir stock
    public function actualizaStock($cantidad, $ventas, $idProducto)
    {
        $sql = "UPDATE productos SET cantidad = ?, ventas = ? WHERE id_producto = ?";
        $array = array($cantidad, $ventas, $idProducto);
        return $this->actualizar($sql, $array);
    }

    public function regsitrarCredito($monto, $fecha, $hora, $idVenta)
    {
        $sql = "INSERT INTO creditos(monto, fecha, hora, id_venta) VALUES(?,?,?,?)";
        $array = array($monto, $fecha, $hora, $idVenta);
        $data = $this->insertar($sql, $array);
        return $data;
    }

    // Lista Historial Compras
    public function getHistorialVentas()
    {
        $sql = "SELECT v.*, c.nit, c.nombre
                FROM ventas v INNER JOIN clientes c ON c.id_cliente = v.id_cliente";
        return $this->consultarTodos($sql);
    }

    // Anular venta
    public function anular($idVenta)
    {
        $sql = "UPDATE ventas SET estado = ? 
                WHERE id_venta = ?";
        $array = array(0, $idVenta);
        return $this->actualizar($sql, $array);
    }

    // Anular credito
    public function anularCredito($idVenta)
    {
        $sql = "UPDATE creditos SET estado = ? 
                WHERE id_venta = ?";
        $array = array(2, $idVenta);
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

    // valida si l caja esta abierta
    public function getCaja($id_usuario){
        $sql = "SELECT * FROM cajas WHERE estado = 1 AND id_usuario = $id_usuario";
        return $this->consultar($sql);
    }
}
