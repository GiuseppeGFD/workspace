<?php
class Alumno extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'alumno/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Alumno_model');
        try {
            $this->Alumno_model->c($nombre);
            header('Location:' . base_url() . 'alumno/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'alumno/c');
        }
    }

    function r()
    {
        $this->load->model('Alumno_model');
        $data['alumnos'] = $this->Alumno_model->r();
        frame($this, 'alumno/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Alumno_model');
        try {
            $this->Alumno_model->d($id);
            header('Location:' . base_url() . 'alumno/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'alumno/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Alumno_model');
        try {
            $data['alumno'] = $this->Alumno_model->getById($id);
            frame($this, 'alumno/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'alumno/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Alumno_model');
        try {
            $this->Alumno_model->u($id, $nombre);
            header('Location:' . base_url() . 'alumno/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'alumno/u?id=' . $id);
        }
    }

}
?>