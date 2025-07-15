
let tblUsuarios;
// Obtener id de los campos input
const formulario = document.querySelector('#formulario');
const nombres = document.querySelector('#nombres');
const apellidos = document.querySelector('#apellidos');
const telefono = document.querySelector('#telefono');
const correo = document.querySelector('#correo');
const direccion = document.querySelector('#direccion');
const clave = document.querySelector('#clave');
const rol = document.querySelector('#rol');


// Mostrar errores
const errorNombres = document.querySelector('#errorNombres');
const errorApellidos = document.querySelector('#errorApellidos');
const errorTelefono = document.querySelector('#errorTelefono');
const errorCorreo = document.querySelector('#errorCorreo');
const errorDireccion = document.querySelector('#errorDireccion');
const errorClave = document.querySelector('#errorClave');
const errorRol = document.querySelector('#errorRol');

// Obtener id de boton 
const boton = document.querySelector('#btnAccion');
const botonNuevo = document.querySelector('#btnNuevo');
// Obtener id del usuario 
const idUser = document.querySelector('#id');

// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos usuarios 
    tblUsuarios = $('#tblUsuarios').DataTable({
        ajax: {
            url: base_url + 'usuarios/listar',
            dataSrc: ''
        },
        columns: [
            { data: 'nombre_completo' },
            { data: 'telefono' },
            { data: 'correo' },
            { data: 'direccion' },
            { data: 'rol' },
            { data: 'acciones' }
        ],
        language: {
            url: base_url + 'assets/js/espanol.json'
        },
        dom,
        buttons,
        responsive: true,
        order: [[0, 'asc']]
    });

    // Limpiar campos 
    botonNuevo.addEventListener('click', function(e){
       limpiarCampos();
    })


    // Registrar datos usuarios
    formulario.addEventListener('submit', function (e) {
        e.preventDefault();

        // Limpiar mensajes de error
        errorNombres.textContent = '';
        errorApellidos.textContent = '';
        errorTelefono.textContent = '';
        errorCorreo.textContent = '';
        errorDireccion.textContent = '';
        errorClave.textContent = '';
        errorRol.textContent = '';

        // Validar campos del formulario 
        if (nombres.value == '') {
            errorNombres.textContent = 'LOS NOMBRES SON REQUERIDO*';
        } else if (apellidos.value == '') {
            errorApellidos.textContent = 'LOS APELLIDOS SON REQUERIDO*';
        } else if (telefono.value == '') {
            errorTelefono.textContent = 'EL TELEFONO ES REQUERIDO*';
        } else if (correo.value == '') {
            errorCorreo.textContent = 'EL CORREO ES REQUERIDO*';
        } else if (direccion.value == '') {
            errorDireccion.textContent = 'LA DIRECCION ES REQUERIDO*';
        } else if (clave.value == '') {
            errorClave.textContent = 'LA CONSTRASEÑA ES REQUERIDO*';
        } else if (rol.value == '') {
            errorRol.textContent = 'EL ROL ES REQUERIDO*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'Usuarios/registrar';
            // Llamar a la funcion que esta en la ruta assets/js/funciones.js
            insertarRegistros(url, this, tblUsuarios, boton, true);
            /*
            // Crear formData: recuperar los datos de un formulario. this: es decir hace referencia al formulario
            const data = new FormData(this);
            // Crear instancia del objeto XMLHttpRequest
            const http = new XMLHttpRequest();
            // Abrir una conexion de tipo POST - GET.   true: es decir de tipo asincrona
            http.open('POST', url, true);
            // Enviar datos al servidor de forma asincrona
            http.send(data);
            // Verificar estados
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    Swal.fire({
                        toast: true,
                        position: 'bottom-right',
                        icon: res.type,
                        title: res.msg,
                        showConfirmButton: false,
                        timer: 2000
                    })
                    if (res.type == 'success') {
                        limpiarCampos();
                        tblUsuarios.ajax.reload();
                    }
                }
            }
            */
        }
    })
})



// Funcion eliminar Usuario
function eliminarUsuario($idUsuario) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        text: "El registro no será eliminado de forma permanente, solo cambiara su estado!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar Usuario!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Realizar peticion al servidor
            const url = base_url + 'Usuarios/eliminar/' + $idUsuario;
    
            // llamada a la funcion eliminarRegistro que se encuentra en assets/js/eliminarRegistros
            eliminarRegistros(url, tblUsuarios);
        }
    })
}


// Funcion obtener usuario a editar
function obtenerUsuario($idUsuario) {
    // Realizar peticion al servidor
    const url = base_url + 'Usuarios/obtener/' + $idUsuario;
    // Crear instancia del objeto XMLHttpRequest
    const http = new XMLHttpRequest();
    // Abrir una conexion de tipo POST - GET
    http.open('GET', url, true);
    // Enviar datos al servidor
    http.send();
    // Verificar estados
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            console.log(this.responseText);
            const res = JSON.parse(this.responseText);
            // Asigna los datos a los input del formulario
            idUser.value = res.id_usuario;
            nombres.value = res.nombres;
            apellidos.value = res.apellidos;
            telefono.value = res.telefono;
            correo.value = res.correo;
            direccion.value = res.direccion;
            rol.value = res.rol;
            clave.value = '000000';
            clave.setAttribute('readonly', 'readonly');
            boton.textContent = 'Actualizar';
            const firstTabEl = document.querySelector('#nav-tab button:last-child');
            const firstTab = new bootstrap.Tab(firstTabEl);
            firstTab.show();
        }
    }
}


// funcion limpiar campos 
function limpiarCampos(){
    idUser.value = '';
    boton.textContent = 'Guardar';
    clave.removeAttribute('readonly');
    formulario.reset();
    nombres.focus();
}
