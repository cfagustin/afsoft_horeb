<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\IOFactory;
// GENERAR LOS ARCHIVO EXCEL 
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// Heredar de la clase Controller
class Admin extends Controller
{
    private $id_usuario;
    // Se ejecuta al inicio de cada clase declarada
    public function __construct()
    {
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
        // Iniciar la sesion
        session_start();
        $this->id_usuario = $_SESSION['id_usuario'];
    }


    public function index()
    {
        // Agregar titulo en la pestaña de la pagina
        $data['title'] = 'Panel Administrativo';
        // Asigna script 
        $data['script'] = 'index.js';
        $data['usuarios'] = $this->model->getTotales('usuarios');
        $data['clientes'] = $this->model->getTotales('clientes');
        $data['proveedores'] = $this->model->getTotales('proveedores');
        $data['productos'] = $this->model->getTotales('productos');
        $data['top'] =  $this->model->modelTopProductos(4);
        $data['nuevos'] =  $this->model->modelNuevosProductos(20);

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

    //
    public function comparacion($anio)
    {
        $desde = $anio . '-01-01';
        $hasta = $anio . '-12-31';

        $data['ventas'] = $this->model->calcularVentasCompras('ventas', $desde, $hasta, $this->id_usuario);
        $data['compras'] = $this->model->calcularVentasCompras('compras', $desde, $hasta, $this->id_usuario);

        $data['totalVentas'] = $this->model->totalVentasCompras('ventas', $desde, $hasta, $this->id_usuario);
        $data['totalCompras'] = $this->model->totalVentasCompras('compras', $desde, $hasta, $this->id_usuario);
        echo json_encode($data);
        die();
    }


    public function topProductos()
    {
        $data =  $this->model->modelTopProductos(4);
        echo json_encode($data);
        die();
    }


    public function gastos($anio)
    {
        $desde = $anio . '-01-01';
        $hasta = $anio . '-12-31';

        $data = $this->model->modelCalcularGastos($desde, $hasta, $this->id_usuario);
        echo json_encode($data);
        die();
    }


    public function minimoProductos()
    {
        $data =  $this->model->modelMinimoProductos();
        echo json_encode($data);
        die();
    }


    /** PDF / EXCEL TOP DE PRODUCTOS */
    //REPORTE TOP PRODUCTOS
    public function reporteTopProductosPDF()
    {
        ob_start();
        // Titulo
        $data['title'] = 'Reporte Top Productos';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        $data['productos'] =  $this->model->modelTopProductos(20);

        $this->instanciaViews->getViews('reportes', 'reporteTopProductosPDF', $data);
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


    // REPORTE EN EXCEL TOP PRODUCTOS
    public function reporteTopProductosEXCEL()
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator($_SESSION['nombre_usuario']);
        $spreadsheet->getProperties()->setTitle("Top Productos");

        $spreadsheet->setActiveSheetIndex(0);
        $hojaActiva = $spreadsheet->getActiveSheet();
        // Establecer tamaños de las celdas
        $hojaActiva->getColumnDimension('A')->setWidth(50);
        $hojaActiva->getColumnDimension('B')->setWidth(10);
        $hojaActiva->getColumnDimension('C')->setWidth(20);
        $hojaActiva->getColumnDimension('D')->setWidth(20);
        $hojaActiva->getColumnDimension('E')->setWidth(30);

        // FORMATEAR CELDAS
        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('4776e6');

        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        // Agregar nombre de las celdas
        $hojaActiva->setCellValue('A1', 'Producto');
        $hojaActiva->setCellValue('B1', 'Cantidad');
        $hojaActiva->setCellValue('C1', 'Precio Compra');
        $hojaActiva->setCellValue('D1', 'Precio Venta');
        $hojaActiva->setCellValue('E1', 'Categoria');

        // Agregar productos a las celdas
        $fila = 2;
        $productos = $this->model->modelTopProductos(20);
        foreach ($productos as $producto) {
            $hojaActiva->setCellValue('A' . $fila, $producto['descripcion']);
            $hojaActiva->setCellValue('B' . $fila, $producto['cantidad']);
            $hojaActiva->setCellValue('C' . $fila, $producto['precio_compra']);
            $hojaActiva->setCellValue('D' . $fila, $producto['precio_venta']);
            $hojaActiva->setCellValue('E' . $fila, $producto['categoria']);
            $fila++;
        }

        // Otra opcion que se puede utilizar
        //$spreadsheet->getProperties()
        //    ->setCreator($_SESSION['nombre_usuario'])
        //    ->setTitle("Top Productos");

        //$activeWorksheet = $spreadsheet->getActiveSheet();
        //$activeWorksheet->setCellValue('A1', 'Hello World !');

        //Generar archivo Excel
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="top_productos.xlsx"');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
    }


    /** PDF / EXCEL DE STOCK MINIMO */
    //REPORTE STOCK MINIMO
    public function reporteStockMinimoPDF()
    {
        ob_start();
        // Titulo
        $data['title'] = 'Reporte Stock Mínimo Productos';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        $data['productos'] =  $this->model->modelMinimoProductosPDF(5);

        $this->instanciaViews->getViews('reportes', 'reporteStockMinimoProdPDF', $data);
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


    // REPORTE EN EXCEL STOCK MINIMO 
    public function reporteStockMinimoEXCEL()
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator($_SESSION['nombre_usuario']);
        $spreadsheet->getProperties()->setTitle("Stock Mínimo de Productos");

        $spreadsheet->setActiveSheetIndex(0);
        $hojaActiva = $spreadsheet->getActiveSheet();
        // Establecer tamaños de las celdas
        $hojaActiva->getColumnDimension('A')->setWidth(50);
        $hojaActiva->getColumnDimension('B')->setWidth(10);
        $hojaActiva->getColumnDimension('C')->setWidth(20);
        $hojaActiva->getColumnDimension('D')->setWidth(20);
        $hojaActiva->getColumnDimension('E')->setWidth(30);

        // FORMATEAR CELDAS
        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('4776e6');

        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        // Agregar nombre de las celdas
        $hojaActiva->setCellValue('A1', 'Producto');
        $hojaActiva->setCellValue('B1', 'Cantidad');
        $hojaActiva->setCellValue('C1', 'Precio Compra');
        $hojaActiva->setCellValue('D1', 'Precio Venta');
        $hojaActiva->setCellValue('E1', 'Categoria');

        // Agregar productos a las celdas
        $fila = 2;
        $productos = $this->model->modelMinimoProductosPDF(5);
        foreach ($productos as $producto) {
            $hojaActiva->setCellValue('A' . $fila, $producto['descripcion']);
            $hojaActiva->setCellValue('B' . $fila, $producto['cantidad']);
            $hojaActiva->setCellValue('C' . $fila, $producto['precio_compra']);
            $hojaActiva->setCellValue('D' . $fila, $producto['precio_venta']);
            $hojaActiva->setCellValue('E' . $fila, $producto['categoria']);
            $fila++;
        }

        // Otra opcion que se puede utilizar
        //$spreadsheet->getProperties()
        //    ->setCreator($_SESSION['nombre_usuario'])
        //    ->setTitle("Top Productos");

        //$activeWorksheet = $spreadsheet->getActiveSheet();
        //$activeWorksheet->setCellValue('A1', 'Hello World !');

        //Generar archivo Excel
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="stock_minimo_productos.xlsx"');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
    }





    // PDF / EXCEL DE LISTADO DE PRODUCTOS NUEVOS 
    public function reporteNuevosPDF()
    {
        ob_start();
        // Titulo
        $data['title'] = 'Reporte Nuevos Productos';
        // Llamar a la funcion para obtener informacion de la empresa
        $data['empresa'] = $this->model->getEmpresa();
        $data['productos'] = $this->model->modelNuevosProductos(20);

        $this->instanciaViews->getViews('reportes', 'reporteNuevosPDF', $data);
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


    public function reporteNuevosEXCEL()
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator($_SESSION['nombre_usuario']);
        $spreadsheet->getProperties()->setTitle("Nuevos Productos");

        $spreadsheet->setActiveSheetIndex(0);
        $hojaActiva = $spreadsheet->getActiveSheet();
        // Establecer tamaños de las celdas
        $hojaActiva->getColumnDimension('A')->setWidth(50);
        $hojaActiva->getColumnDimension('B')->setWidth(10);
        $hojaActiva->getColumnDimension('C')->setWidth(20);
        $hojaActiva->getColumnDimension('D')->setWidth(20);
        $hojaActiva->getColumnDimension('E')->setWidth(30);

        // FORMATEAR CELDAS
        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('4776e6');

        $spreadsheet->getActiveSheet()->getStyle('A1:E1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        // Agregar nombre de las celdas
        $hojaActiva->setCellValue('A1', 'Producto');
        $hojaActiva->setCellValue('B1', 'Cantidad');
        $hojaActiva->setCellValue('C1', 'Precio Compra');
        $hojaActiva->setCellValue('D1', 'Precio Venta');
        $hojaActiva->setCellValue('E1', 'Categoria');

        // Agregar productos a las celdas
        $fila = 2;
        $productos = $this->model->modelNuevosProductos(20);
        foreach ($productos as $producto) {
            $hojaActiva->setCellValue('A' . $fila, $producto['descripcion']);
            $hojaActiva->setCellValue('B' . $fila, $producto['cantidad']);
            $hojaActiva->setCellValue('C' . $fila, $producto['precio_compra']);
            $hojaActiva->setCellValue('D' . $fila, $producto['precio_venta']);
            $hojaActiva->setCellValue('E' . $fila, $producto['categoria']);
            $fila++;
        }

        // Otra opcion que se puede utilizar
        //$spreadsheet->getProperties()
        //    ->setCreator($_SESSION['nombre_usuario'])
        //    ->setTitle("Top Productos");

        //$activeWorksheet = $spreadsheet->getActiveSheet();
        //$activeWorksheet->setCellValue('A1', 'Hello World !');

        //Generar archivo Excel
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="nuevos_productos.xlsx"');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
    }

    public function permisos()
    {
        $data['title'] = 'Permisos';
        $this->instanciaViews->getViews('admin', 'permisos', $data);
    }
}
