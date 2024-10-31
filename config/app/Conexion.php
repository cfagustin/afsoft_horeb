<?php

class Conexion{

    //
    private $conn;
    public function __construct(){
        //
        $pdo = "mysql:host=".HOST.";dbname=".DBNAME.";".CHARSET;
        try{
            $this->conn = new PDO($pdo, USER, PASS);
            // Captura de Exepciones
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            echo "Error en la conexion: ".$e->getMessage();
        }
    }

    public function conectar(){
        return $this->conn;
    }
}
?>