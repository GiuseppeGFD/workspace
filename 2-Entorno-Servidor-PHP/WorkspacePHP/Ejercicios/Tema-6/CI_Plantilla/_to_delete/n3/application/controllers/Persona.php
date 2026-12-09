<?php
// CONTROLADOR de "persona". Patrón de cada acción:
//   1) coger datos de $_POST/$_GET  2) llamar al modelo  3) mostrar vista (frame) o redirigir (PRG)
class Persona extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    // GET: formulario de alta (necesita la lista de países para el <select>)
    function c()
    {
        $this->load->model('Pais_model');
        $this->load->model('Aficion_model');
        $data['paises'] = $this->Pais_model->r();
        $data['aficiones'] = $this->Aficion_model->r();
        frame($this, 'persona/c', $data);
    }

    // POST: guarda. Si va bien -> redirige al listado. Si falla -> prg() con el mensaje.
    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $edad = isset($_POST['edad']) ? $_POST['edad'] : null;
        $email = isset($_POST['email']) ? $_POST['email'] : null;
        $paisId = isset($_POST['pais_id']) ? $_POST['pais_id'] : null;
        $aficiones = isset($_POST['aficiones']) ? $_POST['aficiones'] : [];   // checkboxes: name="aficiones[]"
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->c($nombre, $edad, $email, $paisId, $aficiones);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/c');
        }
    }

    // GET: listado
    function r()
    {
        $this->load->model('Persona_model');
        $data['personas'] = $this->Persona_model->r();
        frame($this, 'persona/r', $data);
    }

    // POST: borrar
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

    // GET: formulario de edición (rellenado con los datos actuales)
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Persona_model');
        $this->load->model('Pais_model');
        $this->load->model('Aficion_model');
        try {
            $data['persona'] = $this->Persona_model->getById($id);
            $data['paises'] = $this->Pais_model->r();
            $data['aficiones'] = $this->Aficion_model->r();
            frame($this, 'persona/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }

    // POST: guarda la edición
    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $edad = isset($_POST['edad']) ? $_POST['edad'] : null;
        $email = isset($_POST['email']) ? $_POST['email'] : null;
        $paisId = isset($_POST['pais_id']) ? $_POST['pais_id'] : null;
        $aficiones = isset($_POST['aficiones']) ? $_POST['aficiones'] : [];   // checkboxes: name="aficiones[]"
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->u($id, $nombre, $edad, $email, $paisId, $aficiones);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/u?id=' . $id);
        }
    }
}
?>
