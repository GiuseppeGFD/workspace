<?php
class Aeropuerto extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'aeropuerto/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Aeropuerto_model');
        try {
            $this->Aeropuerto_model->c($nombre);
            header('Location:' . base_url() . 'aeropuerto/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'aeropuerto/c');
        }
    }

    function r()
    {
        $this->load->model('Aeropuerto_model');
        $data['aeropuertos'] = $this->Aeropuerto_model->r();
        frame($this, 'aeropuerto/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Aeropuerto_model');
        try {
            $this->Aeropuerto_model->d($id);
            header('Location:' . base_url() . 'aeropuerto/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'aeropuerto/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Aeropuerto_model');
        try {
            $data['aeropuerto'] = $this->Aeropuerto_model->getById($id);
            frame($this, 'aeropuerto/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'aeropuerto/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Aeropuerto_model');
        try {
            $this->Aeropuerto_model->u($id, $nombre);
            header('Location:' . base_url() . 'aeropuerto/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'aeropuerto/u?id=' . $id);
        }
    }

}
?>