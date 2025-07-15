<?php
class CreditosModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getCreditos($estado)
    {
        $sql  = "SELECT 
                a.id_credito,
                a.monto,
                a.fecha,
                a.estado,
                c.nombre,
                b.serie
                FROM creditos a 
                INNER JOIN ventas b ON b.id_venta = a.id_venta
                INNER JOIN clientes c ON b.id_cliente = c.id_cliente 
                WHERE a.estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Obtener abono
    public function getAbono($idCredito)
    {
        $sql = "SELECT SUM(abono) as total
                FROM abonos
                WHERE id_credito = $idCredito";

        return $this->consultar($sql);
    }


    // Buscar por nombre de proveedor (Compras)
    public function buscarPorNombre($valor)
    {
        $sql = "SELECT 
                a.id_credito,
                a.monto,
                a.fecha,
                a.estado,
                c.nombre,
                c.telefono,
                c.direccion,
                b.serie
                FROM creditos a 
                INNER JOIN ventas b ON b.id_venta = a.id_venta
                INNER JOIN clientes c ON b.id_cliente = c.id_cliente 
                WHERE c.nombre LIKE '%" . $valor . "%' AND a.estado = 1 LIMIT 10";
        return $this->consultarTodos($sql);
    }


    // Abonar
    public function registrarAbonos($abonado, $idCredito, $idUsuario)
    {
        $sql = "INSERT INTO abonos (abono, id_credito, id_usuario) 
                            VALUES (?,?,?)";

        $array = array($abonado, $idCredito, $idUsuario);
        return $this->insertar($sql, $array);
    }


    // actualizar estado de credito
    public function actualizarEstadoCredito($estado, $idCredito)
    {
        $sql = "UPDATE creditos SET estado = ? WHERE id_credito = ?";

        $array = array($estado, $idCredito);
        return $this->actualizar($sql, $array);
    }


    // Obtener todos los usuarios activos
    public function getCredito($idCredito)
    {
        $sql  = "SELECT 
                a.id_credito,
                a.monto,
                a.fecha,
                a.hora,
                a.estado,
                b.productos,
                c.nombre,
                c.nit,
                c.telefono,
                c.direccion,
                b.serie
                FROM creditos a 
                INNER JOIN ventas b ON b.id_venta = a.id_venta
                INNER JOIN clientes c ON b.id_cliente = c.id_cliente WHERE a.id_credito = $idCredito";
        return $this->consultar($sql);
    }


    // Obtener la informacion de la empresa
    public function getEmpresa()
    {
        $sql = "SELECT * FROM configuraciones";
        return $this->consultar($sql);
    }

    // Obtener la informacion de abono que ha realizado el cliente
    public function getAbonosCLiente($idCredito)
    {
        $sql = "SELECT * FROM abonos WHERE id_credito = $idCredito";
        return $this->consultarTodos($sql);
    }



      // Obtener abono
      public function getHistorialAbonos()
      {
          $sql = "SELECT 
                    d.fecha,
                    c.nombre,
                    d.abono,
                    a.id_credito
                    FROM creditos a 
                    INNER JOIN ventas b ON b.id_venta = a.id_venta
                    INNER JOIN clientes c ON b.id_cliente = c.id_cliente
                    INNER JOIN abonos d ON a.id_credito = d.id_credito";
  
          return $this->consultarTodos($sql);
      }
}
