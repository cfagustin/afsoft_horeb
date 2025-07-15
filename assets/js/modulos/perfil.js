// obtener los datos del formulario que estan en el archivo Perfil.js
const nombres = document.querySelector('#nombrePerfil');
const apellidos = document.querySelector('#apellidoPerfil');
const correo = document.querySelector('#correoPerfil');
const telefono = document.querySelector('#telefonoPerfil');
const direccion = document.querySelector('#direccionPerfil');
const perfil = document.querySelector('#perfil');
const btnGuardarPerfil = document.querySelector('#btnGuardarPerfil');
const formulario = document.querySelector('#formularioPerfil');

//
document.addEventListener('DOMContentLoaded', function () {
    formulario.addEventListener('submit', function (e) {
        e.preventDefault();
        if (nombres.value == '') {
            alertaPersonalizada('warning', 'EL NOMBRE ES REQUERIDO')
        } else if (apellidos.value == '') {
            alertaPersonalizada('warning', 'EL APELLIDO ES REQUERIDO')
        } else if (correo.value == '') {
            alertaPersonalizada('warning', 'EL CORREO ES REQUERIDO')
        } else if (telefono.value == '') {
            alertaPersonalizada('warning', 'EL TELEFONO ES REQUERIDO')
        } else if (direccion.value == '') {
            alertaPersonalizada('warning', 'LA DIRECCION ES REQUERIDO')
        } else if (perfil.value == '') {
            alertaPersonalizada('warning', 'EL PERFIL ES REQUERIDO')
        }else {
            const url = base_url + 'usuarios/modificarDatos';
            // Crear instancia del objeto XMLHttpRequest
            const http = new XMLHttpRequest();
            // Abrir una conexion de tipo POST - GET
            http.open('POST', url, true);
            // Enviar datos al servidor
            http.send(new FormData(this));
            // Verificar estados
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    alertaPersonalizada(res.type, res.msg);
                    console.log(res.clave);
                    
                    if (res.clave) {
                        setTimeout(() => {
                            window.location = base_url + 'usuarios/salir';
                        }, 2000);
                    }
                }
            }
        }
    })
});



// alerta 
function alertaPersonalizada(type, msg) {
    Swal.fire({
        toast: true,
        position: 'bottom-right',
        icon: type,
        title: msg,
        showConfirmButton: false,
        timer: 2000
    })
}

