<?php
class Persona extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'persona/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->c($nombre);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/c');
        }
    }

    function r()
    {
        $this->load->model('Persona_model');
        $data['personas'] = $this->Persona_model->r();
        frame($this, 'persona/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->d($id);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Persona_model');
        try {
            $data['persona'] = $this->Persona_model->getById($id);
            frame($this, 'persona/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->u($id, $nombre);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/u?id=' . $id);
        }
    }

}
?>