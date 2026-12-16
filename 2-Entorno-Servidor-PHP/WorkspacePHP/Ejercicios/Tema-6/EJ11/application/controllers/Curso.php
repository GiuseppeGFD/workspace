<?php
class Curso extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'curso/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Curso_model');
        try {
            $this->Curso_model->c($nombre);
            header('Location:' . base_url() . 'curso/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'curso/c');
        }
    }

    function r()
    {
        $this->load->model('Curso_model');
        $data['cursos'] = $this->Curso_model->r();
        frame($this, 'curso/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Curso_model');
        try {
            $this->Curso_model->d($id);
            header('Location:' . base_url() . 'curso/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'curso/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Curso_model');
        try {
            $data['curso'] = $this->Curso_model->getById($id);
            frame($this, 'curso/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'curso/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Curso_model');
        try {
            $this->Curso_model->u($id, $nombre);
            header('Location:' . base_url() . 'curso/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'curso/u?id=' . $id);
        }
    }

}
?>