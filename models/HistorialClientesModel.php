<?php
class HistorialClientesModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getClientesIncumplidos($estado)
    {
        $sql  = "SELECT 
                id_cliente_incumplido,
                nombres,
                nit,
                dpi,
                telefono,
                direccion,
                id_tipo_incumplimiento,
                estado
                FROM clientes_incumplidos
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarCliente($nit, $nombre, $dpi, $direccion, $correo, $telefono, $estado)
    {
        $sql = "INSERT INTO clientes_incumplidos(nombres, nit, dpi, telefono, direccion, id_tipo_incumplimiento, estado)
                VALUES (?,?,?,?,?,?,?)";

        $array = array($nit, $nombre, $dpi, $direccion, $correo, $telefono, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_cliente, nit FROM clientes WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_cliente, nit FROM clientes WHERE $campo = '$valor' AND id_cliente != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE clientes SET estado = ? WHERE id_cliente = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_cliente, nit, nombre, dpi, direccion, correo, telefono, estado FROM clientes WHERE id_cliente = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarCliente($nit, $nombre, $dpi, $direccion, $correo, $telefono, $id_cliente)
    {
        $sql = "UPDATE clientes SET nit = ?, nombre = ?, dpi = ?, direccion = ?, correo = ?, telefono = ? WHERE id_cliente = ?";
        $array = array($nit, $nombre, $dpi, $direccion, $correo, $telefono, $id_cliente);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE clientes SET estado = ? WHERE id_cliente= ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }

    // Buscar por nombre de proveedor (Compras)
    public function buscarPorNombre($valor){
        $sql = "SELECT id_cliente, nombre, nit, direccion
                FROM clientes 
                WHERE nombre LIKE '%".$valor."%' AND estado = 1 LIMIT 10";
        return $this->consultarTodos($sql);
    }
}