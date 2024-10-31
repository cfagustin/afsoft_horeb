<?php


// Heredar de la clase Controller
class Admin extends Controller
{

    // Se ejecuta al inicio de cada clase declarada
    public function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
        // Iniciar la sesion
        session_start();
    }


    public function index()
    {
        // Agregar titulo en la pestaña de la pagina
        $data['title'] = 'Panel Administrativo';
        // Asigna script 
        $data['script'] = 'index.js';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // admin :  ruta
        // home  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('admin', 'home', $data);
    }

    // Funcion de configuraciones
    public function configuracion()
    {
        // Agregar titulo en la pestaña de la pagina
        $data['title'] = 'Datos de la Empresa';
        // Asigna script 
        $data['script'] = 'configuracion.js';
        //
        $data['empresa'] = $this->model->getDatosConfiguracion();
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // admin :  ruta
        // home  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('admin', 'index', $data);
    }


    // Funcion modificar configuracion
    public function modificar()
    {

        //
        if (isset($_POST)) {
            // Obtener los input del formulario
            $nit_empresa = strClean($_POST['nit']);
            $nombre_empresa = strClean($_POST['nombre']);
            $telefono1 = strClean($_POST['telefono1']);
            $telefono2 = strClean($_POST['telefono2']);
            $correo = strClean($_POST['correo']);
            $direccion = strClean($_POST['direccion']);
            $mensaje = strClean($_POST['mensaje']);
            $impuesto = strClean($_POST['impuesto']);
            $id_configuracion = strClean($_POST['id']);

            // Valida campos del formulario lado servidor
            if (empty($nit_empresa)) {
                $res = array('msg' => 'EL NIT ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($nombre_empresa)) {
                $res = array('msg' => 'EL NOMBRE ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($telefono1)) {
                $res = array('msg' => 'EL TELEFONO1 ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($correo)) {
                $res = array('msg' => 'EL CORREO ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($direccion)) {
                $res = array('msg' => 'LA DIRECCION ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($mensaje)) {
                $res = array('msg' => 'EL MENSAJE ES REQUERIDO*', 'type' => 'warning');
            } else {
                $data = $this->model->actualizarConfiguracion($nit_empresa, $nombre_empresa, $telefono1, $telefono2, $correo, $direccion, $mensaje, $impuesto, $id_configuracion);
                if ($data == 1) {
                    $res = array('msg' => 'DATOS ACTUALIZADOS', 'type' => 'success');
                } else {
                    $res = array('msg' => 'ERROR AL ACTUALIZAR', 'type' => 'warning');
                }
            }
        } else {
            $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }
}
