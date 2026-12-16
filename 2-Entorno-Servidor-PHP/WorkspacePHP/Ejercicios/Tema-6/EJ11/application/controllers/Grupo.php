<?php
class Grupo extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'grupo/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Grupo_model');
        try {
            $this->Grupo_model->c($nombre);
            header('Location:' . base_url() . 'grupo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'grupo/c');
        }
    }

    function r()
    {
        $this->load->model('Grupo_model');
        $data['grupos'] = $this->Grupo_model->r();
        frame($this, 'grupo/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Grupo_model');
        try {
            $this->Grupo_model->d($id);
            header('Location:' . base_url() . 'grupo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'grupo/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Grupo_model');
        try {
            $data['grupo'] = $this->Grupo_model->getById($id);
            frame($this, 'grupo/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'grupo/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Grupo_model');
        try {
            $this->Grupo_model->u($id, $nombre);
            header('Location:' . base_url() . 'grupo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'grupo/u?id=' . $id);
        }
    }

}
?>