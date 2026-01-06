// mostrar modal o llamar el modal
const modalReservacion = new bootstrap.Modal("#modalReservacion");
// modal para mostrar datos de la reservacion
const modalEntrega = new bootstrap.Modal("#modalEntrega");
// fecha de evento
const fecha_evento = document.querySelector("#fecha_evento");
// fecha de entrega
const fecha_entrega = document.querySelector("#fecha_entrega");
const abono = document.querySelector("#abono");
const hora_evento = document.querySelector("#hora_evento");
const metodo = document.querySelector("#metodo");
const descuento = document.querySelector("#descuento");
const lugar = document.querySelector("#lugar");
const observacion = document.querySelector("#observacion");
const color = document.querySelector("#color");
const evento = document.querySelector("#evento");
const idEvento = document.querySelector("#id_evento");
const idCliente = document.querySelector("#idCliente");
const nit = document.querySelector("#nit");
const direccion = document.querySelector("#direccion");
const tblnuevaReservacion = document.querySelector(
  "#tblnuevaReservacion tbody"
);

const idReservacion = document.querySelector("#idReservacion");
const clienteReserva = document.querySelector("#cliente_reserva");
const montoReserva = document.querySelector("#monto_reserva");
const totalReserva = document.querySelector("#total_reserva");
const restanteReserva = document.querySelector("#restante_reserva");

const btnProcesarEntrega = document.querySelector("#btnProcesar");

// datos para obtener numero de cotizacion
const idCotizacion = document.querySelector("#idCotizacion");

document.addEventListener("DOMContentLoaded", function () {
  //#######################################################################################
  // Cargar datos a la tabla Historial
  tblHistorial = $("#tblHistorial").DataTable({
    ajax: {
      url: base_url + "Reservaciones/listarHistorial",
      dataSrc: "",
    },
    columns: [
      { data: "fecha_evento" },
      { data: "hora" },
      { data: "total" },
      { data: "nit" },
      { data: "nombre" },
      { data: "evento" },
      { data: "serie" },
      { data: "metodo" },
      { data: "acciones" },
    ],
    language: {
      url: base_url + "assets/js/espanol.json",
    },
    dom,
    buttons,
    responsive: true,
    order: [[6, "ASC"]],
  });

  //#######################################################################################
  var calendarEl = document.getElementById("calendar");
  var calendar = new FullCalendar.Calendar(calendarEl, {
    headerToolbar: {
      left: "prev,next today",
      center: "title",
      right: "dayGridMonth,timeGridWeek,timeGridDay",
    },
    locale: "es",
    //
    events: base_url + "Reservaciones/listarReserva",
    // mostar el modal
    dateClick: function (info) {
      // valida cuando se selecciona fechas pasadas
      const fecha_actual = document.querySelector("#fechaActual").value;
      console.log("Actual: ",fecha_actual);
      console.log("Fecha Calendar:", info.dateStr);
      if (fecha_actual > info.dateStr) {
        alertaPersonalizada("warning", "FECHA PASADA");
        return;
      } else {
        console.log("E: ",fecha_evento.value);
        console.log("En: ",info.dateStr);
        // setteamos la fecha seleccionada en el calendario al campo fecha evento
        fecha_evento.value = info.dateStr;
        // Establemos que la fecha evento minima es la fecha seleccionada en el calendario
        fecha_evento.setAttribute("min", fecha_evento.value);
        // Establemos que la fecha evento maxima es la fecha seleccionada en el calendario
        fecha_evento.setAttribute("max", fecha_evento.value);

        const fechaEvento = new Date(fecha_evento.value);
        fecha_entrega.setAttribute("max", fecha_evento.value);
        fechaEvento.setDate(fechaEvento.getDate() - 3); // Restar 6 días

        const fechaMinEntrega = fechaEvento.toISOString().split('T')[0]; 
        fecha_entrega.setAttribute("min", fechaMinEntrega);
    
        //fecha_entrega.value = info.dateStr;
        //fecha_entrega.value = info.dateStr;
        
        /*
        const fechaEvento = new Date(fecha_entrega.value);
        fecha_evento.setAttribute("min", fecha_entrega.value);
        fechaEvento.setDate(fechaEvento.getDate() - 3); // Restar 6 días
            
        const fechaMinEntrega = fechaEvento.toISOString().split('T')[0]; 
        fecha_entrega.setAttribute("min", fechaMinEntrega);
        //fecha_entrega.setAttribute("max", fecha_entrega.value);
        */
        modalReservacion.show();
      }
    },
    eventClick: function (info) {
      // Realizar peticion al servidor
      const url = base_url + "Reservaciones/verDatosReserva/" + info.event.id;
      // Crear instancia del objeto XMLHttpRequest
      const http = new XMLHttpRequest();
      // Abrir una conexion de tipo POST - GET
      http.open("GET", url, true);
      // Enviar datos al servidor
      http.send();
      // Verificar estados
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          const res = JSON.parse(this.responseText);
          const totalRestante = parseFloat(res.total) - parseFloat(res.abono);
          idReservacion.value = res.id_reservacion;
          clienteReserva.value = res.nombre;
          montoReserva.value = res.abono;
          totalReserva.value = res.total;
          restanteReserva.value = totalRestante.toFixed(2);
          modalEntrega.show();
        }
      };
    },
  });
  calendar.render();

  //#######################################################################################
  // Accion para procesar entrega de productos
  btnProcesarEntrega.addEventListener("click", function () {
    Swal.fire({
      title: "Esta seguro de procesar entrega?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Si, Procesar!",
    }).then((result) => {
      if (result.isConfirmed) {
        // Realizar peticion al servidor
        const url =
          base_url + "Reservaciones/procesarEntrega/" + idReservacion.value;
        // Crear instancia del objeto XMLHttpRequest
        const http = new XMLHttpRequest();
        // Abrir una conexion de tipo POST - GET
        http.open("GET", url, true);
        // Enviar datos al servidor
        http.send();
        // Verificar estados
        http.onreadystatechange = function () {
          if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            console.log(res);
            alertaPersonalizada(res.type, res.msg);
            generarPDF(idReservacion.value);
            idReservacion.value = "";
            modalEntrega.hide();
          }
        };
      }
    });
  });

  //#######################################################################################
  //cargar productos del localstorage
  mostrarProductos();

  //#######################################################################################
  // Autocompletar buscar clientes
  $("#buscarCliente").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: base_url + "Clientes/buscarPorNombre",
        dataType: "json",
        data: {
          term: request.term,
        },
        success: function (data) {
          response(data);
        },
      });
    },
    minLength: 2,
    select: function (event, ui) {
      buscarCliente.value = ui.item.nombre;
      nit.value = ui.item.nit;
      direccion.value = ui.item.direccion;
      idCliente.value = ui.item.id_cliente;
    },
  });

  //#######################################################################################
  // Autocompletar buscar clientes
  $("#buscarCotizacion").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: base_url + "Cotizaciones/buscarCotizacion",
        dataType: "json",
        data: {
          term: request.term,
        },
        success: function (data) {
          response(data);
        },
      });
    },
    minLength: 2,
    select: function (event, ui) {
      if (localStorage.getItem(nombreKey) != null) {
        buscarCliente.value = ui.item.nombre;
        nit.value = ui.item.nit;
        direccion.value = ui.item.direccion;
        idCliente.value = ui.item.id_cliente;
        //fecha_evento.value = ui.item.fecha_evento;
        fecha_entrega.value = ui.item.fecha_entrega;
        hora_evento.value = ui.item.hora_evento;
        total.value = ui.item.total;
        metodo.value = ui.item.metodo;
        descuento.value = ui.item.descuento;
        evento.value = ui.item.id_evento;
        const res = JSON.parse(ui.item.productos);
        //mostrarProductos();
        console.log(res);
        /*
        let html = "";
        if (res.length) {
          res.forEach((prod) => {
            agregarProducto(prod.id, prod.cantidad, 100);
            html += `<tr>
                      <td>${prod.nombre}</td>
                      <td>${prod.precio}</td>
                      <td width="100"><input type="number" class="form-control aumentarCantidad"  data-id="${prod.id}" value="${prod.cantidad}" placeholder="cantidad"></td>
                      <td>${prod.cantidad * prod.precio}</td>
                      <td><button class="btn btn-danger btnEliminar" data-id="${prod.id}" type="button"><i class="fas fa-times"></i></button></td>
                    </tr>`;
          });
          tblnuevaReservacion.innerHTML = html;
          //total.value = res.total.replace(/,/g, "");

          eliminarProducto();
          aumentarCantidadProducto();
        } else {
          tblnuevaReservacion.innerHTML = `<tr>
                                                      <td colspan="5" class="text-center  ">NO HAY PRODUCTOS...</td>
                                                    </tr>`;
          total.value = "";
        }
      
          });
        }
        */
      } else {
        tblnuevaReservacion.innerHTML = `<tr>
                                        <td colspan="5" class="text-center  ">NO HAY PRODUCTOS</td>
                                    </tr>`;
      }
    },
  });

  //#######################################################################################
  // GENERAR RESERVACION
  btnAccion.addEventListener("click", function () {
    // Validar producto agregados
    // Obtenemos la tabla y sus filas
    const filas = document.querySelectorAll("#tblnuevaReservacion tr").length;
    if (filas < 2) {
      alertaPersonalizada("warning", "NO HAY PRODUCTOS");
      return;
      // Validar campos del proveedor
    } else if (
      idCliente.value == "" &&
      nit.value == "" &&
      direccion.value == ""
    ) {
      // alerta
      alertaPersonalizada("warning", "DATOS CLIENTE REQUERIDO");
      return;
    } else if (fecha_evento.value == "") {
      alertaPersonalizada("warning", "FECHA EVENTO REQUERIDO");
      return;
    } else if (fecha_entrega.value == "") {
      alertaPersonalizada("warning", "FECHA ENTREGA REQUERIDO");
      return;
    } else if (metodo.value == "") {
      alertaPersonalizada("warning", "EL TIPO PAGO REQUERIDO");
      return;
    } else if (evento.value == "") {
      alertaPersonalizada("warning", "EVENTO REQUERIDO");
      return;
    } else if (hora_evento.value == "") {
      alertaPersonalizada("warning", "HORA EVENTO REQUERIDO");
      return;
    } else if (lugar.value == "") {
      alertaPersonalizada("warning", "LUGAR REQUERIDO");
      return;
    } else if (abono.value == "") {
      alertaPersonalizada("warning", "ABONO REQUERIDO");
      return;
    } else {
      // Realizar peticion al servidor
      const url = base_url + "reservaciones/registrarReservacion";
      // Crear instancia del objeto XMLHttpRequest
      const http = new XMLHttpRequest();
      // Abrir una conexion de tipo POST - GET
      http.open("POST", url, true);
      // Enviar datos al servidor | Enviando los productos que se tiene en el localStorage al controlador ventas.php
      http.send(
        JSON.stringify({
          productos: listarCarrito,
          fecha_evento: fecha_evento.value,
          fecha_entrega: fecha_entrega.value,
          abono: abono.value,
          hora_evento: hora_evento.value,
          metodo: metodo.value,
          descuento: descuento.value,
          lugar: lugar.value,
          observacion: observacion.value,
          color: color.value,
          evento: evento.value,
          idCliente: idCliente.value,
        })
      );
      // Verificar estados
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          const res = JSON.parse(this.responseText);
          //console.log(this.responseText);
          alertaPersonalizada(res.type, res.msg, res.reservacionID);
          if (res.type == "success") {
            // Limpiar localStorage
            localStorage.removeItem(nombreKey);
            generarPDF(res.reservacionID);
          }
        }
      };
    }
  });
});

//#######################################################################################
// Mostrar Productos
function mostrarProductos() {
  if (localStorage.getItem(nombreKey) != null) {
    // Realizar peticion al servidor
    const url = base_url + "Productos/mostrarDatos";
    // Crear instancia del objeto XMLHttpRequest
    const http = new XMLHttpRequest();
    // Abrir una conexion de tipo POST - GET
    http.open("POST", url, true);
    // Enviar datos al servidor
    http.send(JSON.stringify(listarCarrito));
    // Verificar estados
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        let html = "";
        if (res.producto.length) {
          res.producto.forEach((prod) => {
            // SE QUITO: value="${prod.cantidad}"  EN LA LINEA aumentarCantidad
            html += `<tr>
                                    <td>${prod.nombre}</td>
                                    <td>${prod.precioVenta}</td>
                                    <td width="100"><input type="number" class="form-control aumentarCantidad"  data-id="${prod.id}" value="${prod.cantidad}" placeholder="cantidad"></td>
                                    <td>${prod.subtotalVenta}</td>
                                    <td><button class="btn btn-danger btnEliminar" data-id="${prod.id}" type="button"><i class="fas fa-times"></i></button></td>
                                </tr>`;
          });
          tblnuevaReservacion.innerHTML = html;
          //console.log("MII: ",res.totalVenta);
          total.value = res.totalVenta.replace(/,/g, "");
          
          eliminarProducto();
          aumentarCantidadProducto();
        } else {
          tblnuevaReservacion.innerHTML = `<tr>
                                                    <td colspan="5" class="text-center  ">NO HAY PRODUCTOS</td>
                                                  </tr>`;
          total.value = "";
        }
      }
    };
  } else {
    tblnuevaReservacion.innerHTML = `<tr>
                                        <td colspan="5" class="text-center  ">NO HAY PRODUCTOS.</td>
                                    </tr>`;
  }
}

//#######################################################################################
//Anular reservacion
function anularReservacion($idReservacion) {
  Swal.fire({
    title: "Esta seguro de anular la Reservación?",
    text: "",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Si, Anular!",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Reservaciones/anular/" + $idReservacion;
      // Crear instancia del objeto XMLHttpRequest
      const http = new XMLHttpRequest();
      // Abrir una conexion de tipo POST - GET
      http.open("GET", url, true);
      // Enviar datos al servidor
      http.send();
      // Verificar estados
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          const res = JSON.parse(this.responseText);
          alertaPersonalizada(res.type, res.msg);
          if (res.type == "success") {
            tblHistorial.ajax.reload();
          }
        }
      };
    }
  });
}

//#######################################################################################
// Ver reporte reservacion
function verReporte($idReservacion) {
  Swal.fire({
    title: "Que tipo de Reporte deseas Generar?",
    showDenyButton: true,
    showCancelButton: true,
    confirmButtonText: "Ticket",
    denyButtonText: "Reservación",
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      // TICKET
      const ruta = base_url + "reservaciones/reporte/ticket/" + $idReservacion;
      window.open(ruta, "_blank");
    } else if (result.isDenied) {
      // FACTURA
      const ruta = base_url + "reservaciones/reporte/factura/" + $idReservacion;
      window.open(ruta, "_blank");
    }
  });
}

//#######################################################################################
// Generar pdf
function generarPDF(idReservacion) {
  setTimeout(() => {
    // Alerta para imprimir factura o ticked
    Swal.fire({
      title: "Que tipo de Reporte deseas Generar?",
      showDenyButton: true,
      showCancelButton: true,
      confirmButtonText: "Ticket",
      denyButtonText: "Reservación",
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        // TICKET
        const ruta = base_url + "reservaciones/reporte/ticket/" + idReservacion;
        window.open(ruta, "_blank");
      } else if (result.isDenied) {
        // FACTURA
        const ruta =
          base_url + "reservaciones/reporte/factura/" + idReservacion;
        window.open(ruta, "_blank");
      }
      // Recarga la pagina
      window.location.reload();
    });
    //window.open(ruta, '_blank');
  }, 2000);
}
