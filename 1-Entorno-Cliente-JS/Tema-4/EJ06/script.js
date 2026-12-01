window.onload = function () {

}

function validar() {
    var usuario = document.getElementById('nombre').value.trim();
    var contrasena = document.getElementById('contrasena').value.trim();

    document.getElementById('errUser').innerHTML = "";
    document.getElementById('errPasswd').innerHTML = "";

    if (usuario == "" || contrasena == "") {
        if (usuario == "") {
            document.getElementById('errUser').innerHTML = "ERROR: Usuario vacio";
        }
        if (contrasena == "") {
            document.getElementById('errPasswd').innerHTML = "ERROR: Contraseña vacio";
        }
    } else {
        alert('¡Validacion completada!');
        document.getElementById('respuesta').innerHTML = "Validacion completada";
    }
}

function mostrarSeleccion() {
    document.getElementById('respuesta').innerHTML = "Indice de inicio: 2<br>";
    document.getElementById('respuesta').innerHTML += "Indice de fin: 7<br>";
    document.getElementById('respuesta').innerHTML += "Texto seleccionado";

}