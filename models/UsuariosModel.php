<?php
class UsuariosModel extends Query{

    public function __construct(){
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
    }

    // Obtener todos los usuarios activos
    public function getUsuarios($estado){
        $sql  ="SELECT 
                id_usuario,
                CONCAT(nombres, ' ', apellidos) as nombre_completo,
                correo,
                telefono,
                direccion,
                rol
                FROM usuarios
                WHERE estado = $estado";
        
        return $this->consultarTodos($sql);
    }

    // Registrar usuario
    public function registrarUsuario($nombres, $apellidos, $telefono, $correo, $direccion, $clave, $rol){
        $sql = "INSERT INTO usuarios(nombres, apellidos, telefono, correo, direccion, clave, rol)
                VALUES (?,?,?,?,?,?,?)";

        $array = array($nombres, $apellidos, $telefono, $correo, $direccion, $clave, $rol);
        $data = $this->insertar($sql, $array);
        return $data;
    }

    // Valida datos
    public function getValidar($campo, $valor, $accion, $id){
        if ($accion == 'registrar' && $id == 0) {
            $sql = "SELECT id_usuario, correo, telefono FROM usuarios WHERE $campo = '$valor'";   
        } else {
            $sql = "SELECT id_usuario, correo, telefono FROM usuarios WHERE $campo = '$valor' AND id_usuario != $id";
        }
        $data = $this->consultar($sql);
        return $data;
    }

    // Eliminar usuario
    public function eliminar($estado, $id){
        $sql = "UPDATE usuarios SET estado = ? WHERE id_usuario = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }

    // Obtener datos 
    public function obtener($id){
        $sql = "SELECT id_usuario, nombres, apellidos, correo, telefono, direccion, perfil, fecha, clave, rol FROM usuarios WHERE id_usuario = $id";
        $data = $this->consultar($sql);
        return $data;
    }

    // Actualizar usuario
    public function actualizarUsuario($nombres, $apellidos, $telefono, $correo, $direccion, $rol, $idUsuario){
        $sql = "UPDATE usuarios SET nombres = ?, apellidos = ? , telefono = ?, correo = ?, direccion = ?, rol = ? WHERE id_usuario = ?";
        $array = array($nombres, $apellidos, $telefono, $correo, $direccion, $rol, $idUsuario);
        $data = $this->actualizar($sql, $array);
        return $data;
    }


    // Restaurar usuario
    public function restaurar($estado, $id){
        $sql = "UPDATE usuarios SET estado = ? WHERE id_usuario = ?";
        $array = array($estado, $id);
        return $this->actualizar($sql, $array);
    }

    // 
    public function modelModificarDatos($nombres, $apellidos, $correo, $telefono, $direccion, $clave, $perfil, $idUsuario){
        $sql = "UPDATE usuarios SET nombres = ?, apellidos = ? , telefono = ?, correo = ?, direccion = ?, clave = ?, perfil = ? WHERE id_usuario = ?";
        $array = array($nombres, $apellidos, $telefono, $correo, $direccion, $clave, $perfil, $idUsuario);
        $data = $this->actualizar($sql, $array);
        return $data;
    }

     // registra Acceso LOGS
    public function registrarAcceso($evento, $ip, $detalle) {
        $sql = "INSERT INTO acceso (evento, ip, detalle) VALUES(?, ?, ?)";
        $array = array($evento, $ip, $detalle);
        return $this->insertar($sql, $array);
    }
}
?>