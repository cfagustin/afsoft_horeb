// Obtener los elementos id de los input del formulario
const formulario = document.querySelector('#formulario');
const usuario = document.querySelector('#usuario');
const clave = document.querySelector('#clave');

// Obtener los elementos id de los input del formulario
const erroUsuario = document.querySelector('#errorUsuario');
const errorClave = document.querySelector('#errorClave');


// Comprobar si el documento html se ha cargado correctamente
document.addEventListener('DOMContentLoaded', function(){
    formulario.addEventListener('submit', function(e){
        // Evita que el navegador ejecuta la accion del elemento seleccionado
        e.preventDefault();
        // Limpiar elemento
        erroUsuario.textContent = '';
        errorClave.textContent = '';

        // Validar campos del formulario
        if (usuario.value == ''){
            // Cambia contenido del contexto
            erroUsuario.textContent = 'EL USUARIO ES REQUERIDO*';
        }else if(clave.value == ''){
            errorClave.textContent = 'LA CONTRASEÑA ES REQUERIDO*'
        }else{
            // Realizar peticion al servidor (controller/Principal/validar)
            const url = base_url + 'principal/validar';
            // Crear formData
            const data = new FormData(this);
            // Crear instancia del objeto XMLHttpRequest
            const http = new XMLHttpRequest();
            // Abrir una conexion de tipo POST - GET
            http.open('POST', url, true); 
            // Enviar datos
            http.send(data);
            // Verificar estados
            http.onreadystatechange = function(){
                if(this.readyState == 4 && this.status == 200){
                    const res = JSON.parse(this.responseText);
                    Swal.fire(
                        'Mensaje?',
                        res.msg,
                        res.type)

                    if(res.type == 'success'){
                        setTimeout(() => {
                            let timerInterval
                            Swal.fire({
                            title: res.msg,
                            html: 'Redireccionando a <b></b> milliseconds.',
                            timer: 2000,
                            timerProgressBar: true,
                            didOpen: () => {
                                Swal.showLoading()
                                const b = Swal.getHtmlContainer().querySelector('b')
                                timerInterval = setInterval(() => {
                                b.textContent = Swal.getTimerLeft()
                                }, 100)
                            },
                            willClose: () => {
                                clearInterval(timerInterval)
                            }
                            }).then((result) => {
                                /* Read more about handling dismissals below */
                                if (result.dismiss === Swal.DismissReason.timer) {
                                    // redireccionar al controllers/Admin/index
                                    window.location = base_url + 'admin';
                                }
                            })
                        }, 2000);
                    }    
                }
            }
        }
    })
})

