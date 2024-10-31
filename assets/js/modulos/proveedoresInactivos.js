let tblProveedores;
// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos medidas
    tblProveedores = $('#tblProveedores').DataTable({
        ajax: {
            url: base_url + 'proveedores/listarInactivos',
            dataSrc: ''
        },
        columns: [
            { data: 'nit' },
            { data: 'nombre'},
            { data: 'telefono'},
            { data: 'direccion'},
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
function restaurarProveedor($idProveedor) {
    // Realizar peticion al servidor
    const url = base_url + 'Proveedores/restaurar/' + $idProveedor;
    restaurarRegistros(url, tblProveedores);
}
