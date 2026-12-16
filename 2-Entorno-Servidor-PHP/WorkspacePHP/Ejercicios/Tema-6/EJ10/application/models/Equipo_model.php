<?php
class Equipo_model extends CI_Model
{
    // Comprueba los datos y devuelve los valores limpios. Si algo falla: Exception
    private function validar($d, $id)
    {
        $v = [];
        // campo nombre
        $x = trim((string)(isset($d['nombre']) ? $d['nombre'] : ''));
        if ($x === '') {
            throw new Exception("El campo nombre no puede estar vacío");
        }
        $v['nombre'] = $x;
        if (R::findOne('equipo', 'nombre=:v AND id<>:id', [':v' => $v['nombre'], ':id' => $id]) != null) {
            throw new Exception("Ya existe un registro de equipo con nombre " . $v['nombre']);
        }
        return $v;
    }

    public function c($d)
    {
        $v = $this->validar($d, 0);
        $b = R::dispense('equipo');
        $b->nombre = $v['nombre'];
        R::store($b);
    }

    public function r()
    {
        return R::findAll('equipo', 'ORDER BY id');
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de equipo no puede ser nulo");
        }
        $b = R::load('equipo', $id);
        if ($b->id == 0) {
            throw new Exception("El equipo de id $id no existe");
        }
        return $b;
    }

    public function u($id, $d)
    {
        $b = $this->getById($id);
        $v = $this->validar($d, $b->id);
        $b->nombre = $v['nombre'];
        R::store($b);
    }

    public function d($id)
    {
        $b = $this->getById($id);
        if (R::count('resultado', 'local_id=:id', [':id' => $id]) > 0) {
            throw new Exception("No se puede borrar: hay registros de resultado que lo usan");
        }
        if (R::count('resultado', 'visitante_id=:id', [':id' => $id]) > 0) {
            throw new Exception("No se puede borrar: hay registros de resultado que lo usan");
        }
        R::trash($b);
    }
}
?>