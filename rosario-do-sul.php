<?php
/**
 * Template Name: Rosário do Sul
 */

get_header(); ?>

<section class="imovel d-flex align-items-center">
  <div class="container-fluid">



      <!-- Compromisso Yonder -->
        <div class="container-fluid">
          <div class="row">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/rosario do sul/rosario-do-sul.avif" alt="Yonder Incorporadora" class="img-fluid">
          </div>
        </div>



                <!-- Formulário de contato -->

                <section class="saiba-mais py-5">
          <div class="container-fluid">
            <div class="row g-0 align-items-center">

              <!-- Coluna esquerda (imagem) -->
              <div class="col-lg-6">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/rosario do sul/rosario-do-sul-contact.avif" alt="Imagem do Imóvel" class="img-fluid w-100 h-100 object-fit-cover">
              </div>

              <!-- Coluna direita (formulário) -->
              <div class="col-lg-6 text-white d-flex flex-column p-3">
                <h2 class="text-center mb-4">Saiba mais</h2>

                <div class="form-wrapper bg-white p-4 shadow mx-auto">

                  <!-- Aqui entra o shortcode do Contact Form 7 -->
                  <?php echo do_shortcode('[contact-form-7 id="edc59ca" title="Rosário Viver Prime"]'); ?>
                </div>
              </div>

              </div>
            </div>
          </div>
        </section>  



      <!-- Coluna da direita -->
    <div class="col-lg-12 d-flex p-0">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/rosario do sul/rosario-do-sul-video.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>

          <!-- Coluna da direita -->
          <div class="col-lg-12 d-flex p-0">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/rosario do sul/rosario-do-sul-video2.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>

          <!-- Coluna da direita -->
          <div class="col-lg-12 d-flex p-0">
      <video class="video-home" autoplay muted loop>
        <source src="<?php echo get_template_directory_uri(); ?>/assets/img/rosario do sul/rosario-do-sul-video3.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>




    <?php get_footer(); ?>