<?php
namespace App\Models;
class Oferta {
    private $id_oferta;
    private $descripcion;
    private $fecha_inicio;
    private $fecha_fin;
    private $activa;
    private $id_empresa;

    public function __construct(array $data = []) {
        $this->id_oferta   = $data['id_oferta']   ?? null;
        $this->descripcion = $data['descripcion'] ?? '';
        $this->fecha_inicio = $data['fecha_inicio'] ?? null;
        $this->fecha_fin   = $data['fecha_fin']   ?? null;
        $this->activa      = $data['activa']      ?? 1;
        $this->id_empresa  = $data['id_empresa']  ?? null;
    }

    // GETTERS
    public function getIdOferta()   { return $this->id_oferta; }
    public function getDescripcion() { return $this->descripcion; }
    public function getFechaInicio() { return $this->fecha_inicio; }
    public function getFechaFin() { return $this->fecha_fin; }
    public function getActiva() { return $this->activa; }
    public function getIdEmpresa() { return $this->id_empresa; }

    // SETTERS
    public function setIdOferta($id) { $this->id_oferta = $id; }
    public function setDescripcion($d) { $this->descripcion = $d; }
    public function setFechaInicio($f) { $this->fecha_inicio = $f; }
    public function setFechaFin($f) { $this->fecha_fin = $f; }
    public function setActiva($a) { $this->activa = $a; }
    public function setIdEmpresa($idEmp) { $this->id_empresa = $idEmp; }
}
