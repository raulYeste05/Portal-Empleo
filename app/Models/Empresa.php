<?php
namespace App\Models;

class Empresa {
    private ?int $id_empresa;
    private ?string $nombre_empresa;
    private ?string $direccion;
    private ?string $correo_oficial;
    private ?string $correo_contacto;
    private ?string $tlf_contacto;
    private ?string $logotipo;
    private ?int $id_user;

    public function __construct(array $data = []) {
        $this->id_empresa = $data['id_empresa'] ?? null;
        $this->nombre_empresa = $data['nombre_empresa'] ?? null;
        $this->direccion = $data['direccion'] ?? null;
        $this->correo_oficial = $data['correo_oficial'] ?? null;
        $this->correo_contacto = $data['correo_contacto'] ?? null;
        $this->tlf_contacto = $data['tlf_contacto'] ?? null;
        $this->logotipo = $data['logotipo'] ?? null;
        $this->id_user = $data['id_user'] ?? null;
    }

    public function toArray(): array {
        return [
            'id_empresa' => $this->id_empresa,
            'nombre_empresa' => $this->nombre_empresa,
            'direccion' => $this->direccion,
            'correo_oficial' => $this->correo_oficial,
            'correo_contacto' => $this->correo_contacto,
            'tlf_contacto' => $this->tlf_contacto,
            'logotipo' => $this->logotipo ?? 'DefaultLogotipo.jpg',
            'id_user' => $this->id_user
        ];
    }

    // getters
    public function getIdEmpresa(): ?int { return $this->id_empresa; }
    public function getNombreEmpresa(): ?string { return $this->nombre_empresa; }
    public function getDireccion(): ?string { return $this->direccion; }
    public function getCorreoOficial(): ?string { return $this->correo_oficial; }
    public function getCorreoContacto(): ?string { return $this->correo_contacto; }
    public function getTlfContacto(): ?string { return $this->tlf_contacto; }
    public function getLogotipo(): ?string { return $this->logotipo ?? 'DefaultLogotipo.jpg'; }
    public function getIdUser(): ?int { return $this->id_user; }


    //setters
    public function setIdEmpresa(?int $id_empresa): void { $this->id_empresa = $id_empresa; }
    public function setNombreEmpresa(?string $nombre_empresa): void { $this->nombre_empresa = $nombre_empresa; }
    public function setDireccion(?string $direccion): void { $this->direccion = $direccion; }
    public function setCorreoOficial(?string $correo_oficial): void { $this->correo_oficial = $correo_oficial; }
    public function setCorreoContacto(?string $correo_contacto): void { $this->correo_contacto = $correo_contacto; }
    public function setTlfContacto(?string $tlf_contacto): void { $this->tlf_contacto = $tlf_contacto; }
    public function setLogotipo(?string $logotipo): void { $this->logotipo = $logotipo; }
    public function setIdUser(?int $id_user): void { $this->id_user = $id_user; }

}
