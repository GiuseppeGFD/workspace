<?php
function frame($controlador, $rutaVista, $datos = []) {
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    if (isset($_SESSION['nombreUsuario'])) {
        $datos['_header']['usuario']['nombre'] = $_SESSION['nombreUsuario'];
    }
    $controlador->load->view('_templates/head', $datos);
    $controlador->load->view('_templates/header', $datos);
    $controlador->load->view('_templates/nav', $datos);
    $controlador->load->view($rutaVista, $datos);
    $controlador->load->view('_templates/footer', $datos);
    $controlador->load->view('_templates/end');
}

// Patrón PRG: guarda mensaje en sesión y redirige por GET a info
function prg($mensaje = 'Pulsa el botón para volver', $link = '', $severidad = 'success') {
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    $_SESSION['_mensaje']   = $mensaje;
    $_SESSION['_link']      = $link;
    $_SESSION['_severidad'] = $severidad; // success | warning | danger
    header('Location: ' . base_url() . 'info');
    exit;
}
?>
