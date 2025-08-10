let form = document.querySelector("#formFetch");
const mensaje = document.querySelector(".mensaje");


function enviarForm(event){
    event.preventDefault(); // detener envio de datos a la ruta indicada en ACTION

    let enviar = confirm("Quiero enviar el formulario");

    if(enviar){
        
        let data = new FormData(this);  // creamos una variable que almacena toda la info enviada por el formulario
        let method = this.getAttribute("method"); // si es por POST / GET
        let action = this.getAttribute("action"); // la ruta del servidor

        let encabezado = new Headers();

        let config = {
            method:method,
            headers: encabezado,
            mode: 'cors',
            cache: 'no-cache',
            body: data,
            credentials: 'include'
        }

        fetch(action, config)
        .then(respuesta => respuesta.json()) // recibimos JSON y lo convertimos a un array
        .then(respuesta => {
            if (respuesta.redirect) { // existe el key redirect?
                // Redirigir si el login fue correcto
                window.location.href = respuesta.redirect;
            } else if (respuesta.html) { // existe el key html?
                // Mostrar mensaje de error
                mensaje.innerHTML = respuesta.html;
            }
        });
    }
}

form.addEventListener("submit", enviarForm);