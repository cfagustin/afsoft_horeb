<?php


// Heredar de la clase Controller

use FontLib\Table\Type\head;

class Usuarios extends Controller
{
    private $id_usuario;

    // Se ejecuta al inicio de cada clase declarada
    public function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
        // Iniciar la sesion
        session_start();
        // URLS PRIVADAS: Nos redirecciona al login
        if (empty($_SESSION['id_usuario'])) {
            header('Location: ' . BASE_URL);
            exit;
        }
        $this->id_usuario = $_SESSION['id_usuario'];
    }


    public function index()
    {
        // validar el acceso a esta ruta 
        if ($_SESSION['rol'] == 2) {
            header('Location: ' . BASE_URL . 'admin/permisos');
            exit;
        }
        // Agregar titulo en la pestaña de la pagina
        $data['title'] = 'Usuarios';
        $data['script'] = 'usuarios.js';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // usuarios :  ruta
        // index  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('usuarios', 'index', $data);
    }


    // Listar usuarios
    public function listar()
    {
        // De la instancia model llamamos a la funcion para obtener todos los usuarios activos
        $data = $this->model->getUsuarios(1);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            // Valida el tipo de rol asigno por cada usuarios obtenido
            if ($data[$i]['rol'] == 1) {
                $data[$i]['rol'] = '<span class="badge bg-success">ADMINISTRADOR</span>';
            } else {
                $data[$i]['rol'] = '<span class="badge bg-info">VENDEDOR</span>';
            }
            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                        <button class="btn btn-danger" type="button" onclick="eliminarUsuario(' . $data[$i]['id_usuario'] . ')"><i class="fas fa-times"></i></button>
                                        <button class="btn btn-info" type="button" onclick="obtenerUsuario(' . $data[$i]['id_usuario'] . ')"><i class="fas fa-edit"></i></button>
                                    </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Registrar usuarios
    public function registrar()
    {
        // valida si es metodo POST
        if (isset($_POST)) {
            // Valida que los campos del formulario no estan vacios (validacion desde el servidor)
            if (empty($_POST['nombres'])) {
                $res =  array('msg' => 'LOS NOMBRES SON REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['apellidos'])) {
                $res =  array('msg' => 'LOS APELLIDOS SON REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['telefono'])) {
                $res =  array('msg' => 'EL TELEFONO ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['correo'])) {
                $res =  array('msg' => 'EL CORREO ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['direccion'])) {
                $res =  array('msg' => 'LA DIRECCION ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['clave'])) {
                $res =  array('msg' => 'LA CONTRASEÑA ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['rol'])) {
                $res =  array('msg' => 'EL ROL ES REQUERIDO*', 'type' => 'error');
            } else {
                // Obtener campos del formulario
                $nombres = strClean($_POST['nombres']);
                $apellidos = strClean($_POST['apellidos']);
                $telefono = strClean($_POST['telefono']);
                $correo = strClean($_POST['correo']);
                $direccion = strClean($_POST['direccion']);
                $clave = strClean($_POST['clave']);
                $rol = strClean($_POST['rol']);
                // Obtener el id del input de tipo hidden
                $idUser = strClean($_POST['id']);

                // REGISTRAR USUARIO
                // Si el id del input tipo hidden esta vacio, es decir se registra el usuario
                if ($idUser == '') {
                    // password_hash :  Crear un hash (contraseña encriptada)
                    $hash = password_hash($clave, PASSWORD_DEFAULT);
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaCorreo = $this->model->getValidar('correo', $correo, 'registrar', 0);
                    if (empty($verificaCorreo)) {
                        // valida si ya existen los datos en la bd (telefono)
                        $verificaTelefono = $this->model->getValidar('telefono', $telefono, 'registrar', 0);
                        if (empty($verificaTelefono)) {
                            // Registra el usuario
                            $data = $this->model->registrarUsuario($nombres, $apellidos, $telefono, $correo, $direccion, $hash, $rol);
                            if ($data > 0) {
                                $res = array('msg' => 'USUARIO REGISTRADO', 'type' => 'success');
                            } else {
                                $res = array('msg' => 'ERROR AL REGISTRAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL TELEFONO DEBE SER UNICO', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'EL CORREO DEBE SER UNICO', 'type' => 'warning');
                    }
                    // ACTUALIZAR USUARIO
                } else {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaCorreo = $this->model->getValidar('correo', $correo, 'modificar', $idUser);
                    if (empty($verificaCorreo)) {
                        // valida si ya existen los datos en la bd (telefono)
                        $verificaTelefono = $this->model->getValidar('telefono', $telefono, 'modificar', $idUser);
                        if (empty($verificaTelefono)) {
                            // Actualiza el usuario
                            $data = $this->model->actualizarUsuario($nombres, $apellidos, $telefono, $correo, $direccion, $rol, $idUser);
                            if ($data > 0) {
                                $res = array('msg' => 'USUARIO ACTUALIZADO', 'type' => 'success');
                            } else {
                                $res = array('msg' => 'ERROR AL ACTUALIZAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL TELEFONO DEBE SER UNICO', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'EL CORREO DEBE SER UNICO', 'type' => 'warning');
                    }
                }
            }
        } else {
            $res =  array('msg' => 'ERROR DESCONOCIDO');
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Eliminar usuario
    public function eliminar($id)
    {
        if (isset($_GET)) {
            if (is_numeric($id)) {
                $data = $this->model->eliminar(0, $id);
                if ($data == 1) {
                    $res = array('msg' =>   'USUARIO ESTA DE BAJA', 'type' => 'success');
                } else {
                    $res = array('msg' => 'ERROR AL ELIMINAR REGISTRO', 'type' => 'error');
                }
            } else {
                $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
            }
        } else {
            $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Editar usuario
    public function obtener($id)
    {
        $data = $this->model->obtener($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Vista usuarios inactivos
    public function inactivos()
    {
        // Agregar titulo en la pestaña de la pagina
        $data['title'] = 'Usuarios Inactivos';
        $data['script'] = 'usuariosInactivos.js';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // usuarios :  ruta
        // index  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('usuarios', 'inactivos', $data);
    }

    // Listar usuarios
    public function listarInactivos()
    {
        // De la instancia model llamamos a la funcion para obtener todos los usuarios activos
        $data = $this->model->getUsuarios(0);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            // Valida el tipo de rol asigno por cada usuarios obtenido
            if ($data[$i]['rol'] == 1) {
                $data[$i]['rol'] = '<span class="badge bg-success">ADMINISTRADOR</span>';
            } else {
                $data[$i]['rol'] = '<span class="badge bg-info">VENDEDOR</span>';
            }
            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                        <button class="btn btn-danger" type="button" onclick="restaurarUsuario(' . $data[$i]['id_usuario'] . ')"><i class="fa-solid fa-user-check"></i></button>
                                    </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }


    // Restaurar usuario
    public function Restaurar($id)
    {
        if (isset($_GET)) {
            if (is_numeric($id)) {
                $data = $this->model->restaurar(1, $id);
                if ($data == 1) {
                    $res = array('msg' =>   'USUARIO DE ALTA', 'type' => 'success');
                } else {
                    $res = array('msg' => 'ERROR AL RESTAURAR', 'type' => 'error');
                }
            } else {
                $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
            }
        } else {
            $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }


    // perfil
    public function perfil()
    {
        $data['title'] = 'Datos del usuario';
        $data['script'] = 'perfil.js';
        $data['usuario'] = $this->model->obtener($this->id_usuario);
        $this->instanciaViews->getViews('usuarios', 'perfil', $data);
    }


    // modificar datos del perfil
    public function modificarDatos()
    {
        // obtener los name del formulario
        $nombre = strClean($_POST['nombrePerfil']);
        $apellido = strClean($_POST['apellidoPerfil']);
        $correo = strClean($_POST['correoPerfil']);
        $telefono = strClean($_POST['telefonoPerfil']);
        $direccion = strClean($_POST['direccionPerfil']);
        $perfil = strClean($_POST['perfil']);
        $claveActual = strClean($_POST['claveActualPerfil']);
        $claveNueva = strClean($_POST['claveNuevaPerfil']);
        /*
        $foto = $_FILES['fotoPerfil'];
        $nombreFoto = $foto['name'];
        $tmp = $foto['tmp_name'];
        $verificarPerfil = $this->model->obtener($this->id_usuario);
        $destino = $verificarPerfil['perfil'];

        if (!empty($nombreFoto)) {
            if(file_exists($destino)){
                unlink($destino);
            }
            $perfil =  date('YmdHis') . $correo . '.jpg';
            $destino =  'assets/images/perfil/' . $perfil;
        }
*/

        if (empty($nombre)) {
            $res =  array('msg' => 'LOS NOMBRES SON REQUERIDO*', 'type' => 'warning');
        } else if (empty($apellido)) {
            $res =  array('msg' => 'LOS APELLIDOS SON REQUERIDO*', 'type' => 'warning');
        } else if (empty($correo)) {
            $res =  array('msg' => 'EL TELEFONO ES REQUERIDO*', 'type' => 'warning');
        } else if (empty($telefono)) {
            $res =  array('msg' => 'EL CORREO ES REQUERIDO*', 'type' => 'warning');
        } else if (empty($direccion)) {
            $res =  array('msg' => 'LA DIRECCION ES REQUERIDO*', 'type' => 'warning');
        } else if (empty($perfil)) {
            $res =  array('msg' => 'EL PERFIL ES REQUERIDO*', 'type' => 'warning');
        } else {
            $verificarClave = $this->model->obtener($this->id_usuario);
            if (empty($claveNueva)) {
                $hash = $verificarClave['clave'];
                // Valida si ya existen los datos en la bd (correo)
                $verificaCorreo = $this->model->getValidar('correo', $correo, 'actualizar', $this->id_usuario);
                if (empty($verificaCorreo)) {
                    // valida si ya existen los datos en la bd (telefono)
                    $verificaTelefono = $this->model->getValidar('telefono', $telefono, 'actualizar', $this->id_usuario);
                    if (empty($verificaTelefono)) {
                        $data = $this->model->modelModificarDatos($nombre, $apellido, $correo, $telefono, $direccion, $hash, $perfil, $this->id_usuario);

                        if ($data == 1) {
                            /*
                            if (!empty($nombreFoto)) {
                                move_uploaded_file($tmp, $destino);
                            }
                            */
                            $res =  array('msg' => 'DATOS MODIFICADOS', 'type' => 'success', 'clave' => true);
                        } else {
                            $res =  array('msg' => 'ERROR AL MODIFICAR', 'type' => 'error');
                        }
                    } else {
                        $res =  array('msg' => 'EL TELEFONO DEBE SER UNICO', 'type' => 'warning');
                    }
                } else {
                    $res =  array('msg' => 'EL CORREO DEBE SER UNICO', 'type' => 'warning');
                }
            } else {
                if (password_verify($claveActual, $verificarClave['clave'])) {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaCorreo = $this->model->getValidar('correo', $correo, 'actualizar', $this->id_usuario);
                    if (empty($verificaCorreo)) {
                        // valida si ya existen los datos en la bd (telefono)
                        $verificaTelefono = $this->model->getValidar('telefono', $telefono, 'actualizar', $this->id_usuario);
                        if (empty($verificaTelefono)) {
                            $hash = password_hash($claveNueva, PASSWORD_DEFAULT);
                            $data = $this->model->modelModificarDatos($nombre, $apellido, $correo, $telefono, $direccion, $hash, $perfil, $this->id_usuario);

                            if ($data == 1) {
                                /*
                                if (!empty($nombreFoto)) {
                                    move_uploaded_file($tmp, $destino);
                                }*/
                                $res =  array('msg' => 'DATOS MODIFICADOS', 'type' => 'success', 'clave' => true);
                            } else {
                                $res =  array('msg' => 'ERROR AL MODIFICAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL TELEFONO DEBE SER UNICO', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'EL CORREO DEBE SER UNICO', 'type' => 'warning');
                    }
                } else {
                    $res =  array('msg' => 'CONTRASEÑA ACTUAL INCORRECTA ', 'type' => 'warning');
                }
            }
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function salir()
    {
        // registra Acceso LOGS
        $evento = 'Cerrar Sesion';
        $ip = $_SERVER['REMOTE_ADDR'];
        $detalle  = $_SERVER['HTTP_USER_AGENT'];
        $acceso = $this->model->registrarAcceso($evento, $ip, $detalle);
        if ($acceso > 0) {
            session_destroy();
            header('Location: ' . BASE_URL);
        }
    }


    public function permisos(){
        $data['title'] = 'Permisos';
        $this->instanciaViews->getViews('admin', 'permisos', $data);
    }
}
