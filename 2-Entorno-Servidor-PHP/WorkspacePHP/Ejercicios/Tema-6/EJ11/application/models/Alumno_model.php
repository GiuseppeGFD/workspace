<?php
class Alumno_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de alumno no puede estar vacío");
        }
        if (R::findOne('alumno', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El alumno $nombre ya existe");
        }
        $alumno = R::dispense('alumno');
        $alumno->nombre = $nombre;
        R::store($alumno);


    }
    public function r()
    {
        return R::findAll('alumno');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de alumno no puede ser nulo");
        }
        if (R::findOne('alumno', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El alumno de id $id no existe");
        }
        R::trash('alumno', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de alumno no puede ser nulo");
        }
        if (R::findOne('alumno', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El alumno de id $id no existe");
        }
        return R::load('alumno', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de alumno no puede estar vacío");
        }
        $alumno = R::load('alumno', $id);
        if ($alumno->id == 0) {
            throw new Exception("El id de alumno no existe");
        }
        if (R::findOne('alumno', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El alumno $nombre ya existe");
        }
        $alumno->nombre = $nombre;
        R::store($alumno);
    }
}
?>