<?php
class Compania_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de compania no puede estar vacío");
        }
        if (R::findOne('compania', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El compania $nombre ya existe");
        }
        $compania = R::dispense('compania');
        $compania->nombre = $nombre;
        R::store($compania);


    }
    public function r()
    {
        return R::findAll('compania');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de compania no puede ser nulo");
        }
        if (R::findOne('compania', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El compania de id $id no existe");
        }
        R::trash('compania', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de compania no puede ser nulo");
        }
        if (R::findOne('compania', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El compania de id $id no existe");
        }
        return R::load('compania', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de compania no puede estar vacío");
        }
        $compania = R::load('compania', $id);
        if ($compania->id == 0) {
            throw new Exception("El id de compania no existe");
        }
        if (R::findOne('compania', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El compania $nombre ya existe");
        }
        $compania->nombre = $nombre;
        R::store($compania);
    }
}
?>