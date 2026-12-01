<?php
class Info extends CI_Controller {
    public function index() {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        if (isset($_SESSION['_mensaje'])) {
            $data['mensaje']   = $_SESSION['_mensaje'];
            $data['link']      = $_SESSION['_link'];
            $data['severidad'] = $_SESSION['_severidad'];
            unset($_SESSION['_mensaje'], $_SESSION['_link'], $_SESSION['_severidad']);
        } else {
            $data['mensaje']   = 'Pulsa un botón para volver';
            $data['link']      = base_url();
            $data['severidad'] = 'success';
        }
        frame($this, '_templates/info', $data);
    }
}
