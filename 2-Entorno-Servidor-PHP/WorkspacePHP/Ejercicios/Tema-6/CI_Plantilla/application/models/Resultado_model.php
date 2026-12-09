<?php
// Resultado(gl, gv) + 3 relaciones:
//   jornada   -> N-1 con Jornada          (1 jornada tiene N resultados)
//   local     -> N-1 con Equipo (ALIAS)   \  dos relaciones a la MISMA tabla:
//   visitante -> N-1 con Equipo (ALIAS)   /  se usan alias y fetchAs
// El enunciado permite Getafe-Getafe y repetir equipos en la jornada: NO se validan.
class Resultado_model extends CI_Model
{
    private function validar($jornadaId, $localId, $visitanteId, $gl, $gv)
    {
        if (R::load('jornada', $jornadaId)->id == 0) {
            throw new Exception("Debes elegir una jornada que exista");
        }
        if (R::load('equipo', $localId)->id == 0) {
            throw new Exception("Debes elegir un equipo local que exista");
        }
        if (R::load('equipo', $visitanteId)->id == 0) {
            throw new Exception("Debes elegir un equipo visitante que exista");
        }
        if (!ctype_digit((string) $gl) || !ctype_digit((string) $gv)) {
            throw new Exception("Los goles deben ser números enteros mayores o iguales que 0");
        }
    }

    private function rellenar($resultado, $jornadaId, $localId, $visitanteId, $gl, $gv)
    {
        $resultado->gl = (int) $gl;
        $resultado->gv = (int) $gv;
        $resultado->jornada = R::load('jornada', $jornadaId);     // N-1
        $resultado->local = R::load('equipo', $localId);          // alias "local"     -> columna local_id
        $resultado->visitante = R::load('equipo', $visitanteId);  // alias "visitante" -> columna visitante_id
        R::store($resultado);                                     // siempre se guarda desde el lado N
    }

    public function c($jornadaId, $localId, $visitanteId, $gl, $gv)
    {
        $this->validar($jornadaId, $localId, $visitanteId, $gl, $gv);
        $this->rellenar(R::dispense('resultado'), $jornadaId, $localId, $visitanteId, $gl, $gv);
    }

    // todos los resultados
    public function r()
    {
        return R::findAll('resultado', 'ORDER BY jornada_id, id');
    }

    // resultados de UNA jornada, que llega por su NÚMERO (no por su id). null si no existe.
    public function leerPorJornada($numero)
    {
        $jornada = R::findOne('jornada', 'numero=:numero', [':numero' => $numero]);
        if ($jornada == null) {
            return null;
        }
        return ['jornada' => $jornada, 'resultados' => $jornada->ownResultadoList];
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de resultado no puede ser nulo");
        }
        $resultado = R::load('resultado', $id);
        if ($resultado->id == 0) {
            throw new Exception("El resultado de id $id no existe");
        }
        return $resultado;
    }

    public function u($id, $jornadaId, $localId, $visitanteId, $gl, $gv)
    {
        $resultado = $this->getById($id);
        $this->validar($jornadaId, $localId, $visitanteId, $gl, $gv);
        $this->rellenar($resultado, $jornadaId, $localId, $visitanteId, $gl, $gv);
    }

    public function d($id)
    {
        R::trash($this->getById($id));
    }
}
?>
