<?php
class GastosModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getGastos($estado)
    {
        $sql  = "SELECT 
                id_gasto,
                gasto,
                estado
                FROM tipo_gasto
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarGasto($gasto, $estado)
    {
        $sql = "INSERT INTO tipo_gasto(gasto, estado)
                VALUES (?,?)";

        $array = array($gasto, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_gasto, gasto FROM tipo_gasto WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_gasto, gasto FROM tipo_gasto WHERE $campo = '$valor' AND id_gasto != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE tipo_gasto SET estado = ? WHERE id_gasto = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_gasto, gasto FROM tipo_gasto WHERE id_gasto = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarGasto($gasto, $id_gasto)
    {
        $sql = "UPDATE tipo_gasto SET gasto = ? WHERE id_gasto = ?";
        $array = array($gasto, $id_gasto);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE tipo_gasto SET estado = ? WHERE id_gasto = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }

    public function getDatos($table){
        $sql = "SELECT * FROM $table WHERE estado = 1";
        return $this->consultarTodos($sql);
    }
}