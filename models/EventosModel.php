<?php
class EventosModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getEventos($estado)
    {
        $sql  = "SELECT 
                id_evento,
                evento,
                estado
                FROM eventos
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarEvento($evento, $estado)
    {
        $sql = "INSERT INTO eventos(evento, estado)
                VALUES (?,?)";

        $array = array($evento, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_evento, evento FROM eventos WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_evento, evento FROM eventos WHERE $campo = '$valor' AND id_evento != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE eventos SET estado = ? WHERE id_evento = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_evento, evento FROM eventos WHERE id_evento = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarEvento($evento, $id_evento)
    {
        $sql = "UPDATE eventos SET evento = ? WHERE id_evento = ?";
        $array = array($evento, $id_evento);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE eventos SET estado = ? WHERE id_evento = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }
}