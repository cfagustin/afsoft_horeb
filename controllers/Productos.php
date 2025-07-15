<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;
// GENERAR LOS ARCHIVO EXCEL 
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Productos extends Controller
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
        $data['title'] = 'Productos';
        //
        $data['script'] = 'productos.js';
        // Obtener medidas
        $data['medidas'] = $this->model->getDatos('medidas');
        // Obtener categorias
        $data['categorias'] = $this->model->getDatos('categorias');
        // A traves de la instancia creada, llamamos a la funcion
        $this->instanciaViews->getViews('productos', 'index', $data);
    }


    // Listar usuarios
    public function listar()
    {
        // De la instancia model llamamos a la funcion para obtener todos los usuarios activos
        $data = $this->model->getProductos(1);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['estado'] == 1) {
                $data[$i]['estado'] = '<span class="badge bg-success">ACTIVO</span>';
            }
            $data[$i]['foto'] = '<img class="img-thumbnail" src="' . $data[$i]['foto'] . '" width="100">';
            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                         <button class="btn btn-danger" type="button" onclick="eliminarProducto(' . $data[$i]['id_producto'] . ')"><i class="fas fa-times"></i></button>
                                         <button class="btn btn-info" type="button" onclick="obtenerProducto(' . $data[$i]['id_producto'] . ')"><i class="fas fa-edit"></i></button>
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
            if (empty($_POST['codigo'])) {
                $res =  array('msg' => 'CODIGO ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['descripcion'])) {
                $res =  array('msg' => 'DESCRIPCION ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['precio_compra'])) {
                $res =  array('msg' => 'PRECIO COMPRA REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['precio_venta'])) {
                $res =  array('msg' => 'PRECIO VENTA ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['stock'])) {
                $res =  array('msg' => 'STOCK ES REQUERIDO*', 'type' => 'warning');
            } else if (empty($_POST['medida'])) {
                $res =  array('msg' => 'SELECCIONA LA MEDIDA*', 'type' => 'warning');
            } else if (empty($_POST['categoria'])) {
                $res =  array('msg' => 'SELECCCIONA LA CATEGORIA*', 'type' => 'warning');
            } else {
                // Obtener campos del formulario
                $codigo = strClean($_POST['codigo']);
                $descripcion = strClean($_POST['descripcion']);
                $precio_compra = strClean($_POST['precio_compra']);
                $precio_venta = strClean($_POST['precio_venta']);
                $cantidad = strClean($_POST['stock']);
                $id_medida = strClean($_POST['medida']);
                $id_categoria = strClean($_POST['categoria']);
                $fotoActual = strClean($_POST['foto_actual']);
                $foto = $_FILES['foto'];
                $nombreFoto = $foto['name'];
                $tmp = $foto['tmp_name'];
                $destino = null;
                // Obtener el id del input de tipo hidden
                $id = strClean($_POST['id']);


                // Si no existe
                if (!empty($nombreFoto)) {
                    $fecha = date('YmdHis');
                    $destino = 'assets/images/productos/' . $fecha . '.jpg';
                    // Si existe
                } else if (!empty($fotoActual) && empty($nombreFoto)) {
                    $destino = $fotoActual;
                }

                // Si el id del input tipo hidden esta vacio, es decir se registra el usuario
                if ($id == '') {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaCodigo = $this->model->getValidar('codigo', $codigo, 'registrar', 0);
                    if (empty($verificaCodigo)) {
                        $verificaDescripcion = $this->model->getValidar('descripcion', $descripcion, 'registrar', 0);
                        if (empty($verificaDescripcion)) {
                            // Registra el usuario
                            $data = $this->model->registrarProducto($codigo, $descripcion, $precio_compra, $precio_venta, $cantidad, $id_medida, $id_categoria, $destino);
                            if ($data > 0) {
                                if (!empty($nombreFoto)) {
                                    move_uploaded_file($tmp, $destino);
                                }
                                $res = array('msg' => 'PRODUCTO REGISTRADO', 'type' => 'success');
                            } else {
                                $res = array('msg' => 'ERROR AL REGISTRAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL PRODUCTO DEBE SER UNICO', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'EL CODIGO DEBE SER UNICO', 'type' => 'warning');
                    }
                    // ACTUALIZAR USUARIO
                } else {
                    // Valida si ya existen los datos en la bd (correo)
                    $verificaProducto = $this->model->getValidar('codigo', $codigo, 'actualizar', $id);
                    if (empty($verificaProducto)) {
                        $verificaDescripcion = $this->model->getValidar('descripcion', $descripcion, 'actualizar', $id);
                        if (empty($verificaDescripcion)) {
                            // Actualiza el usuario
                            $data = $this->model->actualizarProducto($codigo, $descripcion, $precio_compra, $precio_venta, $cantidad, $id_medida, $id_categoria, $destino, $id);
                            if ($data > 0) {
                                if (!empty($nombreFoto)) {
                                    move_uploaded_file($tmp, $destino);
                                }
                                $res = array('msg' => 'PRODUCTO ACTUALIZADO', 'type' => 'success');
                            } else {
                                $res = array('msg' => 'ERROR AL ACTUALIZAR', 'type' => 'error');
                            }
                        } else {
                            $res =  array('msg' => 'EL PRODUCTO DEBE SER UNICO', 'type' => 'warning');
                        }
                    } else {
                        $res =  array('msg' => 'EL CODIGO DEBE SER UNICO', 'type' => 'warning');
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
                    $res = array('msg' =>   'PRODUCTO ESTA DE BAJA', 'type' => 'success');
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
        $data['title'] = 'Productos Inactivos';
        $data['script'] = 'productosInactivos.js';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // usuarios :  ruta
        // index  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('productos', 'inactivos', $data);
    }


    // Listar usuarios
    public function listarInactivos()
    {
        // De la instancia model llamamos a la funcion para obtener todos las medidas inactivas
        $data = $this->model->getProductos(0);
        // Recorrer la data
        for ($i = 0; $i < count($data); $i++) {
            //if ($data[$i]['estado'] == 0){
            $data[$i]['estado'] = '<span class="badge bg-danger">INACTIVO</span>';
            //}
            // Pintar los botones de Eliminar / Editar 
            $data[$i]['acciones'] = '<div>
                                          <button class="btn btn-danger" type="button" onclick="restaurarProducto(' . $data[$i]['id_producto'] . ')"><i class="fa-solid fa-user-check"></i></button>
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
                    $res = array('msg' =>   'PRODUCTO DE ALTA', 'type' => 'success');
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


    // Buscar por codigo de producto (Compras)
    public function buscarPorCodigo($valor)
    {
        $array = array('estado' =>false, 'datos' => '');
        $data = $this->model->buscarPorCodigo($valor);
        if(!empty($data)){
            $array['estado'] = true;
            $array['datos'] = $data;
        }
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
    }


    // Buscar por npmbre de producto (Compras)
    public function buscarPorNombre()
    {
        $array = array();
        $valor = strClean($_GET['term']);
        $data = $this->model->buscarPorNombre($valor);
        foreach ($data as $row) {
            $result['id_producto'] = $row['id_producto'];
            $result['label'] = $row['codigo'] . ' | ' . $row['descripcion'];
            $result['stock'] = $row['cantidad'];
            array_push($array, $result);
        }
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
    }

    // Mostrar productos desde localStorage
    public function mostrarDatos()
    {
        // Recuperar los datos
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $array['producto'] = array();
        $totalCompra = 0;
        $totalVenta = 0;
        if (!empty($datos)) {
            foreach ($datos as $producto) {
                $result = $this->model->obtener($producto['id']);
                $data['id'] = $result['id_producto'];
                $data['nombre'] = $result['descripcion'];
                $data['precioCompra'] = $result['precio_compra'];
                $data['precioVenta'] = $result['precio_venta'];
                $data['cantidad'] = $producto['cantidad'];
                $subtotalCompra = $result['precio_compra'] * $producto['cantidad'];
                $subtotalVenta = $result['precio_venta'] * $producto['cantidad'];
                $data['subtotalCompra'] = number_format($subtotalCompra, 2);
                $data['subtotalVenta'] = number_format($subtotalVenta, 2);
                array_push($array['producto'], $data);
                $totalCompra += $subtotalCompra;
                $totalVenta += $subtotalVenta;
            }
        }
        $array['totalCompra'] = number_format($totalCompra, 2);
        $array['totalVenta'] = number_format($totalVenta, 2);
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
        die();
    }




    // REPORTE DE EXCEL PRODUCTOS
    public function reporteEXCEL(){
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator($_SESSION['nombre_usuario']);
        $spreadsheet->getProperties()->setTitle("Listado de Productos");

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
        $productos = $this->model->getProductos(1);
        foreach ($productos as $producto) {
            $hojaActiva->setCellValue('A'.$fila, $producto['descripcion']);
            $hojaActiva->setCellValue('B'.$fila, $producto['cantidad']);
            $hojaActiva->setCellValue('C'.$fila, $producto['precio_compra']);
            $hojaActiva->setCellValue('D'.$fila, $producto['precio_venta']);
            $hojaActiva->setCellValue('E'.$fila, $producto['categoria']);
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
        header('Content-Disposition: attachment;filename="productos.xlsx"');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
    }


    function generarBarcode() {
        
        $data['productos'] = $this->model->getProductos(1);
        $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
    
        $ruta = 'assets/images/barcode/';
        foreach ($data['productos'] as $producto) {
            file_put_contents($ruta. $producto['id_producto']. '.png', $generator->getBarcode($producto['codigo'], $generator::TYPE_CODE_128, 3, 50));   
        }

        ob_start();
        // Titulo
        $data['title'] = 'Barcode';
       
        $this->instanciaViews->getViews('reportes', 'barcode', $data);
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
        $dompdf->stream('barcode.pdf', array('Attachment' => false));
    }

}
