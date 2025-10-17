<?php
/**
 * Template Name: Maximus Residence
 */

get_header(); ?>

<section class="imovel d-flex align-items-center">
  <div class="container-fluid">



      <!-- Compromisso Yonder -->
        <div class="container-fluid">
          <div class="row">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/maximus residence/maximus-residence.avif" alt="Yonder Incorporadora" class="img-fluid">
          </div>
        </div>

      <!-- Coluna da direita -->
        <div class="col-lg-12 d-flex">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/maximus residence/maximus-residence-video.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>


  

    <ul class="nav nav-tabs custom-tabs" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="sobre-tab" data-bs-toggle="tab" data-bs-target="#sobre" type="button" role="tab" aria-controls="sobre" aria-selected="true">Sobre</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="localizacao-tab" data-bs-toggle="tab" data-bs-target="#localizacao" type="button" role="tab" aria-controls="localizacao" aria-selected="false">Localização</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="diferenciais-tab" data-bs-toggle="tab" data-bs-target="#diferenciais" type="button" role="tab" aria-controls="diferenciais" aria-selected="false">Diferenciais</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="lazer-tab" data-bs-toggle="tab" data-bs-target="#lazer" type="button" role="tab" aria-controls="lazer" aria-selected="false">Lazer</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="plantas-tab" data-bs-toggle="tab" data-bs-target="#plantas" type="button" role="tab" aria-controls="plantas" aria-selected="false">Plantas</button>
      </li>
    </ul>

    <div class="tab-content bg-yellow p-5 d-flex align-items-center" id="myTabContent">
      <div class="tab-pane fade show active" id="sobre" role="tabpanel" aria-labelledby="sobre-tab">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-12">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/maximus residence/maximus-residence-sobre.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>EDIFÍCIO MAXIMUS RESIDENCE</h3>
                <p>
                Edifício Maximus Residence é um projeto moderno e diferenciado, com plantas que atendem a sua necessidade! Localizado na Penha, pertinho de tudo que você precisa no seu dia a dia, com fácil acesso a transporte público, Avenidas Radial, Shopping Penha, Metrô, etc.
                </p>
                <p><strong>Entrega em Dezembro de 2027</strong></p>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="localizacao" role="tabpanel" aria-labelledby="localizacao-tab">
        <div class="container">
          <div class="row">
            <div class="col-lg-6 col-md-12">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/localizacao.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>CONHEÇA A LOCALIZAÇÃO DO EDIFÍCIO MAXIMUS RESIDENCE</h3>
              <p>
              Rua Santo Afonso, 134 - Penha - São Paulo SP
              </p>
              <ul>
                <li>
                <p>10 min a pé do Shopping Penha</p>
                </li>
                <li>
                <p>15 min a pé do Metrô Penha.</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="diferenciais" role="tabpanel" aria-labelledby="diferenciais-tab">
        <div class="container">
          <div class="row">
            <div class="col-lg-6 col-md-12">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/diferenciais.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>DIFERENCIAIS DO EDIFÍCIO MAXIMUS RESIDENCE</h3>
              <ul>
                <li>
                <p>3 Elevadores</p>
                </li>
                <li>
                <p>Coworking</p>
                </li>
                <li>
                <p>Mini mercado</p>
                </li>
                <li>
                <p>Lavanderia (Pay Per Use)</p>
                </li>
                <li>
                <p>Pet place</p>
                </li>
                <li>
                <p>Academia</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="lazer" role="tabpanel" aria-labelledby="lazer-tab">
        <div class="container">
          <div class="row">
            <div class="col-lg-6 col-md-12">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/lazer.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>LAZER DO EDIFÍCIO MAXIMUS RESIDENCE</h3>
              <ul>
                <li>
                <p>Brinquedoteca</p>
                </li>
                <li>
                <p>Salão de Festa</p>
                </li>
                <li>
                <p>Espaço Luau</p>
                </li>
                <li>
                <p>Quadra poliesportiva</p>
                </li>
                <li>
                <p>Playground</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="plantas" role="tabpanel" aria-labelledby="plantas-tab">
        <div class="container">
          <div class="row">
            <div class="col-lg-6 col-md-12">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/plantas.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>PLANTAS DO EDIFÍCIO MAXIMUS RESIDENCE</h3>
              <a href="https://b070720d-dfeb-4100-b5d7-b219c6faeb99.usrfiles.com/ugd/b07072_56a0c788a7e2486d924d47f829782b16.pdf">
                <p>
                  Clique aqui para ver as plantas
                </p>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    
  </section>

  <section class="imovel d-flex align-items-center">
    <div class="container">
      <?php get_template_part('template-parts/includes/maximus residence/maximus-residence'); ?>
    </div>
  </section>

        <!-- Coluna da direita -->
        <div class="col-lg-12 d-flex">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/maximus residence/maximus-residence-video2.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>

        <!-- Formulário de contato -->

<section class="saiba-mais py-5">
      <div class="container-fluid">
        <div class="row g-0 align-items-center">

          <!-- Coluna esquerda (imagem) -->
          <div class="col-lg-6 p-0">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/maximus residence/maximus-residence-contact.avif" alt="Imagem do Imóvel" class="img-fluid w-100 h-100 object-fit-cover">
          </div>

          <!-- Coluna direita (formulário) -->
          <div class="col-lg-6 text-white d-flex flex-column p-3">
            <h2 class="text-center mb-4">Saiba mais</h2>

            <div class="form-wrapper bg-white p-4 shadow mx-auto">

              <!-- Aqui entra o shortcode do Contact Form 7 -->
              <?php echo do_shortcode('[contact-form-7 id="c85d1ef" title="Maximus Residence"]'); ?>
            </div>
          </div>

        </div>
      </div>
    </div>

    <?php get_footer(); ?>