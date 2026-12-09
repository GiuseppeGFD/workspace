<?php
class Compania extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'compania/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Compania_model');
        try {
            $this->Compania_model->c($nombre);
            header('Location:' . base_url() . 'compania/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'compania/c');
        }
    }

    function r()
    {
        $this->load->model('Compania_model');
        $data['companias'] = $this->Compania_model->r();
        frame($this, 'compania/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Compania_model');
        try {
            $this->Compania_model->d($id);
            header('Location:' . base_url() . 'compania/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'compania/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Compania_model');
        try {
            $data['compania'] = $this->Compania_model->getById($id);
            frame($this, 'compania/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'compania/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Compania_model');
        try {
            $this->Compania_model->u($id, $nombre);
            header('Location:' . base_url() . 'compania/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'compania/u?id=' . $id);
        }
    }

}
?>