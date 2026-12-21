<?php
class Grupo_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de grupo no puede estar vacío");
        }
        if (R::findOne('grupo', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El grupo $nombre ya existe");
        }
        $grupo = R::dispense('grupo');
        $grupo->nombre = $nombre;
        R::store($grupo);


    }
    public function r()
    {
        return R::findAll('grupo');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de grupo no puede ser nulo");
        }
        if (R::findOne('grupo', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El grupo de id $id no existe");
        }
        R::trash('grupo', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de grupo no puede ser nulo");
        }
        if (R::findOne('grupo', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El grupo de id $id no existe");
        }
        return R::load('grupo', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de grupo no puede estar vacío");
        }
        $grupo = R::load('grupo', $id);
        if ($grupo->id == 0) {
            throw new Exception("El id de grupo no existe");
        }
        if (R::findOne('grupo', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El grupo $nombre ya existe");
        }
        $grupo->nombre = $nombre;
        R::store($grupo);
    }
}
?>