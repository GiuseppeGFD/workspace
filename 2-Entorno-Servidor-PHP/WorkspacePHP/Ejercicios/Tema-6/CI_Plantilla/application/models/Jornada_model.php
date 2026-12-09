<?php
// Jornada(numero, ini, fin). El "numero" es lo que ve el usuario; no se repite.
class Jornada_model extends CI_Model
{
    private function validar($numero, $ini, $fin)
    {
        if ($numero === null || $numero === '') {
            throw new Exception("El número de jornada no puede estar vacío");
        }
        if (!ctype_digit((string) $numero) || (int) $numero < 1) {
            throw new Exception("El número de jornada debe ser un entero mayor o igual que 1");
        }
        if ($ini == '' || $fin == '') {
            throw new Exception("Las fechas de inicio y fin no pueden estar vacías");
        }
    }

    public function c($numero, $ini, $fin)
    {
        $this->validar($numero, $ini, $fin);
        if (R::findOne('jornada', 'numero=:numero', [':numero' => $numero]) != null) {
            throw new Exception("La jornada $numero ya existe");
        }
        $jornada = R::dispense('jornada');
        $jornada->numero = (int) $numero;
        $jornada->ini = $ini;
        $jornada->fin = $fin;
        R::store($jornada);
    }

    public function r()
    {
        return R::findAll('jornada', 'ORDER BY numero');
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de jornada no puede ser nulo");
        }
        $jornada = R::load('jornada', $id);
        if ($jornada->id == 0) {
            throw new Exception("La jornada de id $id no existe");
        }
        return $jornada;
    }

    public function u($id, $numero, $ini, $fin)
    {
        $jornada = $this->getById($id);
        $this->validar($numero, $ini, $fin);
        if (R::findOne('jornada', 'numero=:numero AND id<>:id', [':numero' => $numero, ':id' => $id]) != null) {
            throw new Exception("Ya existe otra jornada con el número $numero");
        }
        $jornada->numero = (int) $numero;
        $jornada->ini = $ini;
        $jornada->fin = $fin;
        R::store($jornada);
    }

    public function d($id)
    {
        $jornada = $this->getById($id);
        R::trashAll($jornada->ownResultadoList);   // primero sus resultados (1 jornada -> N resultados)
        R::trash($jornada);
    }
}
?>
