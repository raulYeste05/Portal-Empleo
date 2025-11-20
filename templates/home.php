<?php $this->layout('layout', ['title' => 'Inicio']); ?>

<?php $this->start('contenido') ?>


<section class="principal">
  <h2 class="titulo-principal">Encuentra tu sitio</h2>
  <p class="parrafo">
    Tu próximo desafío profesional te está esperando. Conéctate con oportunidades únicas en tu sector y da el siguiente paso en tu carrera.
  </p>
  <p class="parrafo">
    Únete a una comunidad de profesionales que buscan innovar y crecer. Nuestro sitio web es tu aliado estratégico para descubrir empleo, compartir experiencias y construir una trayectoria profesional exitosa en un mercado laboral en constante evolución.
  </p>
</section>

<section class="contacto">
  <div class="columna">
    <h3>Forma parte del equipo</h3>
    <p>Es muy sencillo, si eres alumno te das de alta y aplicas en las ofertas que vayan publicando las empresas de las áreas que has indicado.</p>
    <a href="?page=registroUser" class="btn-login2">Regístrate</a>
  </div>

  <div class="columna">
    <h4>Contacta con nosotros</h4>
    <p>¿Eres una empresa? Contacta con nosotros para darte de alta y poder optar a personal cualificado que estás buscando.</p>
    <a href="?page=registroUser" class="btn-contacta">Regístrate</a>
  </div>
</section>

<aside class="participa">
  <h5>Últimas empresas</h5>
  <section class="empresas">
    <article class="empresa">
      <img src="Imagenes/AMSYSTEM.png" alt="AM System">
      <h6>AM System</h6>
      <p>Soluciones profesionales para la gestión empresarial accesibles desde cualquier dispositivo con acceso a internet.</p>
    </article>

    <article class="empresa">
      <img src="Imagenes/NTER.png" alt="Nter Tech Services">
      <h6>Nter Tech Services</h6>
      <p>Nter es una empresa especializada en servicios de consultoría tecnológica perteneciente a NWorld.</p>
    </article>

    <article class="empresa">
      <img src="Imagenes/NTTDATA.png" alt="NTT DATA">
      <h6>NTT DATA</h6>
      <p>NTT DATA somos mucho más que una compañía referente en el sector tecnológico a nivel mundial.</p>
    </article>
  </section>
</aside>

<?php $this->stop() ?>
