<?php
class Persona_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }
        if (R::findOne('persona', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El persona $nombre ya existe");
        }
        $persona = R::dispense('persona');
        $persona->nombre = $nombre;
        R::store($persona);


    }
    public function r()
    {
        return R::findAll('persona');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        if (R::findOne('persona', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El persona de id $id no existe");
        }
        R::trash('persona', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        if (R::findOne('persona', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El persona de id $id no existe");
        }
        return R::load('persona', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }
        $persona = R::load('persona', $id);
        if ($persona->id == 0) {
            throw new Exception("El id de persona no existe");
        }
        if (R::findOne('persona', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El persona $nombre ya existe");
        }
        $persona->nombre = $nombre;
        R::store($persona);
    }
}
?>