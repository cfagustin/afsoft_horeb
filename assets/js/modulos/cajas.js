const monto_inicial = document.querySelector("#monto_inicial");
const btnAbrirCaja = document.querySelector("#btnAbrirCaja");
// DATOS DEL FORMULARIO
const formulario = document.querySelector("#formulario");
const monto = document.querySelector("#monto");
const descripcion = document.querySelector("#descripcion");
const btnRegistrarGasto = document.querySelector("#registrarGasto");

let tblGastos, myChart;

document.addEventListener("DOMContentLoaded", function () {
   // Funcion de boton abrir caja
   btnAbrirCaja.addEventListener("click", function () {
    if (monto_inicial.value == "") {
      alertaPersonalizada("warning", "EL MONTO ES REQUERIDO");
    } else {
      const url = base_url + "Cajas/abrirCaja";
      // Crear instancia del objeto XMLHttpRequest
      const http = new XMLHttpRequest();
      // Abrir una conexion de tipo POST - GET
      http.open("POST", url, true);
      // Enviar datos al servidor
      http.send(
        JSON.stringify({
          monto: monto_inicial.value,
        })
      );
      // Verificar estados
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          const res = JSON.parse(this.responseText);
          alertaPersonalizada(res.type, res.msg);
          window.location.reload();
        }
      };
    }
  });


  // verifica estado
  if (document.querySelector("#reporteMovimiento") && formulario) {
    // listar
    // Cargar datos
    $("#tblAperturaCierre").DataTable({
      ajax: {
        url: base_url + "Cajas/listar",
        dataSrc: "",
      },
      columns: [
        { data: "monto_inicial" },
        { data: "fecha_apertura" },
        { data: "fecha_cierre" },
        { data: "monto_final" },
        { data: "total_ventas" },
        { data: "perfil" },
      ],
      language: {
        url: base_url + "assets/js/espanol.json",
      },
      dom,
      buttons,
      responsive: true,
      order: [[0, "asc"]],
    });

    // Inicializa un editor
    ClassicEditor.create(document.querySelector("#descripcion"), {
      toolbar: {
        items: [
          "exportPDF",
          "exportWord",
          "|",
          "findAndReplace",
          "selectAll",
          "|",
          "heading",
          "|",
          "bold",
          "italic",
          "strikethrough",
          "underline",
          "code",
          "subscript",
          "superscript",
          "removeFormat",
          "|",
          "bulletedList",
          "numberedList",
          "todoList",
          "|",
          "outdent",
          "indent",
          "|",
          "undo",
          "redo",
          "-",
          "fontSize",
          "fontFamily",
          "fontColor",
          "fontBackgroundColor",
          "highlight",
          "|",
          "alignment",
          "|",
          "link",
          "insertImage",
          "blockQuote",
          "insertTable",
          "mediaEmbed",
          "codeBlock",
          "htmlEmbed",
          "|",
          "specialCharacters",
          "horizontalLine",
          "pageBreak",
          "|",
          "textPartLanguage",
          "|",
          "sourceEditing",
        ],
        shouldNotGroupWhenFull: true,
      },
    }).catch((error) => {
      console.error(error);
    });

    // registrar gasto
    formulario.addEventListener("submit", function (e) {
      e.preventDefault();
      if (monto.value == "") {
        alertaPersonalizada("warning", "EL MONTO ES REQUERIDO");
      } else if (descripcion.value == "") {
        alertaPersonalizada("warning", "LA DESCRIPCION ES REQUERIDO");
      } else {
        const url = base_url + "Cajas/registrarGasto";
        insertarRegistros(url, this, tblGastos, btnRegistrarGasto, false);
        movimientos();
      }
    });

    // listar
    // Cargar datos
    $tblGasto = $("#tblGastos").DataTable({
      ajax: {
        url: base_url + "Cajas/listarGastos",
        dataSrc: "",
      },
      columns: [{ data: "monto" }, { data: "descripcion" }, { data: "foto" }],
      language: {
        url: base_url + "assets/js/espanol.json",
      },
      dom,
      buttons,
      responsive: true,
      order: [[0, "asc"]],
    });
    movimientos();
  }
});

function movimientos() {
  const url = base_url + "Cajas/movimientos";
  // Crear instancia del objeto XMLHttpRequest
  const http = new XMLHttpRequest();
  // Abrir una conexion de tipo POST - GET
  http.open("GET", url, true);
  // Enviar datos al servidor
  http.send(
    JSON.stringify({
      monto: monto_inicial.value,
    })
  );
  // Verificar estados
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      if (myChart) {
        myChart.destroy();
      }
      var ctx = document.getElementById("reporteMovimiento").getContext("2d");

      myChart = new Chart(ctx, {
        type: "pie",
        data: {
          labels: ["Monto Inicial", "Ingresos", "Gastos", "Egresos", "Saldo"],
          datasets: [
            {
              backgroundColor: [
                "#0c62e0",
                "#515062",
                "#128e0a",
                "#e4ad07",
                "#e20e22",
              ],

              hoverBackgroundColor: [
                "#0c62e0",
                "#515062",
                "#128e0a",
                "#e4ad07",
                "#e20e22",
              ],

              data: [
                res.montoInicial,
                res.ingresos,
                res.gastos,
                res.egresos,
                res.saldo,
              ],
              borderWidth: [1, 1, 1, 1, 1],
            },
          ],
        },
        options: {
          maintainAspectRatio: false,
          cutoutPercentage: 0,
          legend: {
            position: "bottom",
            display: false,
            labels: {
              boxWidth: 8,
            },
          },
          tooltips: {
            displayColors: false,
          },
        },
      });

      let html = `
                <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                  Monto Inicial <span class="badge bg-primary rounded-pill">${
                    res.moneda + " " + res.montoInicialDecimal
                  }</span>
                </li>
                <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                  Ingresos <span class="badge bg-secondary rounded-pill">${
                    res.moneda + " " + res.ingresosDecimal
                  }</span>
                </li>
                <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                  Gastos <span class="badge bg-success rounded-pill">${
                    res.moneda + " " + res.gastosDecimal
                  }</span>
                </li>
                <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                  Egresos <span class="badge bg-warning rounded-pill">${
                    res.moneda + " " + res.egresosDecimal
                  }</span>
                </li>
                <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                  Saldo <span class="badge bg-danger rounded-pill">${
                    res.moneda + " " + res.saldoDecimal
                  }</span>
                </li>
                `;
      document.querySelector("#listaMovimientos").innerHTML = html;
    }
  };
}
