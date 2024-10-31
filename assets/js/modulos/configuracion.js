

const formulario = document.querySelector('#formulario');
const btnAccion = document.querySelector('#btnAccion');

// Obtener de los elementos su id de cada input
const nit = document.querySelector('#nit');
const nombre = document.querySelector('#nombre');
const telefono1 = document.querySelector('#telefono1');
const telefono2 = document.querySelector('#telefono2');
const correo = document.querySelector('#correo');
const direccion = document.querySelector('#direccion');
const mensaje = document.querySelector('#mensaje');
const impuesto = document.querySelector('#impuesto');

// Obtener de los elemento su id de cada span
const errorNit = document.querySelector('#errorNit');
const errorNombre = document.querySelector('#errorNombre');
const errorTelefono1 = document.querySelector('#errorTelefono1');
const errorTelefono2 = document.querySelector('#errorTelefono2');
const errorCorreo = document.querySelector('#errorCorreo');
const errorDireccion = document.querySelector('#errorDireccion');
const errorMensaje = document.querySelector('#errorMensaje');
const errorImpuesto = document.querySelector('#errorImpuesto');

document.addEventListener('DOMContentLoaded', function () {
    // Inicializa un editor
    ClassicEditor
        .create(document.querySelector('#mensaje'), {
            toolbar: {
                items: [
                    'exportPDF', 'exportWord', '|',
                    'findAndReplace', 'selectAll', '|',
                    'heading', '|',
                    'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                    'bulletedList', 'numberedList', 'todoList', '|',
                    'outdent', 'indent', '|',
                    'undo', 'redo',
                    '-',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                    'alignment', '|',
                    'link', 'insertImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                    'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                    'textPartLanguage', '|',
                    'sourceEditing'
                ],
                shouldNotGroupWhenFull: true
            }
        })
        .catch(error => {
            console.error(error);
        });

    // Actualizar datos de configuracion 
    formulario.addEventListener('submit', function (e) {
        e.preventDefault();

        // Limpiar mensajes de error
        errorNit.textContent = '';
        errorNombre.textContent = '';
        errorTelefono1.textContent = ''; 
        errorTelefono2.textContent = '';
        errorCorreo.textContent = '';
        errorDireccion.textContent = '';
        errorMensaje.textContent = '';
        errorImpuesto.textContent = '';

        // Valida campos del formulario
        if (nit.value == '') {
            errorNit.textContent = 'EL NIT ES REQUERIDO*';
        } else if (nombre.value == '') {
            errorNombre.textContent = 'EL NOMBRE ES REQUERIDO*';
        } else if (telefono1.value == '') {
            errorTelefono1.textContent = 'EL TELEFONO ES REQUERIDO*';
        } else if (correo.value == '') {
            errorCorreo.textContent = 'EL CORREO ES REQUERIDO*';
        } else if (direccion.value == '') {
            errorDireccion.textContent = 'LA DIRECCION ES REQUERIDO*';
        } else if (mensaje.value == '') {
            errorMensaje.textContent = 'EL MENSAJE ES REQUERIDO*';
        } else {
            // Realizar peticion al servidor
            const url = base_url + 'admin/modificar';
            insertarRegistros(url, this, null, btnAccion, false);
        }
    })
})

