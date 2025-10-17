<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=0.75">
  <title>Yonder Incorporadora</title>

  <!-- CSS -->
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/reset.css">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css">

  <!-- Bootstrap CSS (no <head>) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Exemplo, ajustar para as fontes do projeto -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"> 

    <!-- Link Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"
type="text/javascript"></script>
<script src="http://yonder.hypnobox.com.br/web/assets/js/contato.js"
type="text/javascript"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
rel="stylesheet" />


</head>

  <main>

  <header class="site-header">
        <nav class="navbar navbar-expand-lg navbar-dark bg-black shadow-sm">
          <div class="container d-flex justify-content-center">
            
            <!-- Bloco central com logo + menu -->
            <div class="d-flex align-items-center flex-wrap justify-content-center">
              <!-- Logo -->
              <a class="navbar-brand" href="/yonder">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="Yonder Incorporadora" height="60">
              </a>
      
              <!-- Botão toggle (mobile) -->
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
              </button>
      
              <!-- Menu -->
              <div class="collapse navbar-collapse justify-content-center" id="mainMenu">
                <ul class="navbar-nav align-items-center">
                  <li class="nav-item"><a class="nav-link" href="/yonder">Home</a></li>
                  <!-- Submenu Bairros -->
                  <li class="nav-item"><a class="nav-link" href="/yonder/bairros">Bairros</a></li>


                  <!-- Submenu Lançamentos -->
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#projetos" id="projetosDropdown" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Lançamentos
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="projetosDropdown">
                      <li><a class="dropdown-item" href="/yonder/joy">Joy</a></li>
                      <li><a class="dropdown-item" href="/yonder/hope">Hope</a></li>
                      <li><a class="dropdown-item" href="/yonder/kairos">Kairós</a></li>
                      <li><a class="dropdown-item" href="/yonder/impetus">Impetus</a></li>
                      <li><a class="dropdown-item" href="/yonder/emanuele">Emanuele</a></li>
                      <li><a class="dropdown-item" href="/yonder/triplex-da-vila">Triplex da Vila</a></li>
                      <li><a class="dropdown-item" href="/yonder/axia">Axia</a></li>
                      <li><a class="dropdown-item" href="/yonder/agatha">Ágatha</a></li>
                      <li><a class="dropdown-item" href="/yonder/leonor">Leonor</a></li>
                      <li><a class="dropdown-item" href="/yonder/audace">Audace</a></li>
                      <li><a class="dropdown-item" href="/yonder/catherine-styles">Catherine Styles</a></li>
                      <li><a class="dropdown-item" href="/yonder/morada-pablo-picasso">Morada Pablo Picasso</a></li>
                      <li><a class="dropdown-item" href="/yonder/sara">Sara Altos da Vila</a></li>
                    </ul>
                  </li>

                  <!-- Submenu Em Obras -->
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#projetos" id="projetosDropdown" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Em Obras
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="projetosDropdown">
                      <li><a class="dropdown-item" href="/yonder/maximus-residence">Maximus Residence</a></li>
                      <li><a class="dropdown-item" href="/yonder/picasso-smart-house">Picasso Smart House</a></li>
                      <li><a class="dropdown-item" href="/yonder/rose-altos-da-vila">Rose Altos da Vila</a></li>
                      <li><a class="dropdown-item" href="/yonder/edificio-andreia-prime-life">Andréia Prime Life</a></li>
                      <li><a class="dropdown-item" href="/yonder/edificio-victoria-altos-da-vila">Victória Altos da Vila</a></li>
                    </ul>
                  </li>
                  <!-- Submenu Prontos -->
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#projetos" id="projetosDropdown" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Prontos
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="projetosDropdown">
                      <li><a class="dropdown-item" href="/yonder/rosario-viver-prime">Rosário Viver Prime</a></li>
                      <li><a class="dropdown-item" href="/yonder/residencial-diane-prime">Diane Prime</a></li>
                    </ul>
                  </li>
                  <!-- Submenu Yonder Group -->
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="" id="projetosDropdown" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Yonder Group
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="projetosDropdown">
                      <li><a class="dropdown-item" href="/yonder/#yonder">Yonder Capital</a></li>
                      <li><a class="dropdown-item" href="/yonder/#yonder-care">Yonder Care</a></li>
                      <li><a class="dropdown-item" href="/yonder/#yonder-easy">Yonder Easy</a></li>
                      <li><a class="dropdown-item" href="/yonder/#empresa-montihaus">Montihaus</a></li>
                    </ul>
                  </li>
                  <li class="nav-item"><a class="nav-link" href="/yonder/trabalhe-conosco">Trabalhe Conosco</a></li>
                  <li class="nav-item"><a class="nav-link" href="/yonder/#contact">Contato</a></li>
                </ul>
              </div>
            </div>
          </div>
        </nav>
      </header>

