<?php


// Heredar de la clase Controller
class Home extends Controller{

    // Se ejecuta al inicio de cada clase declarada
    public function __construct(){
        // Invocamos a un metodo constructor que existe en una clase padre 
        parent::__construct();
        // Iniciar la sesion
        session_start();
    }


    /*
    public function index($parametro){
        print_r($this->model->getDatos($parametro));
        
        // Se utiliza la instancia creada en Controller, a traves de la instancia se llama a la funcion getDatos que se encuentra en la carpeta (models)
        //$data = $this->model->getDatos($parametro);
        // Se utiliza la instancia creada en Controller, a traves de la instancia se llama a la funcion View que se encuentra en la carpeta (views)
        //$this->views->View('principal', 'login', $data);
    }
    */


    public function index(){
        // Agregar titulo en la pestaña de la pagina
        $data['title'] = 'Iniciar Sesión';
        // A traves de la instancia realizamos una llamada a la funcion que nos redireccionara a la vista correspondiente
        // principal :  ruta
        // login  :  nombreVista
        // data  :  datos que seran agregados en la pagina
        $this->instanciaViews->getViews('principal', 'login', $data);
    }


    // Valida campos del formulario de login
    public function validar(){
        // Valida que los campos usuario y clave estan definidos
        if(isset($_POST['usuario']) && isset($_POST['clave'])){
            // Valida que el campo usuario este vacio
            if(empty($_POST['usuario'])){
                $res = array('msg' => 'EL USUARIO ES REQUERIDO*', 'type' => 'warning');
            // Valida que el campo clave este vacio
            }else if (empty($_POST['clave'])){
                $res = array('msg' => 'LA CONTRASEÑA ES REQUERIDO*', 'type' => 'warning');
            }else{
                // Asignamos a las variables los campos correo y clave
                $usuario = strClean($_POST['usuario']);
                $clave =  strClean($_POST['clave']);

                // Asignamos en la variable $data la consulta, es decir nombre, correo y clave del usuario a ingresar
                $data = $this->model->getDatos($usuario);

                // Valida que la $data este vacia
                if(empty($data)){
                    $res = array('msg' => 'EL USUARIO NO ES EXISTE', 'type' => 'warning');
                }else{
                    // Valida si clave ingresada es correcta con la  clave registrada en bd
                    if(password_verify($clave, $data['clave'])){
                        // Crear sesion
                        $_SESSION['id_usuario'] = $data['id_usuario'];
                        $_SESSION['nombre_usuario'] = $data['nombres'];
                        $_SESSION['apellido_usuario'] = $data['apellidos'];
                        $_SESSION['perfil'] = $data['perfil'];
                        //
                        $res = array('msg' => 'DATOS CORRECTOS', 'type' => 'success');
                    }else{
                        $res = array('msg' => 'CONTRASEÑA INCORRECTA', 'type' => 'warning'); 
                    }
                }
            }
        }else{
            $res = array('msg' => 'ERROR DESCONOCIDO', 'type' => 'error'); 
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }
}

?>