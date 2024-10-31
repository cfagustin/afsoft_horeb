

let tblMedidas;
// Obtener los elementos id de formulario / boton
const formulario = document.querySelector('#formulario');

const boton = document.querySelector('#btnAccion');
const botonNuevo = document.querySelector('#btnNuevo');

// Obtener los elementos id del formulario
const medida = document.querySelector('#medida');
const nombre = document.querySelector('#nombre');
const id = document.querySelector('#id');

// Obtener los elementos id de los mensajes de error
const errorMedida = document.querySelector('#errorMedida');
const errorNombre = document.querySelector('#errorNombre');


// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblMedidas = $('#tblMedidas').DataTable({
        ajax: {
            url: base_url + 'medidas/listar',
            dataSrc: ''
        },
        columns: [
            { data: 'medida' },
            { data: 'nombre_corto' },
            { data: 'estado' },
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
    botonNuevo.addEventListener('click', function (e) {
        limpiarCampos();
    })


    // Registrar datos medidas
    formulario.addEventListener('submit', function (e) {
        e.preventDefault();

        // Limpiar mensajes de error
        errorMedida.textContent = '';
        errorNombre.textContent = '';

        // Validar campos del formulario 
        if (medida.value == '') {
            errorMedida.textContent = 'NOMBRES MEDIDAS SON REQUERIDO*';
        } else if (nombre.value == '') {
            errorNombre.textContent = 'NOMBRE CORTO SON REQUERIDO*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'Medidas/registrar';
            // Llamar a la funcion que esta en la ruta assets/js/funciones.js
            insertarRegistros(url, this, tblMedidas, boton, false);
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
});



// Funcion eliminar Medida
function eliminarMedida($idMedida) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        text: "El registro no será eliminado de forma permanente, solo cambiara su estado!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar Medida!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Realizar peticion al servidor
            const url = base_url + 'Medidas/eliminar/' + $idMedida;

            // llamada a la funcion eliminarRegistro que se encuentra en assets/js/eliminarRegistros
            eliminarRegistros(url, tblMedidas);
        }
    })
}


// Funcion obtener medida a editar
function obtenerMedida($idMedida) {
    // Realizar peticion al servidor
    const url = base_url + 'Medidas/obtener/' + $idMedida;
    // Crear instancia del objeto XMLHttpRequest
    const http = new XMLHttpRequest();
    // Abrir una conexion de tipo POST - GET
    http.open('GET', url, true);
    // Enviar datos al servidor
    http.send();
    // Verificar estados
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            // Asigna los datos a los input del formulario
            id.value = res.id_medida;
            medida.value = res.medida;
            nombre.value = res.nombre_corto;
            boton.textContent = 'Actualizar';
            const firstTabEl = document.querySelector('#nav-tab button:last-child');
            const firstTab = new bootstrap.Tab(firstTabEl);
            firstTab.show();
        }
    }
}



// funcion limpiar campos 
function limpiarCampos(){
    id.value = '';
    boton.textContent = 'Guardar';
    formulario.reset();
    medida.focus();
}
