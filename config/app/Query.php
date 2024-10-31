<?php
class Query extends Conexion{

    private $pdo, $con;

    public function __construct(){
        // Crear instancia de la clase Conexion
        $this->pdo = new Conexion();
        // Asignamos la conexion a la variable con
        $this->con = $this->pdo->conectar();
    }

    // funcion obtener un registro
    public function consultar($sql){
        // Preparar consulta
        $result = $this->con->prepare($sql);
        // Ejecutar consulta
        $result->execute();
        // Obtener los registros
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data;
    }


    // Funcion obtener varios registros
    public function consultarTodos($sql){
        // Preparar consulta
        $result = $this->con->prepare($sql);
        // Ejecutar consulta
        $result->execute();
        // Obtener los registros
        $data = $result->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    // Funcion insertar registro
    public function insertar($sql, $array){
        // Preparar consulta
        $result = $this->con->prepare($sql);
        // Ejecutar consulta
        $data = $result->execute($array);
        //
        if($data){
            $res = $this->con->lastInsertId();
        }else{
            $res = 0;
        }
        return $res;
    }

     // Funcion actualizar registro
     public function actualizar($sql, $array){
        // Preparar consulta
        $result = $this->con->prepare($sql);
        // Ejecutar consulta
        $data = $result->execute($array);
        //
        if($data){
            $res = 1;
        }else{
            $res = 0;
        }
        return $res;
    }

}
?>