<?php
class Jornada extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'jornada/c');
    }

    function cPost()
    {
        $numero = isset($_POST['numero']) ? $_POST['numero'] : null;
        $ini = isset($_POST['ini']) ? $_POST['ini'] : null;
        $fin = isset($_POST['fin']) ? $_POST['fin'] : null;
        $this->load->model('Jornada_model');
        try {
            $this->Jornada_model->c($numero, $ini, $fin);
            header('Location:' . base_url() . 'jornada/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'jornada/c');
        }
    }

    function r()
    {
        $this->load->model('Jornada_model');
        $data['jornadas'] = $this->Jornada_model->r();
        frame($this, 'jornada/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Jornada_model');
        try {
            $this->Jornada_model->d($id);
            header('Location:' . base_url() . 'jornada/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'jornada/r');
        }
    }

    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Jornada_model');
        try {
            $data['jornada'] = $this->Jornada_model->getById($id);
            frame($this, 'jornada/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'jornada/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $numero = isset($_POST['numero']) ? $_POST['numero'] : null;
        $ini = isset($_POST['ini']) ? $_POST['ini'] : null;
        $fin = isset($_POST['fin']) ? $_POST['fin'] : null;
        $this->load->model('Jornada_model');
        try {
            $this->Jornada_model->u($id, $numero, $ini, $fin);
            header('Location:' . base_url() . 'jornada/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'jornada/u?id=' . $id);
        }
    }
}
?>
