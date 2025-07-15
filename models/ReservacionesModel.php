<?php
class ReservacionesModel extends Query
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getDatos($table)
    {
        $sql = "SELECT * FROM $table WHERE estado = 1";
        return $this->consultarTodos($sql);
    }


    // Obtener el producto por id
    public function getProducto($idProducto)
    {
        $sql = "SELECT * FROM productos WHERE id_producto = $idProducto";
        return $this->consultar($sql);
    }


    // Registro de reservaciones
    public function registrarReservacion($productos, $fechaEvento, $fechaEntrega, $abono, $hora, $total, $metodo, $descuento, $lugar, $observacion, $color, $idEvento, $idCliente, $idUsuario)
    {
        // Obtener el id_venta maximo previo a insertar la reservacion
        $query  = "SELECT MAX(id_reservacion) as id_reservacion FROM reservaciones";
        $result = $this->consultar($query);

        // validar si el resultado de la consulta para obtener el maximo es igual null con un ternario se le suma 1 de lo contrario toma el maximo obtenido
        $resultSerie = ($result['id_reservacion'] == null) ?  1  : $result['id_reservacion'] + 1;
        //$serie =$this->generateSerie($resultSerie, 1, 10);

        $sql  = "INSERT INTO reservaciones (productos, fecha_evento, fecha_entrega, abono, hora, total, metodo, descuento, serie, lugar, observacion, color, estado, id_evento, id_cliente, id_usuario)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $array = array($productos, $fechaEvento, $fechaEntrega, $abono, $hora, $total, $metodo, $descuento, $this->generateSerie($resultSerie, 1, 10), $lugar, $observacion, $color, 1, $idEvento, $idCliente, $idUsuario);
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


    // Disminuir stock
    public function actualizaStock($cantidad, $idProducto)
    {
        $sql = "UPDATE productos SET cantidad = ? WHERE id_producto = ?";
        $array = array($cantidad, $idProducto);
        return $this->actualizar($sql, $array);
    }


    // Registrar movimientos
    public function registrarMovimiento($movimiento, $accion, $cantidad, $stockActual, $idProducto, $idUsuario)
    {
        $sql = "INSERT INTO inventarios (movimiento, accion, cantidad, stock_actual, id_producto, id_usuario)
                VALUES(?,?,?,?,?,?)";
        $array = array($movimiento, $accion, $cantidad, $stockActual, $idProducto, $idUsuario);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Registrar vales cuando el cliente realiza una reservacion al CREDITO
    public function registrarVale($monto, $fecha, $hora, $idReservacion)
    {
        $sql = "INSERT INTO vales(monto, fecha, hora, id_reservacion) VALUES(?,?,?,?)";
        $array = array($monto, $fecha, $hora, $idReservacion);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Registrar detalle 
    public function registrarDetalle($monto, $idReseracion, $idUsuario){
        $sql= "INSERT INTO detalle_reservaciones (monto, id_reservacion, id_usuario) VALUES (?,?,?)";
        $array = array($monto, $idReseracion, $idUsuario);
        return $this->insertar($sql, $array);  
    }


    // Lista Historial reservaciones
    public function getHistorialReservaciones()
    {
        $sql = "SELECT a.id_reservacion, a.fecha_evento, a.hora, a.total, b.nombre, b.nit, c.evento, a.serie, a.estado, a.metodo
                FROM reservaciones a 
                INNER JOIN clientes b ON b.id_cliente = a.id_cliente
                INNER JOIN eventos c ON c.id_evento = a.id_evento";
        return $this->consultarTodos($sql);
    }


    // Anular reservacion
    public function anular($idReservacion)
    {
        $sql = "UPDATE reservaciones SET estado = ? 
                WHERE id_reservacion = ?";
        $array = array(0, $idReservacion);
        return $this->actualizar($sql, $array);
    }


    // Obtener la informacion de la empresa
    public function getEmpresa()
    {
        $sql = "SELECT * FROM configuraciones";
        return $this->consultar($sql);
    }


    // Obtener la informacion de la reservacion
    public function getReservacion($idReservacion)
    {
        $sql = "SELECT a.id_reservacion, a.fecha_evento, a.hora, a.total, a.metodo, a.productos, a.descuento, a.estado, b.telefono, b.nombre, b.direccion, b.nit, c.evento, a.serie
                FROM reservaciones a 
                INNER JOIN clientes b ON b.id_cliente = a.id_cliente
                INNER JOIN eventos c ON c.id_evento = a.id_evento
                WHERE a.id_reservacion = $idReservacion";
        return $this->consultar($sql);
    }


    // Obtener las reservas o vales
    public function getReservas()
    {
        $sql = "SELECT r.*, c.dpi, c.nombre FROM reservaciones r INNER JOIN clientes c ON r.id_cliente = c.id_cliente
                WHERE r.estado = 1";
        return $this->consultarTodos($sql);
    }


    // Obtener la informacion de la reservacion
    public function getDatosReserva($idReservacion)
    {
        $sql = "SELECT a.id_reservacion, a.fecha_evento, a.abono, a.hora, a.total, a.metodo, a.productos, a.descuento, a.estado, b.telefono, b.nombre, b.direccion, b.nit, c.evento, a.serie
               FROM reservaciones a 
               INNER JOIN clientes b ON b.id_cliente = a.id_cliente
               INNER JOIN eventos c ON c.id_evento = a.id_evento
               WHERE a.id_reservacion = $idReservacion";
        return $this->consultar($sql);
    }


    // Procesar entrega
    public function procesarEntrega($abono, $estado, $idReservacion)
    {
        $sql = "UPDATE reservaciones SET abono = ?, estado = ?
                WHERE id_reservacion = ?";

        $array = array($abono, $estado, $idReservacion);
        return $this->actualizar($sql, $array);
    }

    // Actualizar detalle reservacion
    public function actualizarDetalleReservacion($abono, $idReservacion)
    {
         $sql = "UPDATE detalle_reservaciones SET monto = ?
                WHERE id_reservacion = ?";

        $array = array($abono, $idReservacion);
        return $this->actualizar($sql, $array);
    }
}
