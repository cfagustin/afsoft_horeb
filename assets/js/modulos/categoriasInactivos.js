let tblCategorias;
// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblCategorias = $('#tblCategorias').DataTable({
        ajax: {
            url: base_url + 'categorias/listarInactivos',
            dataSrc: ''
        },
        columns: [
            { data: 'categoria' },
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
function restaurarCategoria($idCategoria) {
    // Realizar peticion al servidor
    const url = base_url + 'Categorias/restaurar/' + $idCategoria;
    restaurarRegistros(url, tblCategorias);
}
