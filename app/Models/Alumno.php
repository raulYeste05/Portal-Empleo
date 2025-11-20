<?php
namespace App\Models;

class Alumno implements \JsonSerializable
{
    private int $id_alumno;
    private ?string $nombre = null;
    private ?string $apellido1 = null;
    private ?string $apellido2 = null;
    private ?string $tlf = null;
    private ?string $f_nacimiento = null;
    private ?string $email = null;
    private ?string $cv = null;
    private ?string $foto_nombre = null;
    



    //Contructor
    public function __construct(array $data = [])
{
    if (!empty($data)) {
        $this->setId($data['id_alumno'] ?? null);
        $this->setNombre($data['nombre'] ?? null);
        $this->setApellido1($data['apellido1'] ?? null);
        $this->setApellido2($data['apellido2'] ?? null);
        $this->setTlf($data['tlf'] ?? null);
        $this->setFNacimiento($data['f_nacimiento'] ?? null);
        $this->setCv($data['cv'] ?? null);
        $this->setFoto($data['foto_nombre'] ?? null);
        $this->setGmailUser($data['gmail_user'] ?? null);
        $this->setCiclos($data['ciclos'] ?? null);
    }
}


    //  Campos derivados del User
    private ?string $gmail_user = null;
    private ?string $ciclos = null;



    // Getters y setters


    public function getId(): int { return $this->id_alumno; }
    public function setId(int $v): void { $this->id_alumno = $v; }

    public function getNombre(): ?string { return $this->nombre; }
    public function setNombre(?string $v): void { $this->nombre = $v; }

    public function getApellido1(): ?string { return $this->apellido1; }
    public function setApellido1(?string $v): void { $this->apellido1 = $v; }

    public function getApellido2(): ?string { return $this->apellido2; }
    public function setApellido2(?string $v): void { $this->apellido2 = $v; }

    public function getTlf(): ?string { return $this->tlf; }
    public function setTlf(?string $v): void { $this->tlf = $v; }

    public function getFNacimiento(): ?string { return $this->f_nacimiento; }
    public function setFNacimiento(?string $v): void { $this->f_nacimiento = $v; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $v): void { $this->email = $v; }

    public function getCv(): ?string { return $this->cv; }
    public function setCv(?string $v): void { $this->cv = $v; }

    public function getFoto(): ?string { return $this->foto_nombre; }
    public function setFoto(?string $v): void { $this->foto_nombre = $v; }

    public function getGmailUser(): ?string { return $this->gmail_user; }
    public function setGmailUser(?string $v): void { $this->gmail_user = $v; }

    public function getCiclos(): ?string { return $this->ciclos; }
    public function setCiclos(?string $v): void { $this->ciclos = $v; }


    //JSON SERIALIZADOR
  

    public function jsonSerialize(): array
    {
        return [
            "id_alumno"    => $this->id_alumno,
            "nombre"       => $this->nombre,
            "apellido1"    => $this->apellido1,
            "apellido2"    => $this->apellido2,
            "tlf"          => $this->tlf,
            "f_nacimiento" => $this->f_nacimiento,
            "email"        => $this->email,
            "cv"           => $this->cv,
            "foto_nombre"  => $this->foto_nombre,
            "gmail_user"   => $this->gmail_user,
            "ciclos"       => $this->ciclos
        ];
    }
}
