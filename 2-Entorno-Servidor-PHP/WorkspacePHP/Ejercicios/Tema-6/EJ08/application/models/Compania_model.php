<?php
class Compania_model extends CI_Model
{
    public function c($codigo, $nombre, $flota)
    {
        if ($codigo == '') {
            throw new Exception("El codigo de compania no puede estar vacío");
        }
        if ($nombre == '') {
            throw new Exception("El nombre de compania no puede estar vacío");
        }
        if ($flota == '') {
            throw new Exception("La flota de compania no puede estar vacío");
        }
        if (R::findOne('compania', 'codigo=:codigo', [':codigo' => $codigo]) != null) {
            throw new Exception("El compania con codigo $codigo ya existe");
        }
        if (R::findOne('compania', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El compania $nombre ya existe");
        }
        $compania = R::dispense('compania');
        $compania->nombre = $nombre;
        $compania->codigo = $codigo;
        $compania->flota = $flota;
        R::store($compania);


    }
    public function r()
    {
        return R::findAll('compania');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de compania no puede ser nulo");
        }
        if (R::findOne('compania', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El compania de id $id no existe");
        }
        R::trash('compania', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de compania no puede ser nulo");
        }
        if (R::findOne('compania', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El compania de id $id no existe");
        }
        return R::load('compania', $id);
    }

    public function u($id, $codigo, $nombre, $flota)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de compania no puede estar vacío");
        }
        if ($codigo == '') {
            throw new Exception("El codigo de compania no puede estar vacío");
        }
        if (!ctype_digit((string) $flota) || (int) $flota < 1) {
            throw new Exception("La flota debe ser un número entero mayor o igual que 1");
        }
        $compania = R::load('compania', $id);
        if ($compania->id == 0) {
            throw new Exception("El id de compania no existe");
        }
        if (R::findOne('compania', 'nombre=:nombre AND id<>:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("La compania $nombre ya existe");
        }
        if (R::findOne('compania', 'codigo=:codigo AND id<>:id', [':codigo' => $codigo, ':id' => $id]) != null) {
            throw new Exception("una compañia con codigo $codigo ya existe");
        }
        $compania->nombre = $nombre;
        $compania->codigo = $codigo;
        $compania->flota = $flota;
        R::store($compania);
    }
}
?>