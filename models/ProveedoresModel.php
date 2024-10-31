<?php
class ProveedoresModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getProveedores($estado)
    {
        $sql  = "SELECT 
                id_proveedor,
                nit,
                nombre,
                telefono,
                correo,
                direccion,
                estado
                FROM proveedores
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarProveedor($nit, $nombre, $telefono, $correo, $direccion, $estado)
    {
        $sql = "INSERT INTO proveedores(nit, nombre, telefono, correo, direccion, estado)
                VALUES (?,?,?,?,?,?)";

        $array = array($nit, $nombre, $telefono, $correo, $direccion, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_proveedor, nit FROM proveedores WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_proveedor, nit FROM proveedores WHERE $campo = '$valor' AND id_proveedor != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE proveedores SET estado = ? WHERE id_proveedor = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_proveedor, nit, nombre, telefono, correo, direccion FROM proveedores WHERE id_proveedor = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarProveedor($nit, $nombre, $telefono, $correo, $direccion, $id_proveedor)
    {
        $sql = "UPDATE proveedores SET nit = ?, nombre = ?, telefono = ?, correo = ?, direccion = ? WHERE id_proveedor = ?";
        $array = array($nit, $nombre, $telefono, $correo, $direccion, $id_proveedor);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE proveedores SET estado = ? WHERE id_proveedor = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Buscar por nombre de proveedor (Compras)
    public function buscarPorNombre($valor){
        $sql = "SELECT id_proveedor, nombre, nit, direccion
                FROM proveedores 
                WHERE nombre LIKE '%".$valor."%' AND estado = 1 LIMIT 10";
        return $this->consultarTodos($sql);
    }
}