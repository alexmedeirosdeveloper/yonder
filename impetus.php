<?php
/**
 * Template Name: Impetus
 */

get_header(); ?>

<section class="imovel d-flex align-items-center">
  <div class="container-fluid">



      <!-- Compromisso Yonder -->
        <div class="container-fluid">
          <div class="row">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/impetus/impetus.avif" alt="Yonder Incorporadora" class="img-fluid">
          </div>
        </div>

      <!-- Coluna da direita -->
        <div class="col-lg-12 d-flex">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/impetus/impetus-video.mp4" type="video/mp4">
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
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/impetus/impetus-sobre.avif">
            </div>
            <div class="col-lg-6 col-md-12">
              <h3>EDIFÍCIO RESIDENCIAL IMPETUS</h3>
                <p>
                Chegou o mais novo Yonder, chegou o IMPETUS VILA EMA. Um empreendimento repleto de qualidades que só um autêntico Yonder tem.
                </p>
                <p><strong>Entrega em Julho de 2029</strong></p>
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
              <h3>CONHEÇA A LOCALIZAÇÃO DO EDIFÍCIO RESIDENCIAL IMPETUS</h3>
              <p>
              Rua Juiz de Fora, 729 - Vila Ema, São Paulo - SP
              </p>
              <ul>
                <li>
                <p>250 Metros da Estação Camilo Haddad</p>
                </li>
                <li>
                <p>500 Metros da Avenida Sapopemba</p>
                </li>
                <li>
                <p>200 Metros da Avenida Vila Ema</p>
                </li>
                <li>
                <p>1km da Estação Vila Tolstói</p>
                </li>
                <li>
                <p>650 Metros da Avenida do Oratório</p>
                </li>
                <li>
                <p>300 Metros da Avenida Prof. Luiz Ignácio Anhaia Mello</p>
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
              <h3>DIFERENCIAIS DO EDIFÍCIO HOPE CARRÃO</h3>
              <ul>
                <li>
                <p>Mini Mercado;</p>
                </li>
                <li>
                <p>Lavanderia (Pay Per Use)</p>
                </li>
                <li>
                <p>2 Elevadores;</p>
                </li>
                <li>
                <p>Espaço Lual;</p>
                </li>
                <li>
                <p>Coworking</p>
                </li>
                <li>
                <p>Pet Place</p>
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
              <h3>LAZER DO EDIFÍCIO RESIDENCIAL IMPETUS</h3>
              <ul>
                <li>
                <p>Salão de Festa;</p>
                </li>
                <li>
                <p>Academia</p>
                </li>
                <li>
                <p>Playground;</p>
                </li>
                <li>
                <p>SPA com Sauna;</p>
                </li>
                <li>
                <p>Brinquedoteca</p>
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
              <h3>VEJA AS PLANTAS DO EDIFÍCIO JOY VILA MATILDE</h3>
              <a href="https://www.yonderincorporadora.com.br/_files/ugd/b07072_ede8a300e896482a894a37a0077e180b.pdf">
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
      <?php get_template_part('template-parts/includes/impetus/impetus'); ?>
    </div>
  </section>


        <!-- Formulário de contato -->

<section class="saiba-mais py-5">
      <div class="container-fluid">
        <div class="row g-0 align-items-center">

          <!-- Coluna esquerda (imagem) -->
          <div class="col-lg-6">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/impetus/impetus-contact.avif" alt="Imagem do Imóvel" class="img-fluid w-100 h-100 object-fit-cover">
          </div>

          <!-- Coluna direita (formulário) -->
          <div class="col-lg-6 text-white d-flex flex-column p-3">
            <h2 class="text-center mb-4">Saiba mais</h2>

            <div class="form-wrapper bg-white p-4 shadow mx-auto">

              <!-- Aqui entra o shortcode do Contact Form 7 -->
              <?php echo do_shortcode('[contact-form-7 id="006c093" title="Impetus"]'); ?>
            </div>
          </div>

        </div>
      </div>
    </div>

    <?php get_footer(); ?>