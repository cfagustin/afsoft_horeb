let tblProductos;
// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblProductos = $('#tblProductos').DataTable({
        ajax: {
            url: base_url + 'productos/listarInactivos',
            dataSrc: ''
        },
        columns: [
            { data: 'codigo' },
            { data: 'descripcion' },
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


// Funcion dar de alta producto
function restaurarProducto($idProducto) {
    // Realizar peticion al servidor
    const url = base_url + 'Productos/restaurar/' + $idProducto;
    restaurarRegistros(url, tblProductos);
}
