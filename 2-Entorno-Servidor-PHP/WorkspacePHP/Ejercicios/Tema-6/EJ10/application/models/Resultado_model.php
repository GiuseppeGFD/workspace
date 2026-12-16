<?php
class Resultado_model extends CI_Model
{
    // Comprueba los datos y devuelve los valores limpios. Si algo falla: Exception
    private function validar($d, $id)
    {
        $v = [];
        // campo gl
        $x = trim((string)(isset($d['gl']) ? $d['gl'] : ''));
        if ($x === '') {
            throw new Exception("El campo gl no puede estar vacío");
        }
        if (!ctype_digit($x) || (int)$x < 0) {
            throw new Exception("El campo gl debe ser un número entero mayor o igual que 0");
        }
        $v['gl'] = (int)$x;
        // campo gv
        $x = trim((string)(isset($d['gv']) ? $d['gv'] : ''));
        if ($x === '') {
            throw new Exception("El campo gv no puede estar vacío");
        }
        if (!ctype_digit($x) || (int)$x < 0) {
            throw new Exception("El campo gv debe ser un número entero mayor o igual que 0");
        }
        $v['gv'] = (int)$x;
        // relación jornada -> jornada
        $v['jornada'] = R::load('jornada', (int)(isset($d['jornada']) ? $d['jornada'] : 0));
        if ($v['jornada']->id == 0) {
            throw new Exception("El valor elegido para jornada no existe");
        }
        // relación local -> equipo
        $v['local'] = R::load('equipo', (int)(isset($d['local']) ? $d['local'] : 0));
        if ($v['local']->id == 0) {
            throw new Exception("El valor elegido para local no existe");
        }
        // relación visitante -> equipo
        $v['visitante'] = R::load('equipo', (int)(isset($d['visitante']) ? $d['visitante'] : 0));
        if ($v['visitante']->id == 0) {
            throw new Exception("El valor elegido para visitante no existe");
        }
        return $v;
    }

    public function c($d)
    {
        $v = $this->validar($d, 0);
        $b = R::dispense('resultado');
        $b->gl = $v['gl'];
        $b->gv = $v['gv'];
        $b->jornada = $v['jornada'];
        $b->local = $v['local'];
        $b->visitante = $v['visitante'];
        R::store($b);
    }

    public function r()
    {
        return R::findAll('resultado', 'ORDER BY id');
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de resultado no puede ser nulo");
        }
        $b = R::load('resultado', $id);
        if ($b->id == 0) {
            throw new Exception("El resultado de id $id no existe");
        }
        return $b;
    }

    public function u($id, $d)
    {
        $b = $this->getById($id);
        $v = $this->validar($d, $b->id);
        $b->gl = $v['gl'];
        $b->gv = $v['gv'];
        $b->jornada = $v['jornada'];
        $b->local = $v['local'];
        $b->visitante = $v['visitante'];
        R::store($b);
    }

    public function d($id)
    {
        $b = $this->getById($id);
        R::trash($b);
    }

    // Busca el/la jornada cuyo numero sea $valor y devuelve sus resultados
    public function listarPor($valor)
    {
        if ($valor === null || $valor === '') {
            throw new Exception("Falta el parámetro j");
        }
        $padre = R::findOne('jornada', 'numero=:v', [':v' => $valor]);
        if ($padre == null) {
            throw new Exception("El/la jornada $valor no existe");
        }
        $lista = R::find('resultado', 'jornada_id=:id ORDER BY id', [':id' => $padre->id]);
        return ['padre' => $padre, 'lista' => $lista];
    }
}
?>