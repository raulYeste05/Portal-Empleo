<?php
use App\Helpers\Session;
use App\Repositories\EmpresaRepo;

Session::start();
$empresaSesion = Session::get('usuario');

$empresaRepo = new EmpresaRepo();
$empresa = $empresaRepo->findByUserId($empresaSesion['id_user']);
?>

<?php $this->layout('PaginasEmpresa/LayoutEmpresa', ['title' => 'Perfil Empresa']) ?>

<?php $this->start('contenido') ?>

<div class="perfil-empresa-container">

    <h1 class="perfil-empresa-titulo">Perfil de la Empresa</h1>

    <div class="perfil-empresa-card">

        <div class="perfil-logo">
            <img src="Imagenes/<?= htmlspecialchars($empresa['logotipo'] ?? 'DefaultLogotipo.jpg') ?>" 
                 alt="Logotipo Empresa">
        </div>

        <div class="perfil-datos">
            <p><strong>Nombre:</strong> <?= htmlspecialchars($empresa['nombre_empresa']) ?></p>
            <p><strong>Dirección:</strong> <?= htmlspecialchars($empresa['direccion']) ?></p>
            <p><strong>Correo Oficial:</strong> <?= htmlspecialchars($empresa['correo_oficial']) ?></p>
            <p><strong>Correo Contacto:</strong> <?= htmlspecialchars($empresa['correo_contacto']) ?></p>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($empresa['tlf_contacto']) ?></p>
        </div>

    </div>

    <a href="?page=panelEmpresa" class="btn-volver">⬅️ Volver al panel</a>

</div>

<?php $this->stop() ?>
