let tbleEventos;
// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tbleEventos = $('#tblEventos').DataTable({
        ajax: {
            url: base_url + 'eventos/listarInactivos',
            dataSrc: ''
        },
        columns: [
            { data: 'evento' },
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
function restaurarEvento($idEvento) {
    // Realizar peticion al servidor
    const url = base_url + 'Eventos/restaurar/' + $idEvento;
    restaurarRegistros(url, tbleEventos);
}
