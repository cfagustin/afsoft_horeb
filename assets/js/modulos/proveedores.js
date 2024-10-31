

let tblProveedores;
// Obtener los elementos id de formulario / boton
const formulario = document.querySelector('#formulario');

const boton = document.querySelector('#btnAccion');
const botonNuevo = document.querySelector('#btnNuevo');

// Obtener los elementos id del formulario
const nit = document.querySelector('#nit');
const nombre = document.querySelector('#nombre');
const telefono = document.querySelector('#telefono');
const correo = document.querySelector('#correo');
const direccion = document.querySelector('#direccion');

const id = document.querySelector('#id');

// Obtener los elementos id de los mensajes de error
const errorNit = document.querySelector('#errorNit');
const errorNombre = document.querySelector('#errorNombre');
const errorTelefono = document.querySelector('#errorTelefono');
const errorCorreo = document.querySelector('#errorCorreo');
const errorDireccion = document.querySelector('#errorDireccion');



// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblProveedores = $('#tblProveedores').DataTable({
        ajax: {
            url: base_url + 'proveedores/listar',
            dataSrc: ''
        },
        columns: [
            { data: 'nit' },
            { data: 'nombre' },
            { data: 'telefono' },
            { data: 'correo' },
            { data: 'direccion' },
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
        errorNit.textContent = '';
        errorNombre.textContent = '';
        errorTelefono.textContent = '';
        errorCorreo.textContent = '';
        errorDireccion.textContent = '';

        // Validar campos del formulario 
        if (nit.value == '') {
            errorNit.textContent = 'NIT ES REQUERIDO*';
        } else if (nombre.value == '') {
            errorNombre.textContent = 'NOMBRE ES REQUERIDO*';
        } else if (telefono.value == '') {
            errorTelefono.textContent = 'TELEFONO ES REQUERIDO*';
        } else if (correo.value == '') {
            errorCorreo.textContent = 'CORREO ES REQUERIDO*';
        } else if (direccion.value == '') {
            errorDireccion.textContent = 'DIRECCION ES REQUERIDO*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'Proveedores/registrar';
            // Llamar a la funcion que esta en la ruta assets/js/funciones.js
            insertarRegistros(url, this, tblProveedores, boton, false);
        }
    })
});



// Funcion eliminar Proveedor
function eliminarProveedor($idProveedor) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        text: "El registro no será eliminado de forma permanente, solo cambiara su estado!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar Proveedor!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Realizar peticion al servidor
            const url = base_url + 'Proveedores/eliminar/' + $idProveedor;

            // llamada a la funcion eliminarRegistro que se encuentra en assets/js/eliminarRegistros
            eliminarRegistros(url, tblProveedores);
        }
    })
}


// Funcion obtener proveedor a editar
function obtenerProveedor($idProveedor) {
    // Realizar peticion al servidor
    const url = base_url + 'Proveedores/obtener/' + $idProveedor;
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
            id.value = res.id_proveedor;
            nit.value = res.nit;
            nombre.value = res.nombre;
            telefono.value = res.telefono;
            correo.value = res.correo;
            direccion.value = res.direccion;
            boton.textContent = 'Actualizar';
            const firstTabEl = document.querySelector('#nav-tab button:last-child');
            const firstTab = new bootstrap.Tab(firstTabEl);
            firstTab.show();
        }
    }
}



// funcion limpiar campos 
function limpiarCampos() {
    id.value = '';
    boton.textContent = 'Guardar';
    formulario.reset();
    nit.focus();
}
