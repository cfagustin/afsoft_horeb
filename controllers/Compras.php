<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;


class Compras extends Controller
{
    private $idUsuario, $caja;
    public function __construct()
    {
        parent::__construct();
        // requerir el archivo
        require_once 'controllers/Cajas.php';
        //crear instancia
        $this->caja = new Cajas();
         // URLS PRIVADAS: Nos redirecciona al login
        if(empty($_SESSION['id_usuario'])){
            header('Location: ' . BASE_URL);
            exit;
        }
        $this->idUsuario = $_SESSION['id_usuario'];
    }

    public function index()
    {
        $data['title'] = 'Compras';
        $data['script'] = 'compras.js';
        $data['busqueda'] = 'busqueda.js';
        $data['carrito'] = 'posCompra';
        $this->instanciaViews->getViews('compras', 'index', $data);
    }


    // registrar compra
    public function registrarCompra()
    {
        // Recuperar los datos del servidor
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $array['producto'] = array();
        $total = 0;
        if (!empty($datos['productos'])) {
            // Generar serie
            $serie = $datos['serie'];
            $numeroSerie = $this->generateSerie($serie, 1, 6);

            $serieFinal = $numeroSerie[0];

            $fecha = date('Y-m-d');
            $hora = date('H:i:s');
            $idProveedor = $datos['idProveedor'];

            // validar datos del proveedor y serie
            if (empty($idProveedor)) {
                $res = array('msg' => 'DATOS PROVEEDOR REQUERIDO', 'type' => 'warning');
            } else if (empty($serie)) {
                $res = array('msg' => 'LA SERIE ES REQUERIDO', 'type' => 'warning');
            } else {
                //
                $saldo = $this->caja->getDatos();
                foreach ($datos['productos'] as $producto) {
                    $result = $this->model->getProducto($producto['id']);
                    $data['id'] = $result['id_producto'];
                    $data['nombre'] = $result['descripcion'];
                    $data['precio'] = $result['precio_compra'];
                    $data['cantidad'] = $producto['cantidad'];
                    $subtotal = $result['precio_compra'] * $producto['cantidad'];
                    array_push($array['producto'], $data);
                    $total += $subtotal;
                }

                // Validamos el saldo de la caja con el total que estamos comprando
                if ($saldo['saldo'] >= $total) {
                    $datosProductos = json_encode($array['producto']);
                    $compraID = $this->model->registrarCompra($datosProductos, $total, $fecha, $hora, $serieFinal, $idProveedor, $this->idUsuario);
                    if ($compraID > 0) {
                        // Registrar movimiento
                        foreach ($datos['productos'] as $producto) {
                            $result = $this->model->getProducto($producto['id']);

                            //Actualizar stock
                            $cantidadNueva = $result['cantidad'] + $producto['cantidad'];
                            // Llamamos funcion en el modelo
                            $this->model->actualizaStock($cantidadNueva, $result['id_producto']);
                            //
                            $movimiento = 'Compra N°:' . $compraID;
                            $this->model->registrarMovimiento($movimiento, 'ENTRADA', $producto['cantidad'], $cantidadNueva, $producto['id'], $this->idUsuario);
                        }
                        $res = array('msg' => 'COMPRA GENERADA', 'type' => 'success', 'compraID' => $compraID);
                    } else {
                        $res = array('msg' => 'ERROR AL GENERADA LA COMPRA', 'type' => 'error');
                    }
                }else{
                    $res = array('msg' => 'SALDO DE CAJA DISPONIBLE: '.MONEDA.$saldo['saldo'], 'type'=>'warning');
                }
            }
        } else {
            $res = array('msg' => 'COMPRA VACIA', 'type' => 'warning');
        }
        echo json_encode($res);
        die();
    }


    // Generar automaticamente el numero de serie
    public function generateSerie($start, $count, $digits)
    {
        $result = array();
        for ($n = $start; $n < $start + $count; $n++) {
            $result[] = str_pad($n, $digits, "0", STR_PAD_LEFT);
        }
        return $result;
    }


    // Listar datos a la tabla Historial
    public function listarHistorial()
    {
        $data = $this->model->getHistorialCompras();
        for ($i = 0; $i < count($data); $i++) {
            // Validar si las compras no estan anuladas 
            if ($data[$i]['estado'] == 1) {
                $data[$i]['acciones'] = '<div>
                                        <a class="btn btn-warning" href="#" onclick="anularCompra(' . $data[$i]['id_compra'] . ')"><i class="fas fa-trash"></i></a>
                                        <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_compra'] . ')"><i class="fas fa-file-pdf"></i></a>
                                    </div>';
            } else {
                $data[$i]['acciones'] = '<div>
                                        <span class="badge bg-danger">Anulada</span> 
                                        <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_compra'] . ')"><i class="fas fa-file-pdf"></i></a>
                                    </div>';
            }
        }
        echo json_encode($data);
        die();
    }


    //Anular compra
    public function anular($idCompra)
    {
        // Si existe el id compra
        if (isset($_GET) && is_numeric($idCompra)) {
            $data = $this->model->anular($idCompra);
            if ($data == 1) {
                //Actualizar stock una vez anulada la compra
                // Obtenemos todo los datos de la compra
                $resultCompra = $this->model->getCompra($idCompra);
                // Obtenemos el array de la compra
                $compraProducto = json_decode($resultCompra['productos'], true);
                foreach ($compraProducto as $producto) {
                    // Obtenemos todos los productos de la compra
                    $result = $this->model->getProducto($producto['id']);
                    //Actualizar stock
                    $cantidadNueva = $result['cantidad'] - $producto['cantidad'];
                    // Llamamos funcion en el modelo
                    $this->model->actualizaStock($cantidadNueva, $producto['id']);

                    // Registrar de movimiento devolucion de compra
                    $movimiento = 'Devolucion Compra N°:' . $idCompra;
                    $this->model->registrarMovimiento($movimiento, 'SALIDA', $producto['cantidad'], $cantidadNueva, $producto['id'], $this->idUsuario);
                }

                $res = array('msg' => 'COMPRA ANULADA', 'type' => 'success');
            } else {
                $res = array('msg' => 'ERROR ANULAR', 'type' => 'error');
            }
        } else {
            $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
        }
        echo json_encode($res);
        die();
    }


    // Funcion Reporte
    public function reporte($datos)
    {
        ob_start();
        $array = explode(',', $datos);
        $tipo = $array[0];
        $idCompra = $array[1];
        // Titulo
        $data['title'] = 'COMPRAS';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de la compra
        $data['compra'] = $this->model->getCompra($idCompra);

        // Validacion cuando ingresan otro numero de compra 
        if (empty($data['compra'])) {
            echo 'Pagina no encontrada';
            exit;
        }
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('compras', $tipo, $data);
        // La vista la guardamos en memoria
        $html = ob_get_clean();


        // instantiate and use the dompdf class
        $dompdf = new Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isJavascriptEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);

        if ($tipo == 'ticket') {
            // Tamaño del pdf (Ticket)
            $dompdf->setPaper(array(0, 0, 222, 841), 'portrait');
        } else {
            // Tamaño del pdf
            $dompdf->setPaper('A4', 'vertical');
        }

        // Render the HTML as PDF
        $dompdf->render();
        // Nombre reporte
        $dompdf->stream('ticket.pdf', array('Attachment' => false));
    }
}
