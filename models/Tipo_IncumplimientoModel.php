<?php
class Tipo_IncumplimientoModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getTipoIncumplimiento($estado)
    {
        $sql  = "SELECT 
                id_tipo_incumplimiento,
                incumplimiento,
                estado
                FROM tipo_incumplimiento
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarTipoIncumplimiento($tipo_incumplimiento, $estado)
    {
        $sql = "INSERT INTO tipo_incumplimiento(incumplimiento, estado)
                VALUES (?,?)";

        $array = array($tipo_incumplimiento, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_tipo_incumplimiento, incumplimiento FROM tipo_incumplimiento WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_tipo_incumplimiento, incumplimiento FROM tipo_incumplimiento WHERE $campo = '$valor' AND id_tipo_incumplimiento != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE tipo_incumplimiento SET estado = ? WHERE id_tipo_incumplimiento = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_tipo_incumplimiento, incumplimiento FROM tipo_incumplimiento WHERE id_tipo_incumplimiento = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarTipoIncumplimiento($tipo_incumplimiento, $id_tipo_incumplimiento)
    {
        $sql = "UPDATE tipo_incumplimiento SET incumplimiento = ? WHERE id_tipo_incumplimiento = ?";
        $array = array($tipo_incumplimiento, $id_tipo_incumplimiento);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE tipo_incumplimiento SET estado = ? WHERE id_tipo_incumplimiento = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }

    public function getDatos($table){
        $sql = "SELECT * FROM $table WHERE estado = 1";
        return $this->consultarTodos($sql);
    }
}