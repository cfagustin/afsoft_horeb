<?php
class MedidasModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getMedidas($estado)
    {
        $sql  = "SELECT 
                id_medida,
                medida,
                nombre_corto,
                estado
                FROM medidas
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarMedida($medida, $nombre_corto, $estado)
    {
        $sql = "INSERT INTO medidas(medida, nombre_corto, estado)
                VALUES (?,?,?)";

        $array = array($medida, $nombre_corto, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_medida, medida, nombre_corto FROM medidas WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_medida, medida, nombre_corto FROM medidas WHERE $campo = '$valor' AND id_medida != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE medidas SET estado = ? WHERE id_medida = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_medida, medida, nombre_corto FROM medidas WHERE id_medida = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarMedida($medida, $nombre_corto, $id_medida)
    {
        $sql = "UPDATE medidas SET medida = ?, nombre_corto = ? WHERE id_medida = ?";
        $array = array($medida, $nombre_corto, $id_medida);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE medidas SET estado = ? WHERE id_medida= ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }
}
