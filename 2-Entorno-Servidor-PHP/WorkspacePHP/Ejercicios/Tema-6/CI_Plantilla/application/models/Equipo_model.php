<?php
class Equipo_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de equipo no puede estar vacío");
        }
        if (R::findOne('equipo', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El equipo $nombre ya existe");
        }
        $equipo = R::dispense('equipo');
        $equipo->nombre = $nombre;
        R::store($equipo);


    }
    public function r()
    {
        return R::findAll('equipo');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de equipo no puede ser nulo");
        }
        if (R::findOne('equipo', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El equipo de id $id no existe");
        }
        // un equipo con resultados no se puede borrar (los resultados apuntan a él)
        if (R::count('resultado', 'local_id=:id OR visitante_id=:id', [':id' => $id]) > 0) {
            throw new Exception("No se puede borrar: el equipo tiene resultados");
        }
        R::trash('equipo', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de equipo no puede ser nulo");
        }
        if (R::findOne('equipo', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El equipo de id $id no existe");
        }
        return R::load('equipo', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de equipo no puede estar vacío");
        }
        $equipo = R::load('equipo', $id);
        if ($equipo->id == 0) {
            throw new Exception("El id de equipo no existe");
        }
        if (R::findOne('equipo', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El equipo $nombre ya existe");
        }
        $equipo->nombre = $nombre;
        R::store($equipo);
    }
}
?>