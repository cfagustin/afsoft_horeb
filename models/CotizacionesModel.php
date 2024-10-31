<?php
class CotizacionesModel extends Query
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

    public function getDatos($table)
    {
        $sql = "SELECT * FROM $table WHERE estado = 1";
        return $this->consultarTodos($sql);
    }

     // Buscar por serie la cotizacion
     public function buscarPorCotizacion($valor){
        $sql = "SELECT a.id_cotizacion, a.serie, b.id_cliente, b.nombre, b.nit, b.direccion, a.fecha_evento, a.hora_evento, a.productos, a.total, a.metodo, a.descuento, c.id_evento, c.evento
                FROM cotizaciones a
                INNER JOIN clientes b ON b.id_cliente = a.id_cliente
                INNER JOIN eventos  c ON c.id_evento = a.id_evento
                WHERE a.serie LIKE '%".$valor."%' AND a.estado = 1 LIMIT 10";
        return $this->consultarTodos($sql);
    }

     // Obtener datos 
     public function obtener($id)
     {
         $sql = "SELECT id_producto, codigo, descripcion, precio_compra, precio_venta, cantidad, id_medida, id_categoria, foto FROM productos WHERE id_producto = $id";
         $data = $this->consultar($sql);
         return $data;
     }

    // INSERTAR VENTA
    public function registrarCotizacion($fechaEvento, $horaEvento, $datosProductos, $total, $fecha, $hora, $metodo, $validez, $descuento, $idCliente, $idEvento, $idUsuario)
    {
        // Obtener el id_venta maximo previo a insertar la venta
        $query  = "SELECT MAX(id_cotizacion) as id_cotizacion FROM cotizaciones";
        $result = $this->consultar($query);

        // validar si el resultado de la consulta para obtener el maximo es igual null con un ternario se le suma 1 de lo contrario toma el maximo obtenido
        $resultSerie = ($result['id_cotizacion'] == null) ?  1  : $result['id_cotizacion'] + 1;
        //$serie =$this->generateSerie($resultSerie, 1, 10);

        $sql = "INSERT INTO cotizaciones (fecha_evento, hora_evento, productos, total, fecha, hora, metodo, validez, descuento, serie, id_cliente, id_evento, id_usuario)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $array = array($fechaEvento, $horaEvento, $datosProductos, $total, $fecha, $hora, $metodo, $validez, $descuento, $this->generateSerie($resultSerie, 1, 10), $idCliente, $idEvento, $idUsuario);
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


    // Lista Historial Compras
    public function getHistorialCotizaciones()
    {
        $sql = "SELECT a.id_cotizacion, a.fecha_evento, a.hora_evento, a.total, b.nit, b.nombre, c.evento, a.serie, a.estado, a.metodo
                FROM cotizaciones a 
                INNER JOIN clientes b ON b.id_cliente = a.id_cliente
                INNER JOIN eventos c ON c.id_evento = a.id_evento";
        return $this->consultarTodos($sql);
    }


    // Obtener la informacion de la empresa
    public function getEmpresa()
    {
        $sql = "SELECT * FROM configuraciones";
        return $this->consultar($sql);
    }

    // Obtener la informacion de la venta
    public function getCotizacion($idCotizacion)
    {
        $sql = "SELECT a.id_cotizacion, a.fecha_evento, a.hora_evento, a.total, a.metodo, a.productos, a.descuento, a.validez, b.telefono, b.nombre, b.direccion, b.nit, c.evento, a.serie
                FROM cotizaciones a 
                INNER JOIN clientes b ON b.id_cliente = a.id_cliente
                INNER JOIN eventos c ON c.id_evento = a.id_evento
                WHERE a.id_cotizacion = $idCotizacion";
        return $this->consultar($sql);
    }

    // Anular cotizacion
    public function anular($idCotizacion){
        $sql = "UPDATE cotizaciones SET estado = ? 
                WHERE id_cotizacion = ?";
        $array = array(0, $idCotizacion);   
        return $this->actualizar($sql, $array);
    }
}
