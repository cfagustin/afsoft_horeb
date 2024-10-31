
// Obtener elemento id de producto
/* Esta en el archivo busqueda.js
const buscarProductoCodigo = document.querySelector('#buscarProductoCodigo');
const buscarProductoNombre = document.querySelector('#buscarProductoNombre');
const barcode = document.querySelector('#barcode');
const nombre = document.querySelector('#nombre');
const containerCodigo = document.querySelector('#containerCodigo');
const containerNombre = document.querySelector('#containerNombre');
*/

const tblNuevaCompra = document.querySelector('#tblNuevaCompra tbody');
/*Esta en el archivo busqueda.js
const total = document.querySelector('#total');
*/

/*Esta en el archivo busqueda.js
let listarCarrito, tblHistorial;
*/

// Obtener elemento id de proveedores
const buscarProveedor = document.querySelector('#buscarProveedor');
const idProveedor = document.querySelector('#idProveedor');
const nit = document.querySelector('#nit');
const direccion = document.querySelector('#direccion');

/*Esta en el archivo busqueda.js
const btnAccion = document.querySelector('#btnAccion');
*/

const serie = document.querySelector('#serie');

/*Esta en el archivo busqueda.js
const desde = document.querySelector('#desde');
const hasta = document.querySelector('#hasta');
*/

// ################################################################


document.addEventListener('DOMContentLoaded', function () {
    /** Esta en el archivo busqueda.js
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
            agregarProducto(ui.item.id_producto, 1);
            buscarProductoNombre.value = '';
            buscarProductoNombre.focus();
            return false;
        }
    });
    **/

    // Autocompletar buscar proveedores
    $("#buscarProveedor").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: base_url + 'Proveedores/buscarPorNombre',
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
            buscarProveedor.value = ui.item.nombre
            nit.value = ui.item.nit;
            direccion.value = ui.item.direccion;
            idProveedor.value = ui.item.id_proveedor;
        }
    });

    // Cargar datos
    mostrarProductos();



    // GENERAR COMPRA 
    btnAccion.addEventListener('click', function () {
        // Validar producto agregados
        // Obtenemos la tabla y sus filas
        const filas = document.querySelectorAll('#tblNuevaCompra tr').length;
        if (filas < 2) {
            alertaPersonalizada('warning', 'NO HAY PRODUCTOS EN LA COMPRA');
            return;
            // Validar campos del proveedor
        } else if (idProveedor.value == '' && nit.value == '' && direccion.value == '') {
            // alerta
            alertaPersonalizada('warning', 'DATOS PROVEEDOR REQUERIDO');
            return;
        } else if (serie.value == '') {
            alertaPersonalizada('warning', 'LA SERIE ES REQUERIDO');
            return;
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'compras/registrarCompra';
            // Crear instancia del objeto XMLHttpRequest
            const http = new XMLHttpRequest();
            // Abrir una conexion de tipo POST - GET
            http.open('POST', url, true);
            // Enviar datos al servidor | Enviando los productos que se tiene en el localStorage
            http.send(JSON.stringify({
                productos: listarCarrito,
                idProveedor: idProveedor.value,
                serie: serie.value,

            }));
            // Verificar estados
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    //console.log(this.responseText);
                    alertaPersonalizada(res.type, res.msg);
                    if (res.type == 'success') {
                        // Limpiar localStorage
                        localStorage.removeItem(nombreKey);
                        setTimeout(() => {
                            // Alerta para imprimir factura o ticked
                            Swal.fire({
                                title: 'Que tipo de Reporte deseas Generar?',
                                showDenyButton: true,
                                showCancelButton: true,
                                confirmButtonText: 'Ticket',
                                denyButtonText: `Factura`,
                              }).then((result) => {
                                /* Read more about isConfirmed, isDenied below */
                                if (result.isConfirmed) {
                                  // TICKET
                                  const ruta = base_url + 'compras/reporte/ticket/'+res.compraID;
                                  window.open(ruta, '_blank');
                                } else if (result.isDenied) {
                                  // FACTURA
                                  const ruta = base_url + 'compras/reporte/factura/'+res.compraID;
                                  window.open(ruta, '_blank');
                                }
                                 // Recarga la pagina
                                window.location.reload();
                              })
                            //window.open(ruta, '_blank');
                        }, 2000);
                    }
                }
            }
        }


    })


    // Cargar datos a la tabla Historial
    tblHistorial = $('#tblHistorial').DataTable({
        ajax: {
            url: base_url + 'Compras/listarHistorial',
            dataSrc: ''
        },
        columns: [
            { data: 'fecha' },
            { data: 'hora' },
            { data: 'total' },
            { data: 'nombre'},
            { data: 'serie' },
            { data: 'acciones' }
        ],
        language: {
            url: base_url + 'assets/js/espanol.json'
        },
        dom,
        buttons,
        responsive: true,
        order: [[0, 'desc']]
    });


    /**Esta en el archivo busqueda.js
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
    **/

})


/** Esta en el archivo busqueda.js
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
            agregarProducto(res.id_producto, 1);
            buscarProductoCodigo.value = '';
            buscarProductoCodigo, focus();
        }
    }
}

// Agregar productos localStorage
function agregarProducto(id_producto, cantidad) {
    if (localStorage.getItem(nombreKey) == null) {
        listarCarrito = [];
    } else {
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
    listarCarrito.push({
        id: id_producto,
        cantidad: cantidad
    })
    localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
    alertaPersonalizada('success', 'PRODUCTO AGREGADO');
    mostrarProductos();

}
*/


// Mostrar Productos
function mostrarProductos() {
    if (localStorage.getItem(nombreKey) != null) {
        // Realizar peticion al servidor
        const url = base_url + 'Productos/mostrarDatos';
        // Crear instancia del objeto XMLHttpRequest
        const http = new XMLHttpRequest();
        // Abrir una conexion de tipo POST - GET
        http.open('POST', url, true);
        // Enviar datos al servidor
        http.send(
            JSON.stringify(listarCarrito)
        );
        // Verificar estados
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                const res = JSON.parse(this.responseText);
                let html = '';
                if (res.producto.length) {
                    res.producto.forEach(prod => {
                        html += `<tr>
                                    <td>${prod.nombre}</td>
                                    <td>${prod.precioCompra}</td>
                                    <td width="100"><input type="number" class="form-control aumentarCantidad"  data-id="${prod.id}" value="${prod.cantidad}" placeholder="cantidad"></td>
                                    <td>${prod.subtotalCompra}</td>
                                    <td><button class="btn btn-danger btnEliminar" data-id="${prod.id}" type="button"><i class="fas fa-times"></i></button></td>
                                </tr>`;
                    });
                    tblNuevaCompra.innerHTML = html;
                    //total.value = res.totalCompra;
                    total.value = res.totalCompra.replace(/,/g, "");


                    eliminarProducto();
                    aumentarCantidadProducto();
                } else {
                    tblNuevaCompra.innerHTML = '';
                    total.value = '';
                }
            }
        }
    } else {
        tblNuevaCompra.innerHTML = `<tr>
                                        <td colspan="4" class="text-center  ">NO HAY PRODUCTOS A LA COMPRA</td>
                                    </tr>`;
    }
}


/** Esta en el archivo busqueda.js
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
    for (let i = 0; i < lista.length; i++) {
        lista[i].addEventListener('change', function (e) {
            // Obtener el atributo declarado en le button (data-id="${prod.id}")
            let idProd = lista[i].getAttribute('data-id');
            //
            let cantidad = lista[i].value;
            aumentarCantidad(idProd, cantidad);
        })
    }
}

// Quitar producto de la tabla
function aumentarCantidad(idProducto, cantidad) {
    for (let i = 0; i < listarCarrito.length; i++) {
        if (listarCarrito[i]['id'] == idProducto) {
            listarCarrito[i]['cantidad'] = cantidad
        }
    }
    localStorage.setItem(nombreKey, JSON.stringify(listarCarrito));
    mostrarProductos();
}
**/


// Ver reporte compra
function verReporte($idCompra){
    Swal.fire({
        title: 'Que tipo de Reporte deseas Generar?',
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: 'Ticket',
        denyButtonText: 'Factura',
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
          // TICKET
          const ruta = base_url + 'compras/reporte/ticket/'+ $idCompra;
          window.open(ruta, '_blank');
        } else if (result.isDenied) {
          // FACTURA
          const ruta = base_url + 'compras/reporte/factura/'+ $idCompra;
          window.open(ruta, '_blank');
        }
      })
}

//Anular compra
function anularCompra($idCompra){
    Swal.fire({
        title: 'Esta seguro de anular la Compra?',
        text: "El stock de los productos cambiará!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Anular!'
      }).then((result) => {
        if (result.isConfirmed){
            const url = base_url + 'Compras/anular/'+$idCompra;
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
                    alertaPersonalizada(res.type, res.msg);
                    if (res.type == 'success') {
                        tblHistorial.ajax.reload();
                    }
                }
            }
        }
      })
}



// funcion de alerta personalizada
function alertaPersonalizada(type, msg) {
    Swal.fire({
        toast: true,
        position: 'bottom-right',
        icon: type,
        title: msg,
        showConfirmButton: false,
        timer: 2000
    })
}
