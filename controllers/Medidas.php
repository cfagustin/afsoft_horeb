<?php

class Medidas extends Controller
{
    function __construct()
    {
        parent::__construct();
        // Iniciar la sesion
        session_start();
        // URLS PRIVADAS: Nos redirecciona al login
        if(empty($_SESSION['id_usuario'])){
            header('Location: ' . BASE_URL);
            exit;
        }
    }

    // Funcion index
    function index()
    {
        // 
        $data['title'] = 'Medidas';
        //
        $data['script'] = 'medidas.js';
        // A traves de la instancia creada, llamamos a la funcion
        $this->instanciaViews->getViews('medidas', 'index', $data);
    }


    // Listar usuarios
    public function listar()
    {
        // De la instancia model llamamos a la funcion para obtener todos los usuarios activos
        $data = $this->model->getMedidas(1);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['estado'] == 1) {
                $data[$i]['estado'] = '<span class="badge bg-success">ACTIVO</span>';
            }

            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                         <button class="btn btn-danger" type="button" onclick="eliminarMedida(' . $data[$i]['id_medida'] . ')"><i class="fas fa-times"></i></button>
                                         <button class="btn btn-info" type="button" onclick="obtenerMedida(' . $data[$i]['id_medida'] . ')"><i class="fas fa-edit"></i></button>
                                     </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }


    // Registrar medidas
    public function registrar()
    {
        // valida si es metodo POST
        if (isset($_POST)) {
            // Valida que los campos del formulario no estan vacios (validacion desde el servidor)
            if (empty($_POST['medida'])) {
                $res =  array('msg' => 'LAS MEDIDAS SON REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['nombre'])) {
                $res =  array('msg' => 'LOS NOMBRES MEDIDAS SON REQUERIDO*', 'type' => 'warning');
            } else {
                // Obtener campos del formulario
                $medida = strClean($_POST['medida']);
                $nombre = strClean($_POST['nombre']);
                // Obtener el id del input de tipo hidden
                $id = strClean($_POST['id']);

                // REGISTRAR USUARIO
                // Si el id del input tipo hidden esta vacio, es decir se registra el usuario
                if ($id == '') {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaMedida = $this->model->getValidar('medida', $medida, 'registrar', 0);
                    if (empty($verificaMedida)) {
                        // valida si ya existen los datos en la bd (telefono)
                        $verificaNombre = $this->model->getValidar('nombre_corto', $nombre, 'registrar', 0);
                        if (empty($verificaNombre)) {
                            // Registra el usuario
                            $data = $this->model->registrarMedida($medida, $nombre, 1);
                            if ($data > 0) {
                                $res = array('msg' => 'MEDIDA REGISTRADO', 'type' => 'success');
                            } else {
                                $res = array('msg' => 'ERROR AL REGISTRAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL NOMBRE CORTO DEBE SER UNICO', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'LA MEDIDA DEBE SER UNICO', 'type' => 'warning');
                    }
                    // ACTUALIZAR USUARIO
                } else {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaMedida = $this->model->getValidar('medida', $medida, 'actualizar', $id);
                    if (empty($verificaMedida)) {
                        // valida si ya existen los datos en la bd (telefono)
                        $verificaNombre = $this->model->getValidar('nombre_corto', $nombre, 'actualizar', $id);
                        if (empty($verificaNombre)) {
                            // Actualiza el usuario
                            $data = $this->model->actualizarMedida($medida, $nombre, $id);
                            if ($data > 0) {
                                $res = array('msg' => 'MEDIDA ACTUALIZADO', 'type' => 'success');
                            } else {
                                $res = array('msg' => 'ERROR AL ACTUALIZAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL NOMBRE CORTO DEBE SER UNICO**', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'LA MEDIDA DEBE SER UNICO', 'type' => 'warning');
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
                    $res = array('msg' =>   'MEDIDA ESTA DE BAJA', 'type' => 'success');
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
        $data['title'] = 'Medidas Inactivos';
        $data['script'] = 'medidasInactivos.js';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // usuarios :  ruta
        // index  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('medidas', 'inactivos', $data);
    }


    // Listar usuarios
    public function listarInactivos()
    {
        // De la instancia model llamamos a la funcion para obtener todos las medidas inactivas
        $data = $this->model->getMedidas(0);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            //if ($data[$i]['estado'] == 0){
            $data[$i]['estado'] = '<span class="badge bg-danger">INACTIVO</span>';
            //}
            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                          <button class="btn btn-danger" type="button" onclick="restaurarMedida(' . $data[$i]['id_medida'] . ')"><i class="fa-solid fa-user-check"></i></button>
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
                    $res = array('msg' =>   'MEDIDA DE ALTA', 'type' => 'success');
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
}
