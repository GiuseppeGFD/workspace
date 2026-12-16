<?php
class Resultado extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        $data = [];
        $this->load->model('Jornada_model');
        $this->load->model('Equipo_model');
        $data['opc_jornada'] = $this->Jornada_model->r();
        $data['opc_local'] = $this->Equipo_model->r();
        $data['opc_visitante'] = $this->Equipo_model->r();
        frame($this, 'resultado/c', $data);
    }

    function cPost()
    {
        $this->load->model('Resultado_model');
        try {
            $this->Resultado_model->c($_POST);
            header('Location:' . base_url() . 'resultado/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/c');
        }
    }

    function r()
    {
        $this->load->model('Resultado_model');
        $data['resultados'] = $this->Resultado_model->r();
        frame($this, 'resultado/r', $data);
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
        try {
            $data['resultado'] = $this->Resultado_model->getById($id);
        $this->load->model('Jornada_model');
        $this->load->model('Equipo_model');
        $data['opc_jornada'] = $this->Jornada_model->r();
        $data['opc_local'] = $this->Equipo_model->r();
        $data['opc_visitante'] = $this->Equipo_model->r();
            frame($this, 'resultado/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Resultado_model');
        try {
            $this->Resultado_model->u($id, $_POST);
            header('Location:' . base_url() . 'resultado/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/u?id=' . $id);
        }
    }

    // resultado/listar?j=valor  -> muestra los resultados de un/a jornada
    function listar()
    {
        $valor = isset($_GET['j']) ? $_GET['j'] : null;
        $this->load->model('Resultado_model');
        try {
            $r = $this->Resultado_model->listarPor($valor);
            $data['padre'] = $r['padre'];
            $data['resultados'] = $r['lista'];
            frame($this, 'resultado/listar', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/r');
        }
    }
}
?>