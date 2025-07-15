<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

class reservaciones extends Controller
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

    // LLamada a la vista
    public function index()
    {
        $data['title'] = 'Reservaciones';
        $data['script'] = 'reservaciones.js';
        // Enviado al archivo busqueda.js
        $data['busqueda'] = 'busqueda.js';
        $data['carrito'] = 'posReservaciones';
        // Obtener eventos
        $data['eventos'] = $this->model->getDatos('eventos');
        $this->instanciaViews->getViews('reservaciones', 'index', $data);
    }


    function registrarReservacion()
    {
        // Recuperar los datos del servidor
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $array['producto'] = array();
        $total = 0;

        if (!empty($datos['productos'])) {
            $fecha = date('Y-m-d');
            date_default_timezone_set("America/Guatemala");
            $fechaEvento = $datos['fecha_evento'] . ' ' . date('H:i:s');
            $fechaEntrega = $datos['fecha_entrega'] . ' ' . date('H:i:s');
            $abono = $datos['abono'];
            $hora = $datos['hora_evento'];
            $metodo = $datos['metodo'];
            // Validamos si existe descuento
            $descuento = (!empty($datos['descuento'])) ? $datos['descuento'] : 0;
            $lugar = $datos['lugar'];
            $observacion = $datos['observacion'];
            $color = $datos['color'];
            $idEvento = $datos['evento'];
            $idCliente = $datos['idCliente'];

            // validar datos del proveedor y serie
            if (empty($idCliente)) {
                $res = array('msg' => 'DATOS CLIENTE REQUERIDO', 'type' => 'warning');
            } else if (empty($fechaEvento)) {
                $res = array('msg' => 'FECHA EVENTO REQUERIDO', 'type' => 'warning');
            } else if (empty($fechaEntrega)) {
                $res = array('msg' => 'FECHA ENTREGA REQUERIDO', 'type' => 'warning');
            } else if (empty($abono)) {
                $res = array('msg' => 'ABONO REQUERIDO', 'type' => 'warning');
            } else if (empty($hora)) {
                $res = array('msg' => 'HORA REQUERIDO', 'type' => 'warning');
            } else if (empty($metodo)) {
                $res = array('msg' => 'METODO REQUERIDO', 'type' => 'warning');
            } else if (empty($lugar)) {
                $res = array('msg' => 'LUGAR REQUERIDO', 'type' => 'warning');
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
                // Registro en la tabla reservacion
                $reservacionID = $this->model->registrarReservacion($datosProductos, $fechaEvento, $fechaEntrega, $abono, $hora, $total, $metodo, $descuento, $lugar, $observacion, $color, $idEvento, $idCliente,  $this->idUsuario);
                if ($reservacionID > 0) {
                    // registro de movimiento reservacion 
                    foreach ($datos['productos'] as $producto) {
                        //Actualizar la tabla de productos (stock)
                        $cantidadNueva = $result['cantidad'] - $producto['cantidad'];
                        //Llamamos funcion en el modelo
                        $this->model->actualizaStock($cantidadNueva, $result['id_producto']);

                        $movimiento = 'Reservacion N°:' . $reservacionID;
                        //$cantidad = -$producto['cantidad'];
                        // Registro en la tabla inventarios el tipo de movimiento realizado (SALIDA O ENTRADA)
                        $this->model->registrarMovimiento($movimiento, 'SALIDA', $producto['cantidad'], $cantidadNueva, $producto['id'], $this->idUsuario);
                    }

                    // Al credito se debe de registrar 
                    if ($metodo == 'CREDITO') {
                        $monto = $total - $descuento;
                        // Registrar en la tabla vale 
                        $vale = $this->model->registrarVale($monto, $fecha, $hora, $reservacionID);
                    }
                    // Registrar en la tabla detalle reservacion
                    $registrarDetalle = $this->model->registrarDetalle($abono, $reservacionID, $this->id_usuario);

                    // Si el check de impresion directo
                    /*
                    if($datos['impresion']){
                        $this->impresionDirecto($reservacionID);
                    }
                    */

                    $res = array('msg' => 'RESERVACION GENERADA', 'type' => 'success', 'reservacionID' => $reservacionID);
                } else {
                    $res = array('msg' => 'ERROR AL GENERAR LA RESERVACION', 'type' => 'error');
                }
            }
        } else {
            $res = array('msg' => 'RESERVACION VACIA', 'type' => 'warning');
        }
        echo json_encode($res);
        die();
    }


    // Listar datos a la tabla Historial
    public function listarHistorial()
    {
        $data = $this->model->getHistorialReservaciones();
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['estado'] == 1) {
                /*
                $data[$i]['acciones'] = '<div>
                                            <a class="btn btn-warning" href="#" onclick="anularCotizacion('.$data[$i]['id_reservacion'].')"><i class="fas fa-trash"></i></a>
                                            <a class="btn btn-dark" href="#" onclick="verReporte('.$data[$i]['id_reservacion'].')"><i class="fas fa-file-pdf"></i></a>
                                        </div>';
                */
                // Validar si las cotizaciones no estan anuladas 
                if ($data[$i]['metodo'] == 'CONTADO') {

                    $data[$i]['metodo'] = '<span class="badge bg-primary">' . $data[$i]['metodo'] . '</span>';
                } else {
                    $data[$i]['metodo'] = '<span class="badge bg-danger">' . $data[$i]['metodo'] . '</span>';
                }
                $data[$i]['acciones'] = '<div>
                                            <span class="badge bg-warning">PENDIENTE</span> 
                                            <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_reservacion'] . ')"><i class="fas fa-file-pdf"></i></a>
                                        </div>';
            } else {
                if ($data[$i]['metodo'] == 'CONTADO') {
                    $data[$i]['metodo'] = '<span class="badge bg-primary">' . $data[$i]['metodo'] . '</span>';
                } else {
                    $data[$i]['metodo'] = '<span class="badge bg-danger">' . $data[$i]['metodo'] . '</span>';
                }
                $data[$i]['acciones'] = '<div>
                                            <span class="badge bg-warning">PENDIENTE</span> 
                                            <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_reservacion'] . ')"><i class="fas fa-file-pdf"></i></a>
                                        </div>';
                $data[$i]['acciones'] = '<div>
                                        <span class="badge bg-success">ENTREGADO</span> 
                                        <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_reservacion'] . ')"><i class="fas fa-file-pdf"></i></a>
                                    </div>';
            }
        }
        echo json_encode($data);
        die();
    }


    //Anular reservacion
    public function anular($idReservacion)
    {
        // Si existe el id cotizacion
        if (isset($_GET) && is_numeric($idReservacion)) {
            $data = $this->model->anular($idReservacion);
            if ($data == 1) {
                //Actualizar el estado de la cotizacion
                $res = array('msg' => 'RESERVACIÓN ANULADA', 'type' => 'success');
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
        $idReservacion = $array[1];
        // Titulo
        $data['title'] = 'RESERVACIONES';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de la venta
        $data['reservacion'] = $this->model->getReservacion($idReservacion);

        // Validacion cuando ingresan otro numero de venta
        if (empty($data['reservacion'])) {
            echo 'Pagina no encontrada';
            exit;
        }
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('reservaciones', $tipo, $data);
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



    public function impresionDirecto($idVenta)
    {
        // Llamar a la funcion para obtener informacion de la empresa
        $empresa = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de la venta
        $venta = $this->model->getVenta($idVenta);

        $nombre_impresora = "XXZFN210400609";
        $connector = new WindowsPrintConnector($nombre_impresora);
        $printer = new Printer($connector);

        # Vamos a alinear al centro lo próximo que imprimamos
        $printer->setJustification(Printer::JUSTIFY_CENTER);

        /*
            Intentaremos cargar e imprimir
            el logo
        */
        try {
            $logo = EscposImage::load("assets/images/logoEmpresa.png", false);
            $printer->bitImage($logo);
        } catch (Exception $e) {/*No hacemos nada si hay error*/
        }

        /*
        //Datos de la empresa
        $printer->text($empresa['nombre'] . "\n");
        $printer->text('Nit: '.$empresa['nit']. "\n");
        $printer->text('Telefono: '.$empresa['telefono']. "\n");
        $printer->text('Dirección: '.$empresa['direccion']. "\n");
        */
        #La fecha también
        $printer->text(date("Y-m-d H:i:s") . "\n");

        // Datos del cliente
        $printer->text($venta['nombre'] . "\n");
        $printer->text('Nit: ' . $venta['nit'] . "\n");
        $printer->text('Telefono: ' . $venta['telefono'] . "\n");
        $printer->text('Dirección: ' . $venta['direccion'] . "\n");

        /*
            Ahora vamos a imprimir los
            productos
        */

        # Para mostrar el total
        $total = 0;
        $productos = json_decode($venta['productos'], true);

        foreach ($productos as $producto) {
            $total += $producto['cantidad'] * $producto['precio'];

            /*Alinear a la izquierda para la cantidad y el nombre*/
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text($producto['cantidad'] . "x" . $producto['nombre'] . "\n");

            /*Y a la derecha para el importe*/
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->text(' $' . $producto['precio'] . "\n");
        }

        /*
            Terminamos de imprimir
            los productos, ahora va el total
        */
        $printer->text("--------\n");
        $printer->text("TOTAL: $" . $total . "\n");


        /*
            Podemos poner también un pie de página
        */
        $printer->text($empresa['mensaje']);



        /*Alimentamos el papel 3 veces*/
        $printer->feed(3);

        /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
        */
        $printer->cut();

        /*
            Por medio de la impresora mandamos un pulso.
            Esto es útil cuando la tenemos conectada
            por ejemplo a un cajón
        */
        $printer->pulse();

        /*
            Para imprimir realmente, tenemos que "cerrar"
            la conexión con la impresora. Recuerda incluir esto al final de todos los archivos
        */
        $printer->close();
    }



    // Listar reservas
    public function listarReserva()
    {
        $data = $this->model->getReservas();

        for ($i = 0; $i < count($data); $i++) {
            $estad = ($data[$i]['estado'] == 0) ? 'ENTREGADO' : 'PENDIENTE';

            $data[$i]['title'] = $estad . ' - ' . $data[$i]['nombre'] . ' R#: ' . $data[$i]['id_reservacion'];
            $data[$i]['end'] = $data[$i]['fecha_evento'];
            $data[$i]['start'] = $data[$i]['fecha_entrega'];
            $data[$i]['id'] = $data[$i]['id_reservacion'];
        }
        echo json_encode($data);
        die();
    }

    // Ver datos reserva
    public function verDatosReserva($idReserva)
    {
        $data = $this->model->getDatosReserva($idReserva);
        echo json_encode($data);
        die();
    }

    // procesar entrega
    function procesarEntrega($idReserva)
    {
        // Obtener datos de la reserva
        $reserva = $this->model->getDatosReserva($idReserva);
        // Actualizamos el abono el estado de la tabla reservación porque ya se entrego y el cliente cancelo
        $data = $this->model->procesarEntrega($reserva['total'], 0, $idReserva);
        if ($data == 1) {
            // Actualizar la tabla detalle reservaciones
            $this->model->actualizarDetalleReservacion($reserva['total'], $idReserva);
            $res = array('msg' => 'PROCESADO CON ÉXITO', 'type' => 'success');
        } else {
            $res = array('msg' => 'ERROR AL PROCESAR', 'type' => 'error');
        }
        echo json_encode($res);
        die();
    }
}
