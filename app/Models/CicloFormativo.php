<?php
namespace App\Models;

class CicloFormativo {
    private ?int $id_ciclo;
    private ?string $nombre;
    private ?string $descripcion;
    private ?string $fecha_inicio;
    private ?string $fecha_fin;

    public function __construct(array $data = []) {
        $this->id_ciclo = $data['id_ciclo'] ?? null;
        $this->nombre = $data['nombre'] ?? null;
        $this->descripcion = $data['descripcion'] ?? null;
        $this->fecha_inicio = $data['fecha_inicio'] ?? null;
        $this->fecha_fin = $data['fecha_fin'] ?? null;
    }

    public function getIdCiclo(): ?int { return $this->id_ciclo; }
    public function getNombre(): ?string { return $this->nombre; }
    public function getDescripcion(): ?string { return $this->descripcion; }
}
