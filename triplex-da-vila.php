<?php
/**
 * Template Name: Triplex da Vila
 */

get_header(); ?>

<section class="imovel d-flex align-items-center">
  <div class="container-fluid">



      <!-- Compromisso Yonder -->
        <div class="container-fluid">
          <div class="row">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/triplex da vila/triplex-da-vila.avif" alt="Yonder Incorporadora" class="img-fluid">
          </div>
        </div>

      <!-- Coluna da direita -->
        <div class="col-lg-12 d-flex">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/triplex da vila/triplex-da-vila-video.mp4" type="video/mp4">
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
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/triplex da vila/triplex-da-vila-sobre.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>CONDOMÍNIO RESIDENCIAL TRIPLEX DA VILA</h3>
                <p>
                Condomínio Residencial Triplex da Vila é um empreendimento que soma a qualidade e a experiência YONDER para evoluir o jeito de morar.
                </p>
                <p><strong>Entrega em Janeiro de 2027</strong></p>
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
              <h3>CONHEÇA A LOCALIZAÇÃO DO CONDOMÍNIO RESIDENCIAL TRIPLEX DA VILA</h3>
              <p>
              Rua Dona Escolástica Melchert da Fonseca, n° 981, Vila Matilde, São Paulo
              </p>
              <ul>
                <li>
                <p>400m - Av. Bernadino Brito Fonseca de Carvalho;</p>
                </li>
                <li>
                <p>150m - Av. Waldemar Carlos Pereira;</p>
                </li>
                <li>
                <p>800m - Av. Aricanduva;</p>
                </li>
                <li>
                <p>400m - Praça da Toco;</p>
                </li>
                <li>
                <p>800 - Hospital Santa Clara;</p>
                </li>
                <li>
                <p>1km  M-etrô Vila Matilde;</p>
                </li>
                <li>
                <p>900m - Av. Radial Leste.</p>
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
              <h3>DIFERENCIAIS DO CONDOMÍNIO RESIDENCIAL TRIPLEX DA VILA</h3>
              <ul>
                <li>
                <p>​Unidades Triplex com 135m²;</p>
                </li>
                <li>
                <p>Área Gourmet Exclusiva;</p>
                </li>
                <li>
                <p>Sala integrada;</p>
                </li>
                <li>
                <p>Jardim de inverno;</p>
                </li>
                <li>
                <p>Acabamento Premium.</p>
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
              <h3>LAZER DO TRIPLEX DA VILA</h3>
              <ul>
                <li>
                <p>Playground;</p>
                </li>
                <li>
                <p>Rooftop Exclusivo.</p>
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
              <h3>VEJA AS PLANTAS DO TRIPLEX DA VILA</h3>
              <a href="https://www.yonderincorporadora.com.br/_files/ugd/b07072_caadb9dcd7e74fd6b0a828fc11b3c43f.pdf">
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
      <?php get_template_part('template-parts/includes/triplex da vila/triplex-da-vila'); ?>
    </div>
  </section>


        <!-- Formulário de contato -->

<section class="saiba-mais py-5">
      <div class="container-fluid">
        <div class="row g-0 align-items-center">

          <!-- Coluna esquerda (imagem) -->
          <div class="col-lg-6">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/triplex da vila/triplex-da-vila-contact.avif" alt="Imagem do Imóvel" class="img-fluid w-100 h-100 object-fit-cover">
          </div>

          <!-- Coluna direita (formulário) -->
          <div class="col-lg-6 text-white d-flex flex-column p-3">
            <h2 class="text-center mb-4">Saiba mais</h2>

            <div class="form-wrapper bg-white p-4 shadow mx-auto">

              <!-- Aqui entra o shortcode do Contact Form 7 -->
              <?php echo do_shortcode('[contact-form-7 id="54087c1" title="Triplex da Vila"]'); ?>
            </div>
          </div>

        </div>
      </div>
    </div>

    <?php get_footer(); ?>