<?php
class Aeropuerto_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de aeropuerto no puede estar vacío");
        }
        if (R::findOne('aeropuerto', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El aeropuerto $nombre ya existe");
        }
        $aeropuerto = R::dispense('aeropuerto');
        $aeropuerto->nombre = $nombre;
        R::store($aeropuerto);


    }
    public function r()
    {
        return R::findAll('aeropuerto');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de aeropuerto no puede ser nulo");
        }
        if (R::findOne('aeropuerto', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El aeropuerto de id $id no existe");
        }
        R::trash('aeropuerto', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de aeropuerto no puede ser nulo");
        }
        if (R::findOne('aeropuerto', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El aeropuerto de id $id no existe");
        }
        return R::load('aeropuerto', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de aeropuerto no puede estar vacío");
        }
        $aeropuerto = R::load('aeropuerto', $id);
        if ($aeropuerto->id == 0) {
            throw new Exception("El id de aeropuerto no existe");
        }
        if (R::findOne('aeropuerto', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El aeropuerto $nombre ya existe");
        }
        $aeropuerto->nombre = $nombre;
        R::store($aeropuerto);
    }
}
?>