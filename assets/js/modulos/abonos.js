let tblValesReservaciones, tblAbonos;
// Obtener los id de cada input (index.php) credito

const idVale = document.querySelector("#idVale");
const telefono = document.querySelector("#telefono");
const direccion = document.querySelector("#direccion");
const abonado = document.querySelector("#abonado");
const restante = document.querySelector("#restante");
const monto = document.querySelector("#monto");
const fecha = document.querySelector("#fecha");
const abonar = document.querySelector("#abonar");

const btnAbonar = document.querySelector("#btnAbonar");

const nuevoVale = document.querySelector("#nuevoVale");
// mostrar modal o llamar el modal
const modalAbono = new bootstrap.Modal("#modalAbono");

// Filtro por rango de fechas
const desde = document.querySelector("#desde");
const hasta = document.querySelector("#hasta");




// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener("DOMContentLoaded", function () {
  // Cargar datos medidas
  tblValesReservaciones = $("#tblValesReservaciones").DataTable({
    ajax: {
      url: base_url + "Abonos/listar",
      dataSrc: "",
    },
    columns: [
      { data: "fecha" },
      { data: "monto" },
      { data: "nombre" },
      { data: "abonado" },
      { data: "restante" },
      { data: "serie" },
      { data: "estado" },
      { data: "acciones" },
    ],
    language: {
      url: base_url + "assets/js/espanol.json",
    },
    dom,
    buttons,
    responsive: true,
    order: [[5, "ASC"]],
  });

  // mostrar modal nuevo abono
  nuevoVale.addEventListener("click", function () {
    // limpiar campos
    idVale.value = "";
    buscarClienteAbono.value = "";
    telefono.value = "";
    direccion.value = "";
    abonado.value = "";
    restante.value = "";
    fecha.value = "";
    monto.value = "";
    abonar.value = "";
    buscarClienteAbono.focus();
    modalAbono.show();
  });

  // Autocompletar buscar clientes
  $("#buscarClienteAbono").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: base_url + "Abonos/buscarPorNombre",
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
      idVale.value = ui.item.id_vale;
      buscarClienteAbono.value = ui.item.nombre;
      telefono.value = ui.item.telefono;
      direccion.value = ui.item.direccion;
      abonado.value = ui.item.abonado;
      restante.value = ui.item.restante;
      fecha.value = ui.item.fecha;
      monto.value = ui.item.monto;
      abonar.focus();
    },
  });

  btnAbonar.addEventListener("click", function () {
    if (abonar.value == "") {
      alertaPersonalizada("warning", "DEBES INGRESAR EL MONTO");
    } else if (idVale.value == "" && buscarClienteAbono.value == "" && telefono.value == "") {
      alertaPersonalizada("warning", "DEBES BUSCAR Y SELECCIONAR UN CLIENTE");
    } else if (parseFloat(abonar.value) > parseFloat(restante)) {
      alertaPersonalizada("warning", "DEBES INGRESAR UN ABONO QUE SEA MENOR AL RESTANTE");
    } else {
      const url = base_url + "Abonos/registrarAbono";
      // Crear instancia del objeto XMLHttpRequest
      const http = new XMLHttpRequest();
      // Abrir una conexion de tipo POST - GET
      http.open("POST", url, true);
      // Enviar datos al servidor
      http.send(
        JSON.stringify({
          idVale: idVale.value,
          abonado: abonar.value,
          restante: restante.value,
        })
      );
      // Verificar estados
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          const res = JSON.parse(this.responseText);
          console.log(idVale);
          console.log(idVale.value);
          alertaPersonalizada(res.type, res.msg);
          if (res.type == "success") {
            modalAbono.hide();
            tblValesReservaciones.ajax.reload();
            setTimeout(() => {
              const ruta = base_url + "Abonos/reporte/" + idVale.value;
              window.open(ruta, "_blank");
            }, 2000);
          }
        }
      };
    }
  });

  // Cargar datos medidas
  tblAbonos = $("#tblAbonos").DataTable({
    ajax: {
      url: base_url + "Abonos/listarAbonos",
      dataSrc: "",
    },
    columns: [
      { data: "fecha" },
      { data: "nombre" },
      { data: "abono" },
      { data: "vale" },
    ],
    language: {
      url: base_url + "assets/js/espanol.json",
    },
    dom,
    buttons,
    responsive: true,
    order: [[0, "asc"]],
  });

  // Filtro por rango de fecha
  desde.addEventListener("change", function () {
    tblValeReservaciones.draw();
  });

  // Filtro por rango de fecha
  hasta.addEventListener("change", function () {
    tblValeReservaciones.draw();
  });
  // Filtrar compras por rango de fechas
  $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    var FilterStart = desde.value;
    var FilterEnd = hasta.value;
    var DataTableStart = data[0].trim();
    var DataTableEnd = data[0].trim();
    if (FilterStart == "" || FilterEnd == "") {
      return true;
    }
    if (DataTableStart >= FilterStart && DataTableEnd <= FilterEnd) {
      return true;
    } else {
      return false;
    }
  });
});
