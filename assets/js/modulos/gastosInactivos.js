let tblGastos;
// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblGastos = $('#tblGastos').DataTable({
        ajax: {
            url: base_url + 'gastos/listarInactivos',
            dataSrc: ''
        },
        columns: [
            { data: 'gasto' },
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
})


// Funcion dar de alta Medida
function restaurarGasto($idGasto) {
    // Realizar peticion al servidor
    const url = base_url + 'Gastos/restaurar/' + $idGasto;
    restaurarRegistros(url, tblGastos);
}
