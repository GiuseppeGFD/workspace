<?php
class Jornada_model extends CI_Model
{
    // Comprueba los datos y devuelve los valores limpios. Si algo falla: Exception
    private function validar($d, $id)
    {
        $v = [];
        // campo numero
        $x = trim((string)(isset($d['numero']) ? $d['numero'] : ''));
        if ($x === '') {
            throw new Exception("El campo numero no puede estar vacío");
        }
        if (!ctype_digit($x) || (int)$x < 1) {
            throw new Exception("El campo numero debe ser un número entero mayor o igual que 1");
        }
        $v['numero'] = (int)$x;
        if (R::findOne('jornada', 'numero=:v AND id<>:id', [':v' => $v['numero'], ':id' => $id]) != null) {
            throw new Exception("Ya existe un registro de jornada con numero " . $v['numero']);
        }
        // campo ini
        $x = trim((string)(isset($d['ini']) ? $d['ini'] : ''));
        if ($x === '') {
            throw new Exception("El campo ini no puede estar vacío");
        }
        $f = DateTime::createFromFormat('Y-m-d', $x);
        if (!$f || $f->format('Y-m-d') !== $x) {
            throw new Exception("El campo ini no es una fecha válida");
        }
        $v['ini'] = $x;
        // campo fin
        $x = trim((string)(isset($d['fin']) ? $d['fin'] : ''));
        if ($x === '') {
            throw new Exception("El campo fin no puede estar vacío");
        }
        $f = DateTime::createFromFormat('Y-m-d', $x);
        if (!$f || $f->format('Y-m-d') !== $x) {
            throw new Exception("El campo fin no es una fecha válida");
        }
        $v['fin'] = $x;
        return $v;
    }

    public function c($d)
    {
        $v = $this->validar($d, 0);
        $b = R::dispense('jornada');
        $b->numero = $v['numero'];
        $b->ini = $v['ini'];
        $b->fin = $v['fin'];
        R::store($b);
    }

    public function r()
    {
        return R::findAll('jornada', 'ORDER BY id');
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de jornada no puede ser nulo");
        }
        $b = R::load('jornada', $id);
        if ($b->id == 0) {
            throw new Exception("El jornada de id $id no existe");
        }
        return $b;
    }

    public function u($id, $d)
    {
        $b = $this->getById($id);
        $v = $this->validar($d, $b->id);
        $b->numero = $v['numero'];
        $b->ini = $v['ini'];
        $b->fin = $v['fin'];
        R::store($b);
    }

    public function d($id)
    {
        $b = $this->getById($id);
        if (R::count('resultado', 'jornada_id=:id', [':id' => $id]) > 0) {
            throw new Exception("No se puede borrar: hay registros de resultado que lo usan");
        }
        R::trash($b);
    }
}
?>