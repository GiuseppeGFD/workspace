<?php
// MODELO de "persona". Aquí (y SOLO aquí) va RedBean. Nunca $_POST / $_GET / $_SESSION.
// Persona tiene 3 campos propios (nombre, edad, email), pertenece a un país (relación N-1)
// y tiene varias aficiones (relación N-N, con checkboxes).
class Persona_model extends CI_Model
{
    // ---------- validación común a c() y u() ----------
    private function validar($nombre, $edad, $email, $paisId)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }
        if (!is_numeric($edad) || $edad < 0 || $edad > 120) {
            throw new Exception("La edad debe ser un número entre 0 y 120");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El email no es válido");
        }
        if (R::load('pais', $paisId)->id == 0) {
            throw new Exception("Debes elegir un país que exista");
        }
    }

    // N-N: sustituye las aficiones de la persona por las marcadas ($ids = array de ids de aficion)
    private function asignarAficiones($persona, $ids)
    {
        $persona->sharedAficionList = [];                    // vaciar
        foreach ((array) $ids as $id) {
            $aficion = R::load('aficion', $id);
            if ($aficion->id != 0) {
                $persona->sharedAficionList[] = $aficion;    // añadir (desde cualquier lado)
            }
        }
    }

    // ---------- CREATE ----------
    public function c($nombre, $edad, $email, $paisId, $aficiones = [])
    {
        $this->validar($nombre, $edad, $email, $paisId);
        if (R::findOne('persona', 'email=:email', [':email' => $email]) != null) {
            throw new Exception("Ya existe una persona con el email $email");
        }
        $persona = R::dispense('persona');
        $persona->nombre = $nombre;       // cada campo nuevo = una línea
        $persona->edad = $edad;           // (RedBean crea la columna sola)
        $persona->email = $email;
        $persona->pais = R::load('pais', $paisId);   // N-1: crea la columna pais_id
        $this->asignarAficiones($persona, $aficiones);
        R::store($persona);
    }

    // ---------- READ (todos) ----------
    public function r()
    {
        return R::findAll('persona', 'ORDER BY nombre');
    }

    // ---------- READ (uno) ----------
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        $persona = R::load('persona', $id);
        if ($persona->id == 0) {
            throw new Exception("La persona de id $id no existe");
        }
        return $persona;
    }

    // ---------- UPDATE ----------
    public function u($id, $nombre, $edad, $email, $paisId, $aficiones = [])
    {
        $persona = $this->getById($id);
        $this->validar($nombre, $edad, $email, $paisId);
        // el email no puede repetirse en OTRA persona (la propia sí puede conservarlo)
        if (R::findOne('persona', 'email=:email AND id<>:id', [':email' => $email, ':id' => $id]) != null) {
            throw new Exception("Ya existe otra persona con el email $email");
        }
        $persona->nombre = $nombre;
        $persona->edad = $edad;
        $persona->email = $email;
        $persona->pais = R::load('pais', $paisId);
        $this->asignarAficiones($persona, $aficiones);
        R::store($persona);
    }

    // ---------- DELETE ----------
    public function d($id)
    {
        $persona = $this->getById($id);
        R::trash($persona);
    }
}
?>
