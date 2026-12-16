<?php
class Equipo extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        $data = [];
        frame($this, 'equipo/c', $data);
    }

    function cPost()
    {
        $this->load->model('Equipo_model');
        try {
            $this->Equipo_model->c($_POST);
            header('Location:' . base_url() . 'equipo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'equipo/c');
        }
    }

    function r()
    {
        $this->load->model('Equipo_model');
        $data['equipos'] = $this->Equipo_model->r();
        frame($this, 'equipo/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Equipo_model');
        try {
            $this->Equipo_model->d($id);
            header('Location:' . base_url() . 'equipo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'equipo/r');
        }
    }

    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Equipo_model');
        try {
            $data['equipo'] = $this->Equipo_model->getById($id);
            frame($this, 'equipo/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'equipo/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Equipo_model');
        try {
            $this->Equipo_model->u($id, $_POST);
            header('Location:' . base_url() . 'equipo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'equipo/u?id=' . $id);
        }
    }

}
?>