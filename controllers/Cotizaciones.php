
<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

class Cotizaciones extends Controller
{

    private $idUsuario;
    public function __construct()
    {
        parent::__construct();
        session_start();
        // URLS PRIVADAS: Nos redirecciona al login
        if(empty($_SESSION['id_usuario'])){
            header('Location: ' . BASE_URL);
            exit;
        }
        $this->idUsuario = $_SESSION['id_usuario'];
    }


    public function index()
    {
        $data['title'] = 'Cotizaciones';
        // Dentro de la ruta assets/js/modulos/cotizaciones.js crear el archivo js
        $data['script'] = 'cotizaciones.js';
        // Dentro de la ruta assets/js/busqueda.js crear el archivo js
        $data['busqueda'] = 'busqueda.js';
        $data['carrito'] = 'posCotizaciones';
        // Obtener eventos
        $data['eventos'] = $this->model->getDatos('eventos');
        // LLamada de una vista 
        // 'cotizaciones': nombre del directorio
        // 'index': nombre del al vista 
        $this->instanciaViews->getViews('cotizaciones', 'index', $data);
    }


    // buscar cotizaciones por la serie
    public function buscarCotizacion()
    {
        $array = array();
        $valor = strClean($_GET['term']);
        $data = $this->model->buscarPorCotizacion($valor);
        foreach ($data as $row) {
            $result['id_cotizacion'] = $row['id_cotizacion'];
            $result['serie'] =$row['serie'];
            $result['id_cliente'] = $row['id_cliente'];
            $result['nombre'] = $row['nombre'];
            $result['nit'] = $row['nit'];
            $result['direccion'] = $row['direccion'];
            $result['fecha_evento'] = $row['fecha_evento'];
            $result['hora_evento'] = $row['hora_evento'];
            
            //$result2 = $this->model->obtener($row['productos']['id']);
            $result['productos'] = $row['productos'];

            $result['total'] = $row['total'];
            $result['metodo'] = $row['metodo'];
            $result['descuento'] = $row['descuento'];
            $result['id_evento'] = $row['id_evento'];
            $result['evento'] = $row['evento'];
            $result['label'] = $row['serie'].' - '.$row['nombre'];
            array_push($array, $result);
        }
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
    }

    public function registrarCotizacion()
    {
        // Recuperar los datos del servidor
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $array['producto'] = array();
        $total = 0;
        if (!empty($datos['productos'])) {
            $fecha = date('Y-m-d');
            date_default_timezone_set("America/Guatemala");
            $hora = date("H:i:s");
            $fechaEvento = $datos['fecha_evento'];
            $horaEvento = $datos['hora_evento'];
            $idCliente = $datos['idCliente'];
            $metodo = $datos['metodo'];
            $validez = $datos['validez'];
            $idEvento = $datos['evento'];
            // Validamos si existe descuento
            $descuento = (!empty($datos['descuento'])) ? $datos['descuento'] : 0;

            // validar datos del proveedor y serie
            if (empty($idCliente)) {
                $res = array('msg' => 'DATOS CLIENTE REQUERIDO', 'type' => 'warning');
            } else if (empty($metodo)) {
                $res = array('msg' => 'EL TIPO PAGO REQUERIDO', 'type' => 'warning');
            } else if (empty($validez)) {
                $res = array('msg' => 'LA VALIDEZ REQUERIDO', 'type' => 'warning');
            } else if (empty($fechaEvento)) {
                $res = array('msg' => 'FECHA EVENTO REQUERIDO', 'type' => 'warning');
            } else if (empty($horaEvento)) {
                $res = array('msg' => 'HORA EVENTO REQUERIDO', 'type' => 'warning');
            } else if (empty($idEvento)) {
                $res = array('msg' => 'EVENTO REQUERIDO', 'type' => 'warning');
            } else {
                foreach ($datos['productos'] as $producto) {
                    $result = $this->model->getProducto($producto['id']);
                    $data['id'] = $result['id_producto'];
                    $data['nombre'] = $result['descripcion'];
                    $data['precio'] = $result['precio_venta'];
                    $data['cantidad'] = $producto['cantidad'];
                    $subtotal = $result['precio_venta'] * $producto['cantidad'];
                    array_push($array['producto'], $data);
                    $total += $subtotal;
                }

                $datosProductos = json_encode($array['producto']);
                $cotizacionID = $this->model->registrarCotizacion($fechaEvento, $horaEvento, $datosProductos, $total, $fecha, $hora, $metodo, $validez, $descuento, $idCliente, $idEvento, $this->idUsuario);
                if ($cotizacionID > 0) {
                    $res = array('msg' => 'COTIZACION GENERADA', 'type' => 'success', 'ventaID' => $cotizacionID);
                } else {
                    $res = array('msg' => 'ERROR AL GENERAR LA COTIZACION', 'type' => 'error');
                }
            }
        } else {
            $res = array('msg' => 'COTIZACION VACIA', 'type' => 'warning');
        }
        echo json_encode($res);
        die();
    }



    // Listar datos a la tabla Historial
    public function listarHistorial()
    {
        $data = $this->model->getHistorialCotizaciones();
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['estado'] == 1) {
                /*
                $data[$i]['acciones'] = '<div>
                                            <a class="btn btn-warning" href="#" onclick="anularCotizacion('.$data[$i]['id_cotizacion'].')"><i class="fas fa-trash"></i></a>
                                            <a class="btn btn-dark" href="#" onclick="verReporte('.$data[$i]['id_cotizacion'].')"><i class="fas fa-file-pdf"></i></a>
                                        </div>';
                */
                // Validar si las cotizaciones no estan anuladas 
                if ($data[$i]['metodo'] == 'CONTADO') {
                    $data[$i]['metodo'] = '<span class="badge bg-success">' . $data[$i]['metodo'] . '</span>';
                } else {
                    $data[$i]['metodo'] = '<span class="badge bg-danger">' . $data[$i]['metodo'] . '</span>';
                }
                $data[$i]['acciones'] = '<div>
                                            <a class="btn btn-warning" href="#" onclick="anularCotizacion(' . $data[$i]['id_cotizacion'] . ')"><i class="fas fa-trash"></i></a>
                                            <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_cotizacion'] . ')"><i class="fas fa-file-pdf"></i></a>
                                        </div>';
            } else {
                if ($data[$i]['metodo'] == 'CONTADO') {
                    $data[$i]['metodo'] = '<span class="badge bg-success">' . $data[$i]['metodo'] . '</span>';
                } else {
                    $data[$i]['metodo'] = '<span class="badge bg-danger">' . $data[$i]['metodo'] . '</span>';
                }
                $data[$i]['acciones'] = '<div>
                                            <a class="btn btn-warning" href="#" onclick="anularCotizacion(' . $data[$i]['id_cotizacion'] . ')"><i class="fas fa-trash"></i></a>
                                            <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_cotizacion'] . ')"><i class="fas fa-file-pdf"></i></a>
                                        </div>';
                $data[$i]['acciones'] = '<div>
                                        <span class="badge bg-danger">Anulada</span> 
                                        <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_cotizacion'] . ')"><i class="fas fa-file-pdf"></i></a>
                                    </div>';
            }
        }
        echo json_encode($data);
        die();
    }


    //Anular cotizacion
    public function anular($idCotizacion)
    {
        // Si existe el id cotizacion
        if (isset($_GET) && is_numeric($idCotizacion)) {
            $data = $this->model->anular($idCotizacion);
            if ($data == 1) {
                //Actualizar el estado de la cotizacion
                $res = array('msg' => 'COTIZACION ANULADA', 'type' => 'success');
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
        $idCotizacion = $array[1];
        // Titulo
        $data['title'] = 'COTIZACIONES';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de la venta
        $data['cotizacion'] = $this->model->getCotizacion($idCotizacion);

        // Validacion cuando ingresan otro numero de venta
        if (empty($data['cotizacion'])) {
            echo 'Pagina no encontrada';
            exit;
        }
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('cotizaciones', $tipo, $data);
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
?>