<?php
namespace App\Services;

use App\Repositories\UserRepo;
use App\Repositories\EmpresaRepo;
use App\Models\Empresa;
use Exception;
use App\Services\EmailService;


class RegistroUserEmpresa {
    private $userRepo;
    private $empresaRepo;
    private $db;

    public function __construct() {
        $this->userRepo = new UserRepo();
        $this->empresaRepo = new EmpresaRepo();
        $this->db = (new \App\Repositories\DatabaseConnection())->getConnection();
    }

    public function registrar(array $data): void {
        try {
            // Iniciar transacción para los alumnos y los user
            $this->db->beginTransaction();

            //  Crear usuario
            $idUser = $this->userRepo->insert([
                'gmail' => $data['gmail'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'id_rol' => 3 // rol de empresa
            ]);

            //  Crear objeto empresa
            $empresa = new Empresa($data);
            $empresa->setIdUser($idUser);

            // Insertar empresa asociada
            $this->empresaRepo->insert($empresa);

            // Confirmar transacción
            $this->db->commit();

            // Enviar correo de bienvenida
            $mail = new EmailService();
            $html = $mail->plantillaBienvenida($data['nombre_empresa'] ?? $data['gmail']);
            $mail->enviarCorreo($data['gmail'], "Bienvenido a Portal Empleo", $html);


        } catch (Exception $e) {
            $this->db->rollBack();
            throw new Exception("Error al registrar empresa: " . $e->getMessage());
        }
    }
}
