<?php
class Resultado extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    // formulario de alta: necesita jornadas y equipos para los <select>
    function c()
    {
        $this->load->model('Jornada_model');
        $this->load->model('Equipo_model');
        $data['jornadas'] = $this->Jornada_model->r();
        $data['equipos'] = $this->Equipo_model->r();
        frame($this, 'resultado/c', $data);
    }

    function cPost()
    {
        $jornadaId = isset($_POST['jornada']) ? $_POST['jornada'] : null;
        $localId = isset($_POST['local']) ? $_POST['local'] : null;
        $visitanteId = isset($_POST['visitante']) ? $_POST['visitante'] : null;
        $gl = isset($_POST['gl']) ? $_POST['gl'] : null;
        $gv = isset($_POST['gv']) ? $_POST['gv'] : null;
        $this->load->model('Resultado_model');
        try {
            $this->Resultado_model->c($jornadaId, $localId, $visitanteId, $gl, $gv);
            header('Location:' . base_url() . 'resultado/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/c');
        }
    }

    // todos los resultados
    function r()
    {
        $this->load->model('Resultado_model');
        $data['resultados'] = $this->Resultado_model->r();
        frame($this, 'resultado/r', $data);
    }

    // resultados de una jornada:  /resultado/listar?j=2   (j = NÚMERO de jornada)
    function listar()
    {
        $j = isset($_GET['j']) ? $_GET['j'] : null;
        $this->load->model('Resultado_model');
        $data = $this->Resultado_model->leerPorJornada($j);
        if ($data == null) {
            prg('La jornada no existe', 'jornada/r');
            return;
        }
        frame($this, 'resultado/listar', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Resultado_model');
        try {
            $this->Resultado_model->d($id);
            header('Location:' . base_url() . 'resultado/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/r');
        }
    }

    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Resultado_model');
        $this->load->model('Jornada_model');
        $this->load->model('Equipo_model');
        try {
            $data['resultado'] = $this->Resultado_model->getById($id);
            $data['jornadas'] = $this->Jornada_model->r();
            $data['equipos'] = $this->Equipo_model->r();
            frame($this, 'resultado/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $jornadaId = isset($_POST['jornada']) ? $_POST['jornada'] : null;
        $localId = isset($_POST['local']) ? $_POST['local'] : null;
        $visitanteId = isset($_POST['visitante']) ? $_POST['visitante'] : null;
        $gl = isset($_POST['gl']) ? $_POST['gl'] : null;
        $gv = isset($_POST['gv']) ? $_POST['gv'] : null;
        $this->load->model('Resultado_model');
        try {
            $this->Resultado_model->u($id, $jornadaId, $localId, $visitanteId, $gl, $gv);
            header('Location:' . base_url() . 'resultado/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/u?id=' . $id);
        }
    }
}
?>
