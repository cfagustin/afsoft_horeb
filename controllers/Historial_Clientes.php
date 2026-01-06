<?php

class Historial_Clientes extends Controller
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
        $data['title'] = 'Historial_Clientes';
        //
        $data['script'] = 'historial_clientes.js';
        // A traves de la instancia creada, llamamos a la funcion
        $this->instanciaViews->getViews('historial_clientes', 'index', $data);
    }


    // Listar usuarios
    public function listar()
    {
        // De la instancia model llamamos a la funcion para obtener todos los usuarios activos
        $data = $this->model->getClientesIncumplidos(1);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['estado'] == 1) {
                $data[$i]['estado'] = '<span class="badge bg-success">ACTIVO</span>';
            }

            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                         <button class="btn btn-danger" type="button" onclick="eliminarCliente(' . $data[$i]['id_cliente_incumplido'] . ')"><i class="fas fa-times"></i></button>
                                         <button class="btn btn-info" type="button" onclick="obtenerCliente(' . $data[$i]['id_cliente_incumplido'] . ')"><i class="fas fa-edit"></i></button>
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
           if(empty($_POST['nombre'])){
                $res =  array('msg' => 'NOMBRE ES REQUERIDO*', 'type' => 'warning');
            } else if(empty($_POST['telefono'])){
                $res =  array('msg' => 'TELEFONO ES REQUERIDO*', 'type' => 'warning');
            } else if(empty($_POST['direccion'])){
                $res =  array('msg' => 'DIRECCION ES REQUERIDO*', 'type' => 'warning');
            } else if(empty($_POST['id_tipo_incumplimiento'])){
                $res =  array('msg' => 'TIPO INCUMPLIMIENTO ES REQUERIDO*', 'type' => 'warning');
            } else {
                // Obtener campos del formulario
                $nombre = strClean($_POST['nombre']);
                 $nit = strClean($_POST['nit']);
                $dpi = strClean($_POST['dpi']);
                $telefono = strClean($_POST['telefono']);
                $direccion = strClean($_POST['direccion']);
                $tipo_incumplimiento = strClean($_POST['tipo_incumplimiento']);
                
                // Obtener el id del input de tipo hidden
                $id = strClean($_POST['id']);

                // REGISTRAR PROVEEDOR
                // Si el id del input tipo hidden esta vacio, es decir se registra el usuario
                if ($id == '') {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaNit = $this->model->getValidar('nit', $nit, 'registrar', 0);
                    if (empty($verificaNit)) {
                        // Registra el usuario
                        $data = $this->model->registrarCliente($nombre, $nit, $dpi, $telefono, $direccion, $tipo_incumplimiento, 1);
                        if ($data > 0) {
                            $res = array('msg' => 'CLIENTE INCUMPLIDO REGISTRADO', 'type' => 'success');
                        } else {
                            $res = array('msg' => 'ERROR AL REGISTRAR', 'type' => 'error');
                        }
                    } else {
                        $res =  array('msg' => 'EL NIT DEBE SER UNICO', 'type' => 'warning');
                    }
                    // ACTUALIZAR USUARIO
                } else {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaNit = $this->model->getValidar('nit', $nit, 'actualizar', $id);
                    if (empty($verificaNit)) {
                        // Actualiza el usuario
                        $data = $this->model->actualizarCliente($nombre, $nit, $dpi, $telefono, $direccion, $tipo_incumplimiento, $id);
                        if ($data > 0) {
                            $res = array('msg' => 'CLIENTE INCUMPLIDO ACTUALIZADO', 'type' => 'success');
                        } else {
                            $res = array('msg' => 'ERROR AL ACTUALIZAR', 'type' => 'error');
                        }
                    } else {
                        $res =  array('msg' => 'EL NIT DEBE SER UNICO', 'type' => 'warning');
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
                    $res = array('msg' =>   'CLIENTE ESTA DE BAJA', 'type' => 'success');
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
        $data['title'] = 'Clientes Inactivos';
        $data['script'] = 'clientesInactivos.js';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // usuarios :  ruta
        // index  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('clientes', 'inactivos', $data);
    }


    // Listar usuarios
    public function listarInactivos()
    {
        // De la instancia model llamamos a la funcion para obtener todos las medidas inactivas
        $data = $this->model->getClientes(0);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            //if ($data[$i]['estado'] == 0){
            $data[$i]['estado'] = '<span class="badge bg-danger">INACTIVO</span>';
            //}
            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                          <button class="btn btn-danger" type="button" onclick="restaurarCliente(' . $data[$i]['id_cliente'] . ')"><i class="fa-solid fa-user-check"></i></button>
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
                    $res = array('msg' =>   'CLIENTE DE ALTA', 'type' => 'success');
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

    // buscar clientes por nombre
    // Buscar por nombre de producto (Ventas)
    public function buscarPorNombre()
    {
        $array = array();
        $valor = strClean($_GET['term']);
        $data = $this->model->buscarPorNombre($valor);
        foreach ($data as $row) {
            $result['id_cliente'] = $row['id_cliente'];
            $result['nit'] =$row['nit'];
            $result['direccion'] = $row['direccion'];
            $result['label'] = $row['nombre'];
            array_push($array, $result);
        }
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
    }
}