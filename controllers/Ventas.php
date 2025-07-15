<?php
require 'vendor/autoload.php';



use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;


use Dompdf\Dompdf;


class Ventas extends Controller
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
        $data['title'] = 'Ventas';
        $data['script'] = 'ventas.js';
        // Enviado al archivo busqueda.js
        $data['carrito'] = 'posVenta';
        //
        $data['busqueda'] = 'busqueda.js';
        $this->instanciaViews->getViews('ventas', 'index', $data);
    }




    // registrar venta
    public function registrarVenta()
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
            $idCliente = $datos['idCliente'];
            $metodo = $datos['metodo'];
            // Validamos si existe descuento
            $descuento = (!empty($datos['descuento'])) ? $datos['descuento'] : 0;

            // validar datos del proveedor y serie
            if (empty($idCliente)) {
                $res = array('msg' => 'DATOS CLIENTE REQUERIDO', 'type' => 'warning');
            } else if (empty($metodo)) {
                $res = array('msg' => 'EL TIPO PAGO REQUERIDO', 'type' => 'warning');
            } else {
                // valida si existe una caja abierta
                $verificaCaja = $this->model->getCaja($this->idUsuario);
                if (empty($verificaCaja['monto_inicial'])) {
                    $res = array('msg' => 'LA CAJA ESTA CERRADA', 'type' => 'warning');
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
                    $ventaID = $this->model->registrarVenta($datosProductos, $total, $fecha, $hora, $metodo, $descuento, $idCliente, $this->idUsuario);
                    if ($ventaID > 0) {
                        // Registrar movimiento
                        foreach ($datos['productos'] as $producto) {
                            $result = $this->model->getProducto($producto['id']);
                            //Actualizar stock
                            $cantidadNueva = $result['cantidad'] - $producto['cantidad'];
                            $totalVentas = $result['ventas'] + $producto['cantidad'];
                            //Llamamos funcion en el modelo
                            $this->model->actualizaStock($cantidadNueva, $totalVentas, $result['id_producto']);

                            //
                            $movimiento = 'Venta N°:' . $ventaID;
                            //$cantidad = -$producto['cantidad'];
                            $this->model->registrarMovimiento($movimiento, 'SALIDA', $producto['cantidad'], $cantidadNueva, $producto['id'], $this->idUsuario);
                        }

                        if ($metodo == 'CREDITO') {
                            $monto = $total - $descuento;
                            // Agregar registro de credito
                            $credito = $this->model->regsitrarCredito($monto, $fecha, $hora, $ventaID);
                        }
                        // Si el check de impresion directo
                        if ($datos['impresion']) {
                            $this->impresionDirecto($ventaID);
                        }
                        $res = array('msg' => 'VENTA GENERADA', 'type' => 'success', 'ventaID' => $ventaID);
                    } else {
                        $res = array('msg' => 'ERROR AL GENERAR LA VENTA', 'type' => 'error');
                    }
                }
            }
        } else {
            $res = array('msg' => 'VENTA VACIA', 'type' => 'warning');
        }
        echo json_encode($res);
        die();
    }


    // Listar datos a la tabla Historial
    public function listarHistorial()
    {
        $data = $this->model->getHistorialVentas();
        for ($i = 0; $i < count($data); $i++) {
            // Validar si las compras no estan anuladas 
            if ($data[$i]['estado'] == 1) {
                // Tipo de pago de la venta
                if ($data[$i]['metodo'] == 'CONTADO') {
                    $data[$i]['metodo'] = '<span class="badge bg-success">' . $data[$i]['metodo'] . '</span>';
                } else {
                    $data[$i]['metodo'] = '<span class="badge bg-dark">' . $data[$i]['metodo'] . '</span>';
                }

                $data[$i]['acciones'] = '<div>
                                        <a class="btn btn-warning" href="#" onclick="anularVenta(' . $data[$i]['id_venta'] . ')"><i class="fas fa-trash"></i></a>
                                        <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_venta'] . ')"><i class="fas fa-file-pdf"></i></a>
                                    </div>';
            } else {
                if ($data[$i]['metodo'] == 'CONTADO') {
                    $data[$i]['metodo'] = '<span class="badge bg-success">' . $data[$i]['metodo'] . '</span>';
                } else {
                    $data[$i]['metodo'] = '<span class="badge bg-dark">' . $data[$i]['metodo'] . '</span>';
                }
                $data[$i]['acciones'] = '<div>
                                        <span class="badge bg-danger">Anulada</span> 
                                        <a class="btn btn-dark" href="#" onclick="verReporte(' . $data[$i]['id_venta'] . ')"><i class="fas fa-file-pdf"></i></a>
                                    </div>';
            }
        }
        echo json_encode($data);
        die();
    }



    //Anular compra
    public function anular($idVenta)
    {
        // Si existe el id compra
        if (isset($_GET) && is_numeric($idVenta)) {
            $data = $this->model->anular($idVenta);
            if ($data == 1) {
                //Actualizar stock una vez anulada la compra
                // Obtenemos todo los datos de la compra
                $resultVenta = $this->model->getVenta($idVenta);
                // Obtenemos el array de la compra
                $ventaProducto = json_decode($resultVenta['productos'], true);
                foreach ($ventaProducto as $producto) {
                    // Obtenemos todos los productos de la compra
                    $result = $this->model->getProducto($producto['id']);
                    //Actualizar stock
                    $cantidadNueva = $result['cantidad'] + $producto['cantidad'];
                     $totalVentas = $result['ventas'] - $producto['cantidad'];
                    // Llamamos funcion en el modelo
                    $this->model->actualizaStock($cantidadNueva, $producto['id']);

                    // Registrar de movimiento devolucion de venta
                    $movimiento = 'Devolucion Venta N°:' . $idVenta;
                    $this->model->registrarMovimiento($movimiento, 'ENTRADA', $producto['cantidad'], $cantidadNueva, $producto['id'], $this->idUsuario);
                }
                // Si venta es al credito se anula el credito de esa venta
                if ($resultVenta['metodo'] == 'CREDITO') {
                    $this->model->anularCredito($idVenta);
                }
                $res = array('msg' => 'VENTA ANULADA', 'type' => 'success');
            } else {
                $res = array('msg' => 'ERROR ANULAR', 'type' => 'error');
            }
        } else {
            $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error');
        }
        echo json_encode($res);
        die();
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


    // verificar stock
    public function validarStock($idProducto)
    {
        $data = $this->model->getProducto($idProducto);
        echo json_encode($data);
        die();
    }



    // Funcion Reporte
    public function reporte($datos)
    {
        ob_start();
        $array = explode(',', $datos);
        $tipo = $array[0];
        $idVenta = $array[1];
        // Titulo
        $data['title'] = 'VENTAS';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        // Llamar a la funcion para obtener informacion de la venta
        $data['venta'] = $this->model->getVenta($idVenta);

        // Validacion cuando ingresan otro numero de venta
        if (empty($data['venta'])) {
            echo 'Pagina no encontrada';
            exit;
        }
        // Llamar a la funcion
        // Llamar a una vista
        $this->instanciaViews->getViews('ventas', $tipo, $data);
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
