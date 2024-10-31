
let tblUsuarios;
// Se ejecuta cuando se carga del DOM automaticamente
// DOMContentLoaded : este evento coloca el codigo javascript en el head que hace referencias a los elementos en la seccion del cuerpo
document.addEventListener('DOMContentLoaded', function () {
    // Cargar datos usuarios 
    tblUsuarios = $('#tblUsuarios').DataTable({
        ajax: {
            url: base_url + 'usuarios/listarInactivos',
            dataSrc: ''
        },
        columns: [
            { data: 'nombre_completo' },
            { data: 'telefono' },
            { data: 'correo' },
            { data: 'direccion' },
            { data: 'rol' },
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


// Funcion dar de alta Usuario
function restaurarUsuario($idUsuario) {
    // Realizar peticion al servidor
    const url = base_url + 'Usuarios/restaurar/' + $idUsuario;
    restaurarRegistros(url, tblUsuarios);
}
