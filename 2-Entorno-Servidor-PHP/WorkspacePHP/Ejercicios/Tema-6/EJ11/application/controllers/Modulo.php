<?php
class Modulo extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'modulo/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Modulo_model');
        try {
            $this->Modulo_model->c($nombre);
            header('Location:' . base_url() . 'modulo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'modulo/c');
        }
    }

    function r()
    {
        $this->load->model('Modulo_model');
        $data['modulos'] = $this->Modulo_model->r();
        frame($this, 'modulo/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Modulo_model');
        try {
            $this->Modulo_model->d($id);
            header('Location:' . base_url() . 'modulo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'modulo/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Modulo_model');
        try {
            $data['modulo'] = $this->Modulo_model->getById($id);
            frame($this, 'modulo/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'modulo/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Modulo_model');
        try {
            $this->Modulo_model->u($id, $nombre);
            header('Location:' . base_url() . 'modulo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'modulo/u?id=' . $id);
        }
    }

}
?>