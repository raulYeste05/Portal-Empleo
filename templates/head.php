<!-- templates/head.php -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $this->e($title) ?></title>

<!-- Estilos comunes -->
<link rel="stylesheet" href="css/main.css">

<!-- Estilos específicos que se inyecten desde cada vista -->
<?= $this->section('extraHead') ?>
