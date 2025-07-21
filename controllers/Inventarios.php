<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;

class Inventarios extends Controller
{
    private $id_usuario;
    public function __construct()
    {
        parent::__construct();
        session_start();
        // URLS PRIVADAS: Nos redirecciona al login
        if(empty($_SESSION['id_usuario'])){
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
        $data['title'] = 'Inventarios';
        $data['script'] = 'inventarios.js';
        $this->instanciaViews->getViews('inventarios', 'index', $data);
    }

    public function listarMovimientos($datos)
    {
        if (empty($datos)) {
            $data = $this->model->getMovimientos($this->id_usuario);
        } else {
            $array = explode('-', $datos);
            $anio = $array[0];
            $mes = $array[1];
            $data = $this->model->getMovimientosMes($anio, $mes, $this->id_usuario);
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reporte($datos)
    {
        $data['empresa'] = $this->model->getEmpresa();
        if (empty($datos)) {
            $data['inventario'] = $this->model->getMovimientos($this->id_usuario);
        } else {
            $array = explode('-', $datos);
            $anio = $array[0];
            $mes = $array[1];
            $data['inventario'] = $this->model->getMovimientosMes($anio, $mes, $this->id_usuario);
        }

        ob_start();
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('inventarios', 'reporte', $data);
        // La vista la guardamos en memoria
        $html = ob_get_clean();


        // instantiate and use the dompdf class
        $dompdf = new Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isJavascriptEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'vertical');

        // Render the HTML as PDF
        $dompdf->render();
        // Nombre reporte
        $dompdf->stream('ticket.pdf', array('Attachment' => false));
    }

    // procesar ajuste
    public function procesarAjuste()
    {
        // Recuperar los datos del servidor
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
    
        if (empty($datos['idProducto'])){
            $res = array('msg' => 'EL PRODUCTO ES REQUERIDO', 'type' => 'warning');
        }else if (empty($datos['cantidad'])){
            $res = array('msg' => 'LA CANTIDAD ES REQUERIDO', 'type' => 'warning');
        }else{
            if(is_numeric($datos['idProducto']) && is_numeric($datos['cantidad'])){
                $idProducto = $datos['idProducto'];
                $cantidad = $datos['cantidad'];
                $producto = $this->model->getProducto($idProducto);
                // calcular la cantidad
                $nuevaCantidad = $producto['cantidad'] + $cantidad;
                $data = $this->model->procesarAjuste($nuevaCantidad, $idProducto);
                if ($data == 1){
                    $cantidadInventario = abs($cantidad); // ABC() convierte a entero la cantidad
                    $accion = ($cantidad > 0 ) ? 'ENTRADA' : 'SALIDA';
                    // registrar movimiento
                    $movimiento = 'Ajuste Inventario: '.$accion;
                    //$cantidad = -$producto['cantidad'];
                    $this->model->registrarMovimiento($movimiento, $accion, $cantidadInventario, $nuevaCantidad, $idProducto, $this->id_usuario);

                    $res = array('msg' => 'STOCK DEL PRODUCTO AJUSTADO', 'type' => 'success');
                }else{
                    $res = array('msg' => 'ERROR EN EL AJUSTE', 'type' => 'error');
                }
            }
        }
        echo json_encode($res);
        die();
    }


    //##########  KARDEX  ###########
    public function kardex($idProducto){

        $data['empresa'] = $this->model->getEmpresa();
        $data['kardex'] = $this->model->getkardex($idProducto, $this->id_usuario);

        for ($i=0; $i < count($data['kardex']); $i++) { 
            $data['kardex'][$i]['entrada'] = 0;
            $data['kardex'][$i]['salida'] = 0;
            if($data['kardex'][$i]['accion'] == 'SALIDA'){
                $data['kardex'][$i]['salida'] = $data['kardex'][$i]['cantidad'];
            }else{
                $data['kardex'][$i]['entrada'] = $data['kardex'][$i]['cantidad'];
            }
        }

        // REPORTE
        ob_start();
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('inventarios', 'kardex', $data);
        // La vista la guardamos en memoria
        $html = ob_get_clean();


        // instantiate and use the dompdf class
        $dompdf = new Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isJavascriptEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'vertical');

        // Render the HTML as PDF
        $dompdf->render();
        // Nombre reporte
        $dompdf->stream('ticket.pdf', array('Attachment' => false));
    }
}
