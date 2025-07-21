

let tblProductos;
// Obtener los elementos id de formulario / boton
const formulario = document.querySelector('#formulario');

const boton = document.querySelector('#btnAccion');
const botonNuevo = document.querySelector('#btnNuevo');

// Obtener los elementos id del formulario
const codigo = document.querySelector('#codigo');
const descripcion = document.querySelector('#descripcion');
const precioCompra = document.querySelector('#precio_compra');
const precioVenta = document.querySelector('#precio_venta');
const stock = document.querySelector('#stock');
const medida = document.querySelector('#medida');
const categoria = document.querySelector('#categoria');
const foto = document.querySelector('#foto');
const foto_actual = document.querySelector('#foto_actual');
const containerPreview = document.querySelector('#containerPreview');

const id = document.querySelector('#id');

// Obtener los elementos id de los mensajes de error
const errorCodigo = document.querySelector('#errorCodigo');
const errorDescripcion = document.querySelector('#errorDescripcion');
const errorPrecioCompra = document.querySelector('#errorPrecioCompra');
const errorPrecioVenta = document.querySelector('#errorPrecioVenta');
const errorStock = document.querySelector('#errorStock');
const errorMedida = document.querySelector('#errorMedida');
const errorCategoria = document.querySelector('#errorCategoria');
const errorFoto = document.querySelector('#errorFoto');



// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblProductos = $('#tblProductos').DataTable({
        ajax: {
            url: base_url + 'productos/listar',
            dataSrc: ''
        },
        columns: [
            { data: 'codigo' },
            { data: 'descripcion' },
            { data: 'precio_compra' },
            { data: 'precio_venta' },
            { data: 'cantidad'},
            { data: 'medida' },
            { data: 'categoria' },
            { data: 'foto' },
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

    // Vista previa Imagen
    foto.addEventListener('change', function(e){
        foto_actual.value ='';
        if(e.target.files[0].type == 'image/png' || e.target.files[0].type == 'image/jpg' || e.target.files[0].type == 'image/jpeg'){
            const url = e.target.files[0];
            const urlTmp = URL.createObjectURL(url);
            containerPreview.innerHTML = `<img class="img-thumbnail" src="${urlTmp}" >
            <button class="btn btn-danger" type="button" onclick="eliminarImg()"><i class="fa-solid fa-trash"></i></button>`;
        }else{
            //alertaPersonalizada('warning', 'EL TIPO DE IMAGEN PERMITIDO (png/jpg/jpeg)');
            foto.value = '';
            Swal.fire({
                toast: true,
                position: 'bottom-right',
                icon: 'warning',
                title: 'NO ES UN TIPO DE IMAGEN PERMITIDO (PNG/JPG/JPEG)',
                showConfirmButton: false,
                timer: 2000
            })
        }
    })

    // Registrar datos productos
    formulario.addEventListener('submit', function (e) {
        e.preventDefault();

        // Limpiar mensajes de error
        errorCodigo.textContent = '';
        errorDescripcion.textContent = '';
        errorPrecioCompra.textContent = '';
        errorPrecioVenta.textContent = '';
        errorStock.textContent = '';
        errorMedida.textContent = '';
        errorCategoria.textContent = '';

        // Validar campos del formulario 
        if (codigo.value == '') {
            errorCodigo.textContent = 'CODIGO ES REQUERIDO*';
        } else if (descripcion.value == '') {
            errorDescripcion.textContent = 'DESCRIPCION ES REQUERIDO*';
        }else if (precioCompra.value == '') {
            errorPrecioCompra.textContent = 'PRECIO COMPRA ES REQUERIDO*';
        } else if (precioVenta.value == '') {
            errorPrecioVenta.textContent = 'PRECIO VENTA ES REQUERIDO*';
        }else if (stock.value == '') {
            errorStock.textContent = 'STOCK ES REQUERIDO*';
        } else if (medida.value == '') {
            errorMedida.textContent = 'SELECCIONA LA MEDIDA*';
        } else if (categoria.value == '') {
            errorCategoria.textContent = 'SELECCIONA LA CATEGORIA*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'Productos/registrar';
            // Llamar a la funcion que esta en la ruta assets/js/funciones.js
            insertarRegistros(url, this, tblProductos, boton, false);
            limpiarCampos();
        }
    })
});



// Funcion eliminar Producto
function eliminarProducto($idProducto) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        text: "El registro no será eliminado de forma permanente, solo cambiara su estado!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar Producto!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Realizar peticion al servidor
            const url = base_url + 'Productos/eliminar/' + $idProducto;

            // llamada a la funcion eliminarRegistro que se encuentra en assets/js/eliminarRegistros
            eliminarRegistros(url, tblProductos);
        }
    })
}


// Funcion obtener producto a editar
function obtenerProducto($idProducto) {
    // Realizar peticion al servidor
    const url = base_url + 'Productos/obtener/' + $idProducto;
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
            id.value = res.id_producto;
            codigo.value = res.codigo;
            descripcion.value = res.descripcion;
            precioCompra.value = res.precio_compra;
            precioVenta.value = res.precio_venta;
            stock.value = res.cantidad;
            medida.value = res.id_medida;
            categoria.value = res.id_categoria;
            foto_actual.value  = res.foto;
            containerPreview.innerHTML = `<img class="img-thumbnail" src="${base_url+res.foto}" >
            <button class="btn btn-danger" type="button" onclick="eliminarImg()"><i class="fa-solid fa-trash"></i></button>`
            boton.textContent = 'Actualizar';
            const firstTabEl = document.querySelector('#nav-tab button:last-child');
            const firstTab = new bootstrap.Tab(firstTabEl);
            firstTab.show();
        }
    }
}

// Eliminar imagen
function eliminarImg(){
    foto.value = '';
    containerPreview.innerHTML = '';
    foto_actual.value = '';
}



// funcion limpiar campos 
function limpiarCampos(){
    id.value = '';
    boton.textContent = 'Guardar';
    formulario.reset();
    producto.focus();
    foto.value = '';
    eliminarImg();
}
