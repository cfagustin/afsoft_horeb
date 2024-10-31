
const tblNuevaCotizacion = document.querySelector('#tblNuevaCotizacion tbody');

const nit = document.querySelector("#nit");
const direccion = document.querySelector("#direccion");
const idCliente = document.querySelector("#idCliente");
const fecha_evento = document.querySelector('#fecha_evento');
const hora_evento = document.querySelector('#hora_evento');
const metodo = document.querySelector('#metodo');
const descuento = document.querySelector('#descuento');
const validez = document.querySelector('#validez');
const evento = document.querySelector('#evento');


// se ejecuta por default
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos a la tabla Historial
    tblHistorial = $('#tblHistorial').DataTable({
        ajax: {
            url: base_url + 'Cotizaciones/listarHistorial',
            dataSrc: ''
        },
        columns: [
            { data: 'fecha_evento' },
            { data: 'hora_evento' },
            { data: 'total'},
            { data: 'nit'},
            { data: 'nombre'},
            { data: 'evento' },
            { data: 'serie' },
            { data: 'metodo'},
            { data: 'acciones' }
        ],
        language: {
            url: base_url + 'assets/js/espanol.json'
        },
        dom,
        buttons,
        responsive: true,
        order: [[6, 'ASC']]
    });

    //cargar productos del localstorage
    mostrarProductos();

    // Autocompletar buscar clientes
    $("#buscarCliente").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: base_url + 'Clientes/buscarPorNombre',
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
            buscarCliente.value = ui.item.nombre
            nit.value = ui.item.nit;
            direccion.value = ui.item.direccion;
            idCliente.value = ui.item.id_cliente;
        }
    });


    // GENERAR COTIZACION
    btnAccion.addEventListener('click', function () {
        // Validar producto agregados
        // Obtenemos la tabla y sus filas
        const filas = document.querySelectorAll('#tblNuevaCotizacion tr').length;
        if (filas < 2) {
            alertaPersonalizada('warning', 'NO HAY PRODUCTOS EN LA COTIZACIÓN');
            return;
            // Validar campos del proveedor
        } else if (fecha_evento.value == '') {
            alertaPersonalizada('warning', 'FECHA EVENTO REQUERIDO');
            return;
        } else if (hora_evento.value == '') {
            alertaPersonalizada('warning', 'HORA EVENTO REQUERIDO');
            return;
        } else if (idCliente.value == '' && nit.value == '' && direccion.value == '') {
            // alerta
            alertaPersonalizada('warning', 'DATOS CLIENTE REQUERIDO');
            return;
        } else if (metodo.value == '') {
            alertaPersonalizada('warning', 'EL TIPO PAGO REQUERIDO');
            return;
        } else if (validez.value == '') {
                alertaPersonalizada('warning', 'LA VALIDEZ REQUERIDO');
                return;
        } else if (evento.value == '') {
            alertaPersonalizada('warning', 'EVENTO REQUERIDO');
            return;
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'cotizaciones/registrarCotizacion';
            // Crear instancia del objeto XMLHttpRequest
            const http = new XMLHttpRequest();
            // Abrir una conexion de tipo POST - GET
            http.open('POST', url, true);
            // Enviar datos al servidor | Enviando los productos que se tiene en el localStorage al controlador ventas.php
            http.send(JSON.stringify({
                fecha_evento: fecha_evento.value,
                hora_evento: hora_evento.value,
                productos: listarCarrito,
                idCliente: idCliente.value,
                metodo: metodo.value,
                descuento: descuento.value,
                validez: validez.value,
                evento: evento.value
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
                                denyButtonText: 'Factura',
                              }).then((result) => {
                                /* Read more about isConfirmed, isDenied below */
                                if (result.isConfirmed) {
                                  // TICKET
                                  const ruta = base_url + 'ventas/reporte/ticket/'+res.ventaID;
                                  window.open(ruta, '_blank');
                                } else if (result.isDenied) {
                                  // FACTURA
                                  const ruta = base_url + 'ventas/reporte/factura/'+res.ventaID;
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
})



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
                                    <td>${prod.precioVenta}</td>
                                    <td width="100"><input type="number" class="form-control aumentarCantidad"  data-id="${prod.id}" value="${prod.cantidad}" placeholder="cantidad"></td>
                                    <td>${prod.subtotalVenta}</td>
                                    <td><button class="btn btn-danger btnEliminar" data-id="${prod.id}" type="button"><i class="fas fa-times"></i></button></td>
                                </tr>`;
                    });
                    tblNuevaCotizacion.innerHTML = html;
                    //console.log(res.totalVenta);
                    total.value = res.totalVenta.replace(/,/g, "");

                    eliminarProducto();
                    aumentarCantidadProducto();
                } else {
                    tblNuevaCotizacion.innerHTML = `<tr>
                    <td colspan="4" class="text-center  ">NO HAY PRODUCTOS A LA COTIZACIÓN</td>
                </tr>`;
                    total.value = '';
                }
            }
        }
    } else {
        tblNuevaCotizacion.innerHTML = `<tr>
                                        <td colspan="4" class="text-center  ">NO HAY PRODUCTOS A LA COTIZACIÓN</td>
                                    </tr>`;
    }
}


// Ver reporte venta
function verReporte($idCotizacion){
    Swal.fire({
        title: 'Que tipo de Reporte deseas Generar?',
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: 'Ticket',
        denyButtonText: 'Cotización',
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
          // TICKET
          const ruta = base_url + 'cotizaciones/reporte/ticket/'+ $idCotizacion;
          window.open(ruta, '_blank');
        } else if (result.isDenied) {
          // FACTURA
          const ruta = base_url + 'cotizaciones/reporte/factura/'+ $idCotizacion;
          window.open(ruta, '_blank');
        }
      })
}



//Anular cotizacion
function anularCotizacion($idCotizacion){
    Swal.fire({
        title: 'Esta seguro de anular la Cotizacion?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Anular!'
      }).then((result) => {
        if (result.isConfirmed){
            const url = base_url + 'Cotizaciones/anular/'+$idCotizacion;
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