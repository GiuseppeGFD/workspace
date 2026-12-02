<?php
class Pais_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de pais no puede estar vacío");
        }
        if (R::findOne('pais', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El pais $nombre ya existe");
        }
        $pais = R::dispense('pais');
        $pais->nombre = $nombre;
        R::store($pais);


    }
    public function r()
    {
        return R::findAll('pais');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de pais no puede ser nulo");
        }
        if (R::findOne('pais', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El pais de id $id no existe");
        }
        R::trash('pais', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de pais no puede ser nulo");
        }
        if (R::findOne('pais', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El pais de id $id no existe");
        }
        return R::load('pais', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de pais no puede estar vacío");
        }
        $pais = R::load('pais', $id);
        if ($pais->id == 0) {
            throw new Exception("El id de pais no existe");
        }
        if (R::findOne('pais', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El pais $nombre ya existe");
        }
        $pais->nombre = $nombre;
        R::store($pais);
    }
}
?>