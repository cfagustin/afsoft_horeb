




// Obtener elemento id de producto
const buscarProductoCodigo = document.querySelector('#buscarProductoCodigo');
const buscarProductoNombre = document.querySelector('#buscarProductoNombre');
const barcode = document.querySelector('#barcode');
const nombre = document.querySelector('#nombre');
const containerCodigo = document.querySelector('#containerCodigo');
const containerNombre = document.querySelector('#containerNombre');

const btnAccion = document.querySelector('#btnAccion');

const total = document.querySelector('#total');

// Filtro por rango de fechas
const desde = document.querySelector('#desde');
const hasta = document.querySelector('#hasta');

let listarCarrito, tblHistorial;

document.addEventListener('DOMContentLoaded', function () {
    // Validar si ya se tiene algun producto en localstorage
    if (localStorage.getItem(nombreKey) != null) {
        listarCarrito = JSON.parse(localStorage.getItem(nombreKey));
    }


    // Mostar campo de busqueda nombre
    nombre.addEventListener('click', function () {
        containerCodigo.classList.add('d-none');
        containerNombre.classList.remove('d-none');
        buscarProductoNombre.value = '';
        buscarProductoNombre.focus();
    })

    // Mostar campo de busqueda codigo
    barcode.addEventListener('click', function () {
        containerNombre.classList.add('d-none');
        containerCodigo.classList.remove('d-none');
        buscarProductoCodigo.value = '';
        buscarProductoCodigo.focus();
    })


    // Asignacion del evento al buscador
    buscarProductoCodigo.addEventListener('keyup', function (e) {
        // Presionado la tecla enter
        if (e.keyCode == 13) {
            buscar(e.target.value);
        }
        return;
    })

    // Autocompletar buscar producto
    $("#buscarProductoNombre").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: base_url + 'Productos/buscarPorNombre',
                dataType: "json",
                data: {
                    term: request.term
                },
                success: function (data) {
                    response(data);
                }
            });
        },
        minLength: 2,
        select: function (event, ui) {
            agregarProducto(ui.item.id_producto, 1, ui.item.stock);
            buscarProductoNombre.value = '';
            buscarProductoNombre.focus();
            return false;
        }
    });

    // Filtro por rango de fecha
    desde.addEventListener('change', function(){
        tblHistorial.draw();
    })

    // Filtro por rango de fecha 
    hasta.addEventListener('change', function(){
        tblHistorial.draw();
    })
    // Filtrar compras por rango de fechas
    $.fn.dataTable.ext.search.push(
        function (settings, data, dataIndex) {
            var FilterStart = desde.value;
            var FilterEnd = hasta.value;
            var DataTableStart = data[0].trim();
            var DataTableEnd = data[0].trim();
            if (FilterStart == '' || FilterEnd == '') {
                return true;
            }
            if (DataTableStart >= FilterStart && DataTableEnd <= FilterEnd) {
                return true;
            } else {
                return false;
            }
    
    });

})




//###############################################################################################3

function buscar(valor) {
    // Realizar peticion al servidor
    const url = base_url + 'Productos/buscarPorCodigo/' + valor;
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
            if(res.estado){
                agregarProducto(res.datos.id_producto, 1, res.datos.cantidad);
            }else{
                alertaPersonalizada('warning', 'PRODUCTO NO EXISTE');
            }
            buscarProductoCodigo.value = '';
            buscarProductoCodigo, focus();
        }
    }
}

// Agregar productos localStorage
function agregarProducto(id_producto, cantidad, stock) {
    if (localStorage.getItem(nombreKey) == null) {
        listarCarrito = [];
    } else {
        // Validar si es compra o venta
        if(nombreKey === 'posVenta'){
            let cantidadAgregada = 0;
            for (let i = 0; i < listarCarrito.length; i++) {
                if (listarCarrito[i]['id'] == id_producto) {
                    cantidadAgregada = parseInt(listarCarrito[i]['cantidad']) + parseInt(cantidad);
                }
            }

            // validar stock
            if(cantidadAgregada > stock){
                alertaPersonalizada('warning', 'STOCK NO DISPONIBLE');
                return;
            }
        }
        // validar stock
        if(stock <= 0){
            alertaPersonalizada('warning', 'STOCK NO DISPONIBLE');
            return;
        }else{
            for (let i = 0; i < listarCarrito.length; i++) {
                if (listarCarrito[i]['id'] == id_producto) {
                    listarCarrito[i]['cantidad'] = (parseInt(listarCarrito[i]['cantidad']) + 1)
                    localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
                    alertaPersonalizada('success', 'PRODUCTO AGREGADO');
                    mostrarProductos();
                    return;
                }
            }
        }
    }
    listarCarrito.push({
        id: id_producto,
        cantidad: cantidad
    })
    if(stock <= 0){
        alertaPersonalizada('warning', 'STOCK NO DISPONIBLE');
        return;
    }else{
        localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
        alertaPersonalizada('success', 'PRODUCTO AGREGADO');
        mostrarProductos();
    }

}




// Agregar evento click para eliminar producto 
function eliminarProducto() {
    // Obtener la clase btnEliminar
    let lista = document.querySelectorAll('.btnEliminar');
    for (let i = 0; i < lista.length; i++) {
        lista[i].addEventListener('click', function () {
            // Obtener el atributo declarado en le button (data-id="${prod.id}")
            let idProd = lista[i].getAttribute('data-id');
            quitarProducto(idProd);
        })
    }
}

// Quitar producto de la tabla
function quitarProducto(idProducto) {
    for (let i = 0; i < listarCarrito.length; i++) {
        if (listarCarrito[i]['id'] == idProducto) {
            listarCarrito.splice(i, 1);
        }
    }
    localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
    alertaPersonalizada('warning', "PRODUCTO ELIMINADO");
    mostrarProductos();
}


// Agregar evento change para aumentar la cantidad de producto 
function aumentarCantidadProducto() {
    // Obtener la clase btnEliminar
    let lista = document.querySelectorAll('.aumentarCantidad');
    console.log("LISTA: ",lista);
    for (let i = 0; i < lista.length; i++) {
        lista[i].addEventListener('change', function (e) {
            // Obtener el atributo declarado en le button (data-id="${prod.id}")
            let idProd = lista[i].getAttribute('data-id');
            console.log("dentro: ",lista[i]);
            //
            let cantidad = lista[i].value;
            aumentarCantidad(idProd, cantidad);
        })
    }
}

// Quitar producto de la tabla
function aumentarCantidad(idProducto, cantidad) {
    if(nombreKey === 'posVenta' || nombreKey === 'posReservaciones'){
        const url = base_url + 'Ventas/validarStock/'+idProducto;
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
                console.log("STOCK: ",res.cantidad);
                console.log("CANT INGRESADA: ",cantidad);
                $cantidadStock = parseInt(res.cantidad);
                $cantidadIngresada = parseInt(cantidad);
                if($cantidadStock >= $cantidadIngresada){
                    for (let i = 0; i < listarCarrito.length; i++) {
                        if (listarCarrito[i]['id'] == idProducto) {
                            listarCarrito[i]['cantidad'] = cantidad
                        }
                    }
                    localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
                }else{
                    alertaPersonalizada('warning', 'STOCK NO DISPONIBLE');
                }
                mostrarProductos();
                return;
            }
        }
    }else{
        for (let i = 0; i < listarCarrito.length; i++) {
            if (listarCarrito[i]['id'] == idProducto) {
                listarCarrito[i]['cantidad'] = cantidad
            }
        }
        localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
        mostrarProductos();
    }
}