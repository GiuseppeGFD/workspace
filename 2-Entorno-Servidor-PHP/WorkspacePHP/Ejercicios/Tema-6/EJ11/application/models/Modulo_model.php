<?php
class Modulo_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de modulo no puede estar vacío");
        }
        if (R::findOne('modulo', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El modulo $nombre ya existe");
        }
        $modulo = R::dispense('modulo');
        $modulo->nombre = $nombre;
        R::store($modulo);


    }
    public function r()
    {
        return R::findAll('modulo');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de modulo no puede ser nulo");
        }
        if (R::findOne('modulo', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El modulo de id $id no existe");
        }
        R::trash('modulo', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de modulo no puede ser nulo");
        }
        if (R::findOne('modulo', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El modulo de id $id no existe");
        }
        return R::load('modulo', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de modulo no puede estar vacío");
        }
        $modulo = R::load('modulo', $id);
        if ($modulo->id == 0) {
            throw new Exception("El id de modulo no existe");
        }
        if (R::findOne('modulo', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El modulo $nombre ya existe");
        }
        $modulo->nombre = $nombre;
        R::store($modulo);
    }
}
?>