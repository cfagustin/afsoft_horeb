let tblInventario;
const btnBuscar = document.querySelector("#btnBuscar");
const mes = document.querySelector("#mes");
const btnReporte = document.querySelector("#btnReporte");
const btnAjuste = document.querySelector("#btnAjuste");
const modalAjuste = new bootstrap.Modal("#modalAjuste");

// Obtener elemento id de producto
const buscarCodigoAjuste = document.querySelector("#buscarCodigoAjuste");
const buscarNombreAjuste = document.querySelector("#buscarNombreAjuste");
const barcodeAjuste = document.querySelector("#barcodeAjuste");
const nombreAjuste = document.querySelector("#nombreAjuste");
const containerCodigoAjuste = document.querySelector("#containerCodigoAjuste");
const containerNombreAjuste = document.querySelector("#containerNombreAjuste");
const cantidadAjuste = document.querySelector("#cantidadAjuste");
const idProductoAjuste = document.querySelector("#idProductoAjuste");

const btnProcesar = document.querySelector("#btnProcesar");

//##################  KARDEX   ########################
const buscarProductoCodigo = document.querySelector("#buscarProductoCodigo");
const buscarProductoNombre = document.querySelector("#buscarProductoNombre");
const barcode = document.querySelector("#barcode");
const nombre = document.querySelector("#nombre");
const containerCodigo = document.querySelector("#containerCodigo");
const containerNombre = document.querySelector("#containerNombre");

document.addEventListener("DOMContentLoaded", function () {
  // Cargar todo los datos del inventario
  cargarInventario(base_url + "Inventarios/listarMovimientos");
  // evento click al boton buscar
  btnBuscar.addEventListener("click", function () {
    if (mes.value == "") {
      alertaPersonalizada("warning", "SELECCIONE EL MES");
    } else {
      const url = base_url + "Inventarios/listarMovimientos/" + mes.value;
      cargarInventario(url);
    }
  });

  // reporte
  btnReporte.addEventListener("click", function () {
    if (mes.value == "") {
      window.open(base_url + "Inventarios/reporte", "_blank");
    } else {
      const url = base_url + "Inventarios/reporte/" + mes.value;
      window.open(url, "_blank");
    }
  });

  // Modal ajuste inventario
  btnAjuste.addEventListener("click", function () {
    idProductoAjuste.value = "";
    buscarCodigoAjuste.value = "";
    buscarNombreAjuste.value = "";
    cantidadAjuste.value = "";
    modalAjuste.show();
  });

  // Mostar campo de busqueda nombre
  nombreAjuste.addEventListener("click", function () {
    containerCodigoAjuste.classList.add("d-none");
    containerNombreAjuste.classList.remove("d-none");
    buscarNombreAjuste.value = "";
    idProductoAjuste.value = "";
    buscarNombreAjuste.focus();
  });

  // Mostar campo de busqueda codigo
  barcodeAjuste.addEventListener("click", function () {
    containerNombre.classList.add("d-none");
    containerCodigo.classList.remove("d-none");
    buscarCodigoAjuste.value = "";
    idProductoAjuste.value = "";
    buscarCodigoAjuste.focus();
  });

  // Asignacion del evento al buscador
  buscarCodigoAjuste.addEventListener("keyup", function (e) {
    // Presionado la tecla enter
    if (e.keyCode == 13) {
      buscar(e.target.value);
    }
    return;
  });

  // Autocompletar buscar producto
  $("#buscarNombreAjuste").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: base_url + "Productos/buscarPorNombre",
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
      idProductoAjuste.value = ui.item.id_producto;
      cantidadAjuste.focus();
    },
  });

  // procesar ajuste de inventario
  btnProcesar.addEventListener("click", function () {
    if (idProductoAjuste.value == "" && buscarNombreAjuste.value == "") {
      alertaPersonalizada("warning", "EL PRODUCTO ES REQUERIDO");
    } else if (cantidadAjuste.value == "") {
      alertaPersonalizada("warning", "LA CANTIDAD ES REQUERIDO");
    } else {
      // Realizar peticion al servidor
      const url = base_url + "Inventarios/procesarAjuste";
      // Crear instancia del objeto XMLHttpRequest
      const http = new XMLHttpRequest();
      // Abrir una conexion de tipo POST - GET
      http.open("POST", url, true);
      // Enviar datos al servidor
      http.send(
        JSON.stringify({
          idProducto: idProductoAjuste.value,
          cantidad: cantidadAjuste.value,
        })
      );
      // Verificar estados
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          console.log(this.responseText);
          const res = JSON.parse(this.responseText);
          alertaPersonalizada(res.type, res.msg);
          if (res.type == "success") {
            modalAjuste.hide();
            cargarInventario(base_url + "Inventarios/listarMovimientos");
          }
        }
      };
    }
  });

  //##################  KARDEX   ########################
  // Mostar campo de busqueda nombre
  nombre.addEventListener("click", function () {
    containerCodigo.classList.add("d-none");
    containerNombre.classList.remove("d-none");
    buscarProductoNombre.value = "";
    buscarProductoNombre.focus();
  });

  // Mostar campo de busqueda codigo
  barcode.addEventListener("click", function () {
    containerNombre.classList.add("d-none");
    containerCodigo.classList.remove("d-none");
    buscarProductoCodigo.value = "";
    buscarProductoCodigo.focus();
  });

  // Asignacion del evento al buscador
  buscarProductoCodigo.addEventListener("keyup", function (e) {
    // Presionado la tecla enter
    if (e.keyCode == 13) {
      // Realizar peticion al servidor
      const url = base_url + "Productos/buscarPorCodigo/" + e.target.value;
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
          if (res.estado) {
            //console.log(res);
            reporteKardex(res.datos.id_producto);
          } else {
            alertaPersonalizada("warning", "PRODUCTO NO EXISTE");
          }
        }
      };
    }
    return;
  });

  // Autocompletar buscar producto
  $("#buscarProductoNombre").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: base_url + "Productos/buscarPorNombre",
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
      reporteKardex(ui.item.id_producto);
    },
  });
});

function cargarInventario(ruta) {
  // Cargar datos a la tabla Historial
  tblInventario = $("#tblInventarios").DataTable({
    ajax: {
      url: ruta,
      dataSrc: "",
    },
    columns: [
      { data: "descripcion" },
      { data: "movimiento" },
      { data: "fecha" },
      { data: "cantidad" },
    ],
    language: {
      url: base_url + "assets/js/espanol.json",
    },
    dom,
    buttons,
    responsive: true,
    // destuir la tabla
    destroy: true,
    order: [[2, "desc"]],
  });
}

//###############################################################################################3

function buscar(valor) {
  // Realizar peticion al servidor
  const url = base_url + "Productos/buscarPorCodigo/" + valor;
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
      if (res.estado) {
        //console.log(res);
        idProductoAjuste.value = res.datos.id_producto;
        buscarCodigoAjuste.value = res.datos.descripcion;
        cantidadAjuste.focus();
      } else {
        alertaPersonalizada("warning", "PRODUCTO NO EXISTE");
      }
    }
  };
}

//
function reporteKardex($idProducto) {
  let timerInterval;
  Swal.fire({
    title: "Entradas y Salidas",
    html: "Generando reporte <b></b> milliseconds.",
    timer: 2000,
    timerProgressBar: true,
    didOpen: () => {
      Swal.showLoading();
      const b = Swal.getHtmlContainer().querySelector("b");
      timerInterval = setInterval(() => {
        b.textContent = Swal.getTimerLeft();
      }, 100);
    },
    willClose: () => {
      clearInterval(timerInterval);
    },
  }).then((result) => {
    /* Read more about handling dismissals below */
    if (result.dismiss === Swal.DismissReason.timer) {
      const ruta = base_url + "Inventarios/kardex/" + $idProducto;
      window.open(ruta, "_blank");
    }
  });
}
