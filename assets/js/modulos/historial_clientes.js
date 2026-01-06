

let tblClientes;
// Obtener los elementos id de formulario / boton
const formulario = document.querySelector('#formulario');

const boton = document.querySelector('#btnAccion');
const botonNuevo = document.querySelector('#btnNuevo');

// Obtener los elementos id del formulario
const nombre = document.querySelector('#nombre');
const nit = document.querySelector('#nit');
const dpi = document.querySelector('#dpi');
const telefono = document.querySelector('#telefono');
const direccion = document.querySelector('#direccion');
const tipo_incumplimiento = document.querySelector('#tipo_incumplimiento');

const id = document.querySelector('#id');

// Obtener los elementos id de los mensajes de error
const errorNombre = document.querySelector('#errorNombre');
const errorNit = document.querySelector('#errorNit');
const errorDpi = document.querySelector('#errorDpi');
const errorTelefono = document.querySelector('#errorTelefono');
const errorDireccion = document.querySelector('#errorDireccion');
const errorTipoIncumplimiento = document.querySelector('#errorTipoIncumplimiento');


// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblClientes = $('#tblClientes').DataTable({
        ajax: {
            url: base_url + 'historial_cliente/listar',
            dataSrc: ''
        },
        columns: [
            { data: 'nombres' },
            { data: 'nit' },
            { data: 'dpi'},
            { data: 'telefono' },
            { data: 'direccion' },
            { data: 'tipo_incumplimiento'},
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
        errorDpi.textContent = '';
        errorTelefono.textContent = '';
        errorDireccion.textContent = '';

        // Validar campos del formulario 
        if (nombre.value == '') {
            errorNombre.textContent = 'NOMBRE ES REQUERIDO*';
        } else if (telefono.value == '') {
            errorTelefono.textContent = 'TELEFONO ES REQUERIDO*';
        } else if (direccion.value == '') {
            errorDireccion.textContent = 'DIRECCION ES REQUERIDO*';
        } else if (tipo_incumplimiento.value == '') {
            errorTipoIncumplimiento.textContent = 'TIPO INCUMPLIMIENTO ES REQUERIDO*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'historial_cliente/registrar';
            // Llamar a la funcion que esta en la ruta assets/js/funciones.js
            insertarRegistros(url, this, tblClientes, boton, false);
        }
    })
});



// Funcion eliminar Cliente
function eliminarCliente($idCliente) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        text: "El registro no será eliminado de forma permanente, solo cambiara su estado!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar Cliente!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Realizar peticion al servidor
            const url = base_url + 'historial_cliente/eliminar/' + $idCliente;

            // llamada a la funcion eliminarRegistro que se encuentra en assets/js/eliminarRegistros
            eliminarRegistros(url, tblClientes);
        }
    })
}


// Funcion obtener cliente a editar
function obtenerCliente($idCliente) {
    // Realizar peticion al servidor
    const url = base_url + 'historial_cliente/obtener/' + $idCliente;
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
            id.value = res.id_cliente;
            nombre.value = res.nombre;
            nit.value = res.nit;
            dpi.value = res.dpi;
            telefono.value = res.telefono;
            direccion.value = res.direccion;
            tipo_incumplimiento.value = res.tipo_incumplimiento;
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
