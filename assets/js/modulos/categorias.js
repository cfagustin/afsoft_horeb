

let tblCategorias;
// Obtener los elementos id de formulario / boton
const formulario = document.querySelector('#formulario');

const boton = document.querySelector('#btnAccion');
const botonNuevo = document.querySelector('#btnNuevo');

// Obtener los elementos id del formulario
const categoria = document.querySelector('#categoria');
const id = document.querySelector('#id');

// Obtener los elementos id de los mensajes de error
const errorCategoria = document.querySelector('#errorCategoria');



// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblCategorias = $('#tblCategorias').DataTable({
        ajax: {
            url: base_url + 'categorias/listar',
            dataSrc: ''
        },
        columns: [
            { data: 'categoria' },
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
        errorCategoria.textContent = '';
    
        // Validar campos del formulario 
        if (categoria.value == '') {
            errorCategoria.textContent = 'CATEGORIA ES REQUERIDO*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'Categorias/registrar';
            // Llamar a la funcion que esta en la ruta assets/js/funciones.js
            insertarRegistros(url, this, tblCategorias, boton, false);
        }
    })
});



// Funcion eliminar Categoria
function eliminarCategoria($idCategoria) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        text: "El registro no será eliminado de forma permanente, solo cambiara su estado!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar Categoria!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Realizar peticion al servidor
            const url = base_url + 'Categorias/eliminar/' + $idCategoria;

            // llamada a la funcion eliminarRegistro que se encuentra en assets/js/eliminarRegistros
            eliminarRegistros(url, tblCategorias);
        }
    })
}


// Funcion obtener categoria a editar
function obtenerCategoria($idCategoria) {
    // Realizar peticion al servidor
    const url = base_url + 'Categorias/obtener/' + $idCategoria;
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
            id.value = res.id_categoria;
            categoria.value = res.categoria;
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
    categoria.focus();
}
