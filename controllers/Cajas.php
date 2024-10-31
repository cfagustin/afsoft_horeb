<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

class Cajas extends Controller
{

    private $id_usuario;
    public function __construct()
    {
        parent::__construct();
        session_start();
        $this->id_usuario = $_SESSION['id_usuario'];
    }


    //
    public function index()
    {
        $data['script'] = 'cajas.js';
        $data['title'] = 'Movimientos Cajas';
        $data['caja'] = $this->model->getCaja($this->id_usuario);
        // llamada a la vista 
        $this->instanciaViews->getViews('cajas', 'index', $data);
    }

    // Abrir caja
    public function abrirCaja()
    {
        // Recuperar los datos del servidor
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);

        if (empty($datos['monto'])) {
            $res = array('msg' => 'EL MONTO ES REQUERIDO', 'type' => 'warning');
        } else {
            $verificar = $this->model->getCaja($this->id_usuario);
            if (empty($verificar)) {
                $fecha_apertura = date('Y-m-d');
                $monto = strClean($datos['monto']);
                $data = $this->model->abrirCaja($monto, $fecha_apertura, $this->id_usuario);
                if ($data > 0) {
                    $res = array('msg' => 'CAJA ABIERTA', 'type' => 'success');
                } else {
                    $res = array('msg' => 'ERROR AL ABRIR CAJA', 'type' => 'error');
                }
            } else {
                $res = array('msg' => 'LA CAJA YA ESTA ABIERTA', 'type' => 'warning');
            }
        }
        echo json_encode($res);
        die();
    }

    // Listar
    public function listar()
    {
        $data = $this->model->getCajas();

        echo json_encode($data);
        die();
    }

    // registrar gasto
    public function registrarGasto()
    {
        if (isset($_POST['monto']) && isset($_POST['descripcion'])) {
            if (empty($_POST['monto'])) {
                $res = array('msg' => 'EL MONTO ES REQUERIDO', 'type' => 'warning');
            } else if (empty($_POST['descripcion'])) {
                $res = array('msg' => 'LA DESCRIPCION ES REQUERIDO', 'type' => 'warning');
            } else {
                $monto = strClean($_POST['monto']);
                // obtener datos
                $verificaMonto = $this->getDatos();
                $ingresos = $verificaMonto['saldo'];
                if ($monto > $ingresos) {
                    $res = array('msg' => 'NO HAY DINERO EN LA CAJA', 'type' => 'error');
                } else {
                    $descripcion = strClean($_POST['descripcion']);
                    $foto = $_FILES['foto'];
                    $nombreFoto = $foto['name'];
                    $tmp = $foto['tmp_name'];
                    $destino = null;
                    // Si no existe
                    if (!empty($nombreFoto)) {
                        $fecha = date('YmdHis');
                        $destino = 'assets/images/gastos/' . $fecha . '.jpg';
                    }
                    $data = $this->model->registrarGasto($monto, $descripcion, $destino, $this->id_usuario);
                    if ($data > 0) {
                        if (!empty($nombreFoto)) {
                            move_uploaded_file($tmp, $destino);
                        }
                        $res = array('msg' => 'GASTO REGISTRADO', 'type' => 'success');
                    } else {
                        $res = array('msg' => 'ERROR AL REGISTRAR GASTO', 'type' => 'error');
                    }
                }
            }
        }
        echo json_encode($res);
        die();
    }

    // listar gastos
    public function listarGastos()
    {
        $data = $this->model->getGastos();
        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['foto'] = '<a href="' . BASE_URL . $data[$i]['foto'] . '" target="_blank"><img class="img-thumbnail" src="' . BASE_URL . $data[$i]['foto'] . '" width=200></a>';
        }
        echo json_encode($data);
        die();
    }

    // movimientos
    public function movimientos()
    {
        $data = $this->getDatos();
        $data['moneda'] = MONEDA;
        echo json_encode($data);
        die();
    }

    // DATOS
    public function getDatos()
    {
        // VENTAS
        $consultaVenta = $this->model->getVentas('total', $this->id_usuario);
        $ventas = ($consultaVenta['total'] != null) ? $consultaVenta['total'] : 0;

        //DESCUENTO
        $consultaDescuento = $this->model->getVentas('descuento', $this->id_usuario);
        $descuentos = ($consultaDescuento['total'] != null) ? $consultaDescuento['total'] : 0;

        // COMPRAS
        $consultaCompra = $this->model->getCompras($this->id_usuario);
        $compras = ($consultaCompra['total'] != null) ? $consultaCompra['total'] : 0;

        // RESERVACIONES
        $consultaReservacion = $this->model->getReservaciones($this->id_usuario);
        $reservaciones = ($consultaReservacion['total'] != null) ? $consultaReservacion['total'] : 0;

        // GASTOS
        $consultaGastos = $this->model->getTotalGastos($this->id_usuario);
        $gastos = ($consultaGastos['total'] != null) ? $consultaGastos['total'] : 0;

        // ABONOS
        $consultaAbonos = $this->model->getAbonos($this->id_usuario);
        $abonos = ($consultaAbonos['total'] != null) ? $consultaAbonos['total'] : 0;

        // MONTO INICIAL
        $montoInicial = $this->model->getCaja($this->id_usuario);

        // Egresos
        $data['egresos'] = number_format($compras + $gastos, 2, '.');
        // Ingresos
        $data['ingresos'] = number_format(($ventas + $reservaciones + $abonos) - $descuentos, 2, '.', '');
        // Monto Inicial
        $data['montoInicial'] = (!empty($montoInicial['monto_inicial'])) ? number_format($montoInicial['monto_inicial'], 2, '.', '') : 0;
        // Gastos
        $data['gastos'] = number_format($gastos, 2, '.', '');
        // Saldo
        $data['saldo'] = number_format(($data['ingresos'] + $data['montoInicial']) - $data['egresos'], 2, '.', '');

        $data['egresosDecimal'] = number_format($data['egresos'], 2);
        $data['ingresosDecimal'] = number_format($data['ingresos'], 2);
        $data['montoInicialDecimal'] = number_format($data['montoInicial'], 2);
        $data['gastosDecimal'] = number_format($data['gastos'], 2);
        $data['saldoDecimal'] = number_format($data['saldo'], 2);

        return $data;
    }

    // Funcion Reporte
    public function reporte()
    {
        ob_start();

        // Titulo
        $data['title'] = 'REPORTE';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de la venta
        $data['movimientos'] = $this->getDatos();

        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('cajas', 'reporte', $data);
        // La vista la guardamos en memoria
        $html = ob_get_clean();


        // instantiate and use the dompdf class
        $dompdf = new Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isJavascriptEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);

        // Tamaño del pdf
        $dompdf->setPaper('A4', 'vertical');
        
        // Render the HTML as PDF
        $dompdf->render();
        // Nombre reporte
        $dompdf->stream('ticket.pdf', array('Attachment' => false));
    }
}
