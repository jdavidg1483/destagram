import Dropzone from 'dropzone';
Dropzone.autoDiscover = false;

// FIX: Inicialización segura para evitar el 'undefined.trim' error.
// 1. Obtenemos el elemento una sola vez.
const inputImagenGlobal = document.querySelector('[name="imagen"]');
// 2. Si el elemento existe, usamos su valor, asegurando que sea una cadena vacía (|| '') si es null/undefined,
//    y luego llamamos a trim(). Si no existe, usamos ''.
let nombreImagenGlobal = inputImagenGlobal 
    ? (inputImagenGlobal.value || '').trim() 
    : '';

console.log('Cargando Dropzone...');

const dropzone = new Dropzone("#formDropzone", {
    dictDefaultMessage: 'Subir Imagen',
    acceptedFiles: '.png,.jpg,.jpeg,.gif',
    dictRemoveFile: 'Borrar Archivo',
    addRemoveLinks: true,     // ← NECESARIO
    maxFiles: 1,
    uploadMultiple: false,

    init: function() {

        const inputImagen = document.querySelector('[name="imagen"]');

        if (inputImagen && inputImagen.value.trim() !== '') {

            let nombreImagen = inputImagen.value.trim();

            const imagenPublicada = { 
                name: nombreImagen, 
                size: 12345, 
                serverFileName: nombreImagen 
            };

            this.options.addedfile.call(this, imagenPublicada);

            this.options.thumbnail.call(this, imagenPublicada, `/uploads/${nombreImagen}`);

            imagenPublicada.previewElement.classList.add(
                "dz-success",
                "dz-complete"
            );

            nombreImagenGlobal = nombreImagen;
        }
    },
});


// Evento cuando se envía
dropzone.on('sending', function (file, xhr, formData) {
    console.log("Enviando:", file);
    // Recomendación: Si el formulario no está dentro de Dropzone, agrega el token CSRF y otros campos aquí
    // formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    // formData.append('titulo', document.querySelector('#titulo').value);
});

// Evento cuando se sube correctamente
dropzone.on('success', function (file, response) {
    console.log("Respuesta del servidor:", response.imagen);
    
    // FIX: Cambiado response.imagem a response.imagen
    document.querySelector('[name="imagen"]').value = response.imagen; 
    nombreImagenGlobal = response.imagen;
});

// Evento cuando se produce un error
dropzone.on('error', function (file, message) {
    console.log("Error:", message);
});

// Evento cuando eliminan archivo
dropzone.on('removefile', function () {
    document.querySelector('[name="imagen"]').value = '';
    nombreImagenGlobal = '';
});