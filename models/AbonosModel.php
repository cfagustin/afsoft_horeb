<?php
class AbonosModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }



    // Obtener todos los usuarios activos
    public function getVales($estado)
    {
        $sql  = "SELECT 
                a.id_vale,
                a.monto,
                a.fecha,
                a.estado,
                c.nombre,
                b.serie
                FROM vales a 
                INNER JOIN reservaciones b ON b.id_reservacion = a.id_reservacion
                INNER JOIN clientes c ON b.id_cliente = c.id_cliente 
                WHERE a.estado = $estado";

        return $this->consultarTodos($sql);
    }


    // Obtener todos los usuarios activos
    public function getVale($idVale)
    {
        $sql  = "SELECT 
                a.id_vale,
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
                FROM vales a 
                INNER JOIN reservaciones b ON b.id_reservacion = a.id_reservacion
                INNER JOIN clientes c ON b.id_cliente = c.id_cliente WHERE a.id_vale = $idVale";
        return $this->consultar($sql);
    }


    // Obtener abono
    public function getAbono($idvale)
    {
        $sql = "SELECT SUM(abono) as total
                FROM abonos_vale
                WHERE id_vale = $idvale";

        return $this->consultar($sql);
    }


    // actualizar estado de vale
    public function actualizarEstadoVale($estado, $idVale)
    {
        $sql = "UPDATE vales SET estado = ? WHERE id_vale = ?";

        $array = array($estado, $idVale);
        return $this->actualizar($sql, $array);
    }


    
      // Obtener abono
      public function getHistorialAbonos()
      {
          $sql = "SELECT 
                    d.fecha,
                    c.nombre,
                    d.abono,
                    a.id_vale
                    FROM vales a 
                    INNER JOIN reservaciones b ON b.id_reservacion = a.id_reservacion
                    INNER JOIN clientes c ON b.id_cliente = c.id_cliente
                    INNER JOIN abonos_vale d ON a.id_vale = d.id_vale";
  
          return $this->consultarTodos($sql);
      }


       // Buscar por nombre de proveedor (Compras)
    public function buscarPorNombre($valor)
    {
        $sql = "SELECT 
                a.id_vale,
                a.monto,
                a.fecha,
                a.estado,
                c.nombre,
                c.telefono,
                c.direccion,
                b.serie
                FROM vales a 
                INNER JOIN reservaciones b ON b.id_reservacion = a.id_reservacion
                INNER JOIN clientes c ON b.id_cliente = c.id_cliente 
                WHERE c.nombre LIKE '%" . $valor . "%' AND a.estado = 1 LIMIT 10";
        return $this->consultarTodos($sql);
    }

  // Abonar
  public function registrarAbonos($abonado, $idVale)
  {
      $sql = "INSERT INTO abonos_vale (abono, id_vale) 
                          VALUES (?,?)";

      $array = array($abonado, $idVale);
      return $this->insertar($sql, $array);
  }


   // Obtener la informacion de la empresa
   public function getEmpresa()
   {
       $sql = "SELECT * FROM configuraciones";
       return $this->consultar($sql);
   }


   // Obtener la informacion de abono que ha realizado el cliente
   public function getAbonosCLiente($idVale)
   {
       $sql = "SELECT * FROM abonos_vale WHERE id_vale = $idVale";
       return $this->consultarTodos($sql);
   }
}