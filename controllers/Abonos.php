<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

class Abonos extends Controller
{


    function __construct()
    {
        parent::__construct();
        // Iniciar la sesion
        session_start();
        // URLS PRIVADAS: Nos redirecciona al login
        if(empty($_SESSION['id_usuario'])){
            header('Location: ' . BASE_URL);
        }
    }

    // Funcion index
    function index()
    {
        // 
        $data['title'] = 'Abonos';
        //
        $data['script'] = 'abonos.js';
        // A traves de la instancia creada, llamamos a la vista
        $this->instanciaViews->getViews('abonos', 'index', $data);
    }


    // Listar Abono
    public function listar()
    {
        // De la instancia model llamamos a la funcion para obtener todos los usuarios activos
        $data = $this->model->getVales(1);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            //
            $credito = $this->model->getVale($data[$i]['id_vale']);
            // Calcular el abono
            $abono = $this->model->getAbono($data[$i]['id_vale']);
            $abonado = ($abono['total'] == null) ? 0 : $abono['total'];

            $restante =  $data[$i]['monto'] - $abonado;
            // Validar que el restante sea cero y que el estado del credito se igual a 1 es decir activo
            if ($restante < 1 && $credito['estado'] == 1) {
                $this->model->actualizarEstadoVale(0, $data[$i]['id_vale']);
            }

            if ($data[$i]['estado'] == 0) {
                $data[$i]['estado'] = '<span class="badge bg-info">PAGADO</span>';
            }
            if ($data[$i]['estado'] == 1) {
                $data[$i]['estado'] = '<span class="badge bg-success">PENDIENTE</span>';
            }
            if ($data[$i]['estado'] == 2) {
                $data[$i]['estado'] = '<span class="badge bg-danger">ANULADO</span>';
            }
            $data[$i]['monto'] = number_format($data[$i]['monto'], 2);
            $data[$i]['abonado'] = number_format($abonado, 2);
            $data[$i]['restante'] = number_format($restante, 2);

            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<a class="btn btn-dark" href="' . BASE_URL . 'abonos/reporte/' . $data[$i]['id_vale'] . '" target="_blank"><i class="fas fa-file-pdf"></i></a>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }



    public function listarAbonos()
    {
        $data = $this->model->getHistorialAbonos();

        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['vale'] = 'N°: ' . $data[$i]['id_vale'];
        }
        echo json_encode($data);
        die();
    }


    // Buscar por npmbre de producto (Compras)
    public function buscarPorNombre()
    {
        $array = array();
        $valor = strClean($_GET['term']); // limpiar caracteres especiales
        $data = $this->model->buscarPorNombre($valor);
        foreach ($data as $row) {
            // Calcular el abono
            $resultAbono = $this->model->getAbono($row['id_vale']);
            $abonado = ($resultAbono['total'] == null) ? 0 : $resultAbono['total'];
            // Calcular restante
            $restante =  $row['monto'] - $abonado;

            $result['monto'] = $row['monto'];
            $result['abonado'] = $abonado;
            $result['restante'] = $restante;
            $result['fecha'] = $row['fecha'];
            $result['id_vale'] = $row['id_vale'];
            $result['label'] = $row['nombre']."  #Reserva:".$row['serie']."  FECHA:".$row['fecha'];
            $result['telefono'] = $row['telefono'];
            $result['direccion'] = $row['direccion'];
            array_push($array, $result);
        }
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
        die();
    }


    // registrar abono
    public function registrarAbono()
    {
        // Recuperar los datos
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        if (!empty($datos)) {
            $idVale = strClean($datos['idVale']);
            $abonar = strClean($datos['abonado']);
            $restante = strClean($datos['restante']);

            $data = $this->model->registrarAbonos($abonar, $idVale);
            if ($data > 0) {
                $res = array('msg' => 'ABONO REGISTRADO', 'type' => 'success');
            } else {
                $res = array('msg' => 'ERROR AL REGISTRAR ABONO', 'type' => 'error');
            }
        } else {
            $res = array('msg' => 'TODOS LOS CAMPOS SON REQUERIDOS', 'type' => 'warning');
        }
        echo json_encode($res); // retornamos la respuesta
        die(); // finalizamos el proceso
    }


    // Funcion Reporte
    public function reporte($idVale)
    {
        ob_start();
        // Titulo
        $data['title'] = 'ABONO';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de credito
        $data['vale'] = $this->model->getVale($idVale);
        // Llamar a la funcion para obtener informacion de abono
        $data['abono'] = $this->model->getAbonosCLiente($idVale);

        // Validacion cuando ingresan otro numero de venta
        if (empty($data['vale'])) {
            echo 'Pagina no encontrada';
            exit;
        }
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('abonos', 'factura', $data);
        // La vista la guardamos en memoria
        $html = ob_get_clean();


        // instantiate and use the dompdf class
        $dompdf = new Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isJavascriptEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);

        /*
        if($tipo == 'ticket'){
             // Tamaño del pdf (Ticket)
            $dompdf->setPaper(array(0,0,222,841), 'portrait');
        }else{
            // Tamaño del pdf
            $dompdf->setPaper('A4', 'vertical');
        }
        */

        // Render the HTML as PDF
        $dompdf->render();
        // Nombre reporte
        $dompdf->stream('ticket.pdf', array('Attachment' => false));
    }

}
