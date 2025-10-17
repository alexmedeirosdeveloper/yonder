<?php
/**
 * Template Name: Morada Pablo Picasso
 */

get_header(); ?>

<section class="imovel d-flex align-items-center">
  <div class="container-fluid">



      <!-- Compromisso Yonder -->
        <div class="container-fluid">
          <div class="row">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/morada pablo picasso/morada-pablo-picasso.avif" alt="Yonder Incorporadora" class="img-fluid">
          </div>
        </div>

      <!-- Coluna da direita -->
        <div class="col-lg-12 d-flex">
      <video class="video-home" autoplay muted loop>
      <source src="<?php echo get_template_directory_uri(); ?>/assets/img/morada pablo picasso/morada-pablo-picasso-video.mp4" type="video/mp4">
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
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/morada pablo picasso/morada-pablo-picasso-sobre.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>EDIFÍCIO MORADA PABLO PICASSO</h3>
                <p>
                Edifício Morada Pablo Picasso é um projeto moderno e diferenciado, com plantas que atendem a sua necessidade! Localizado na Vila Formosa, perto de tudo que você precisa, com fácil acesso a transporte publico. Fica a 500m do Shopping Anália Franco, próximo ao Parque Ceret, Faculdade Cruzeiro do Sul e Centro Comercial da Vila Formosa, onde você encontra diversos comércios para facilitar o seu dia a dia.
                </p>
                <p><strong>Entrega em Julho de 2027</strong></p>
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
              <h3>CONHEÇA A LOCALIZAÇÃO DO EDIFÍCIO MORADA PABLO PICASSO</h3>
              <p>
              Rua Arapaçu, 455 - Vila Formosa - São Paulo SP
              </p>
              <ul>
                <li>
                <p>500m do Shopping Anália Franco</p>
                </li>
                <li>
                <p>Próximo ao Parque Ceret</p>
                </li>
                <li>
                <p>Próximo Faculdade Cruzeiro do Sul</p>
                </li>
                <li>
                <p>Próximo Centro Comercial da Vila Formosa</p>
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
              <h3>DIFERENCIAL DO EDIFÍCIO MORADA PABLO PICASSO</h3>
              <ul>
                <li>
                <p>Lavanderia (Pay Per Use)</p>
                </li>
                <li>
                <p>Elevadores</p>
                </li>
                <li>
                <p>Pet Place</p>
                </li>
                <li>
                <p>Churrasqueira a carvão</p>
                </li>
                <li>
                <p>Coworking</p>
                </li>
                <li>
                <p>Academia</p>
                </li>
                <li>
                <p>Mini mercado</p>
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
              <h3>LAZER DO EDIFÍCIO MORADA PABLO PICASSO</h3>
              <ul>
                <li>
                <p>Brinquedoteca</p>
                </li>
                <li>
                <p>Salão de Festa</p>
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
              <h3>PLANTAS DO EDIFÍCIO MORADA PABLO PICASSO</h3>
              <a href="https://www.yonderincorporadora.com.br/_files/ugd/b07072_fb712c400c44454fb4db239c5777c72d.pdf">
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
      <?php get_template_part('template-parts/includes/morada pablo picasso/morada-pablo-picasso'); ?>
    </div>
  </section>


        <!-- Formulário de contato -->

<section class="saiba-mais py-5">
      <div class="container-fluid">
        <div class="row g-0 align-items-center">

          <!-- Coluna esquerda (imagem) -->
          <div class="col-lg-6">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/morada pablo picasso/morada-pablo-picasso-contact.avif" alt="Imagem do Imóvel" class="img-fluid w-100 h-100 object-fit-cover">
          </div>

          <!-- Coluna direita (formulário) -->
          <div class="col-lg-6 text-white d-flex flex-column p-3">
            <h2 class="text-center mb-4">Saiba mais</h2>

            <div class="form-wrapper bg-white p-4 shadow mx-auto">

              <!-- Aqui entra o shortcode do Contact Form 7 -->
              <?php echo do_shortcode('[contact-form-7 id="b4e02e0" title="Morada Pablo Picasso"]'); ?>
            </div>
          </div>

        </div>
      </div>
    </div>

    <?php get_footer(); ?>