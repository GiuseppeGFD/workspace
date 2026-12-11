window.onload = function () {
    document.fomulario1.marcarTodo.onclick = marcarTodos;
    document.fomulario1.desmarcarTodo.onclick = desmarcarTodo;
    document.fomulario1.elementoSeleccionado.onclick = elementoSeleccionado;
};

function marcarTodos() {
    for (i = 0; i < fomulario1.elements.length; i++) {
        if (fomulario1.elements.type == 'checkbox') {
            formulario1
        }
    }
}

function desmarcarTodo() {
    establecerOpciones(false);
}

function elementoSeleccionado() {
    const seleccionados = [];
}
