<?php
class CategoriasModel extends Query
{
    function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getCategorias($estado)
    {
        $sql  = "SELECT 
                id_categoria,
                categoria,
                estado
                FROM categorias
                WHERE estado = $estado";

        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarCategoria($categoria, $estado)
    {
        $sql = "INSERT INTO categorias(categoria, estado)
                VALUES (?,?)";

        $array = array($categoria, $estado);
        $data = $this->insertar($sql, $array);
        return $data;
    }


    // Valida datos
    public function getValidar($campo, $valor, $accion, $id)
    {
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_categoria, categoria FROM categorias WHERE $campo = '$valor'";
        } else {
            $sql = "SELECT id_categoria, categoria FROM categorias WHERE $campo = '$valor' AND id_categoria != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id)
    {
        $sql = "UPDATE categorias SET estado = ? WHERE id_categoria = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }


    // Obtener datos 
    public function obtener($id)
    {
        $sql = "SELECT id_categoria, categoria FROM categorias WHERE id_categoria = $id";
        $data = $this->consultar($sql);
        return $data;
    }


    // Actualizar usuario
    public function actualizarCategoria($categoria, $id_categoria)
    {
        $sql = "UPDATE categorias SET categoria = ? WHERE id_categoria = ?";
        $array = array($categoria, $id_categoria);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id)
    {
        $sql = "UPDATE categorias SET estado = ? WHERE id_categoria = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }
}