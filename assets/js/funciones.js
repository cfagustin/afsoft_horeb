

// Reutilizacion de funciones
// REGISTRAR
function insertarRegistros(url, idFormulario, tbl, idBoton, accion) {
    // Crear formData: recuperar los datos de un formulario. this: es decir hace referencia al formulario
    const data = new FormData(idFormulario);
    // Crear instancia del objeto XMLHttpRequest
    const http = new XMLHttpRequest();
    // Abrir una conexion de tipo POST - GET.   true: es decir de tipo asincrona
    http.open('POST', url, true);
    // Enviar datos al servidor de forma asincrona
    http.send(data);
    // Verificar estados
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            Swal.fire({
                toast: true,
                position: 'bottom-right',
                icon: res.type,
                title: res.msg,
                showConfirmButton: false,
                timer: 2000
            })
            if (res.type == 'success') {
                if (accion) {
                    clave.removeAttribute('readonly');
                }
                if(tbl != null){
                    document.querySelector('#id').value = '';
                    // Cambia el nombre del boton
                    idBoton.textContent = 'Guardar';
                    // Limpiar los campos del formulario
                    idFormulario.reset();
                    // Recarga la pagina actual
                    tbl.ajax.reload();
                }else{
                    
                }
            }
        }
    }
}

// ELIMINAR
function eliminarRegistros(url, tbl) {
    // Crear instancia del objeto XMLHttpRequest
    const http = new XMLHttpRequest();
    // Abrir una conexion de tipo POST - GET
    http.open('GET', url, true);
    // Enviar datos al servidor
    http.send();
    // Verificar estados
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            Swal.fire({
                toast: true,
                position: 'bottom-right',
                icon: res.type,
                title: res.msg,
                showConfirmButton: false,
                timer: 2000
            })
            if (res.type == 'success') {
                tbl.ajax.reload();
            }
        }
    }
}

// RESTAURAR
function restaurarRegistros(url, tbl) {
    Swal.fire({
        title: 'Esta seguro que desea restaurar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Restaurar!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Crear instancia del objeto XMLHttpRequest
            const http = new XMLHttpRequest();
            // Abrir una conexion de tipo POST - GET
            http.open('GET', url, true);
            // Enviar datos al servidor
            http.send();
            // Verificar estados
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    Swal.fire({
                        toast: true,
                        position: 'bottom-right',
                        icon: res.type,
                        title: res.msg,
                        showConfirmButton: false,
                        timer: 2000
                    })
                    if (res.type == 'success') {
                        tbl.ajax.reload();
                    }
                }
            }
        }
    });
}

// alerta 
function alertaPersonalizada(type, msg){
    Swal.fire({
        toast: true,
        position: 'bottom-right',
        icon: type,
        title: msg,
        showConfirmButton: false,
        timer: 2000
    })
}