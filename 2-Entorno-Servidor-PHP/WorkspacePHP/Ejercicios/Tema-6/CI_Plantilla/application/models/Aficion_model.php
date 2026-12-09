<?php
class Aficion_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de afición no puede estar vacío");
        }
        if (R::findOne('aficion', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("La afición $nombre ya existe");
        }
        $aficion = R::dispense('aficion');
        $aficion->nombre = $nombre;
        R::store($aficion);


    }
    public function r()
    {
        return R::findAll('aficion');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de afición no puede ser nulo");
        }
        if (R::findOne('aficion', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("La afición de id $id no existe");
        }
        R::trash('aficion', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de afición no puede ser nulo");
        }
        if (R::findOne('aficion', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("La afición de id $id no existe");
        }
        return R::load('aficion', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de afición no puede estar vacío");
        }
        $aficion = R::load('aficion', $id);
        if ($aficion->id == 0) {
            throw new Exception("El id de afición no existe");
        }
        if (R::findOne('aficion', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("La afición $nombre ya existe");
        }
        $aficion->nombre = $nombre;
        R::store($aficion);
    }
}
?>