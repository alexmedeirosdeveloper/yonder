<?php get_header(); ?>


      <body>

<section class="stats-section">
  <div class="container-fluid p-0">
    <div class="row g-0 p-0 m-0">
      
      <!-- Coluna da esquerda -->
      <div class="col-lg-6 bg-warning stats-right d-flex flex-column text-white text-left p-4 hero-content">
        <div class="row">
          <!-- Bloco 1 -->
          <div class="col-12 col-md-4 justify-content-center border-end border-light">
            <div class="bloco">
              <h5>2022</h5>
              <h1 class="fw-bold">15mil</h1>
              <p class="p-hero">
              Metros<br>
              quadrados em<br>
              empreendimentos<br>
              lançados<br>
            </p>
            </div>  

            <div class="bloco">
                <h1 class="fw-bold">4</h1>
                <p class="p-hero">Lançamentos<br>
                  Residenciais
                </p>
            </div>    

            <div class="bloco">
              <h1 class="fw-bold">50</h1>
              <h2 class="text-uppercase">milhões</h2>
            <p class="p-hero">em VGV</p>
            </div>
          </div>

          <!-- Bloco 2 -->
          <div class="col-12 col-md-4 border-end border-light">
            <div class="bloco">
              <h5>2023</h5>
              <h1 class="fw-bold">35mil</h1>
              <p class="p-hero">
                Metros<br>
                quadrados em<br>
                empreendimentos<br>
                lançados<br>
              </p>
            </div>
            <div class="bloco">
              <h1 class="fw-bold">5</h1>
              <p class="p-hero">Lançamentos<br>
                Residenciais
              </p>
            </div>
            <div class="bloco">  
              <h1 class="fw-bold">75</h1>
              <h2 class="text-uppercase">milhões</h2>
              <p class="p-hero">em VGV</p>
            </div>
          </div>

          <!-- Bloco 3 -->
          <div class="col-12 col-md-4">
            <div class="bloco">
              <h5>2024</h5>
              <h1 class="fw-bold">191mil</h1>
              <p class="p-hero">
                Metros<br>
                quadrados em<br>
                empreendimentos<br>
                lançados<br>
              </p>
            </div>
            <div class="bloco">
              <h1 class="fw-bold">8</h1>
              <p class="p-hero">Lançamentos<br>
                Residenciais
              </p>
            </div>
            <div class="bloco">
              <h1 class="fw-bold">325</h1>
              <h2 class="text-uppercase">milhões</h2>
              <p class="p-hero">em VGV</p>
            </div>  
          </div>
        </div>
      </div>

      <!-- Coluna da direita -->
          <div class="col-lg-6 d-flex flex-wrap video-background p-0 m-0">
            <video class="video-home" autoplay muted loop>
              <source src="<?php echo get_template_directory_uri(); ?>/assets/img/video-home.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>

      <!-- Coluna da direita -->
      <div class="col-lg-12 d-flex flex-wrap video-background p-0 m-0">
        <video class="video-home-2" autoplay muted loop>
          <source src="<?php echo get_template_directory_uri(); ?>/assets/img/video-home2.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>

    </div>
  </div>
</section>

<section id="slider">
  <div class="container-fluid">
    <div class="row g-0">
      <div class="col-lg-12 d-flex flex-column text-white text-left p-4">
        <div class="row">
                    <!-- Swiper -->
          <div class="swiper mySwiper">
            <div class="swiper-wrapper">

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/joy">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/joy/joy-sobre.avif" alt="">
                    <h3>Joy</h3>
                    <p>Vila Matilde</p>
                  </a>  
                </div>  
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/hope">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hope/hope-sobre.avif" alt="">
                    <h3>Hope</h3>
                    <p>Carrão</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/kairos">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/kairos/kairos-sobre.avif" alt="">
                    <h3>Edifício Kairós</h3>
                    <p>Guarulhos</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/impetus">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/impetus/impetus-sobre.avif" alt="">
                    <h3>Edifício Impetus</h3>
                    <p>Vila Ema</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/triplex-da-vila">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/triplex da vila/triplex-da-vila-sobre.avif" alt="">
                    <h3>Triplex da Villa</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/axia">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/axia/axia-sobre.avif" alt="">
                    <h3>Edifício Axia</h3>
                    <p>Vila Carrão</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/agatha">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/agatha/agatha-sobre.avif" alt="">
                    <h3>Edifício Ágatha</h3>
                    <p>Anália Franco</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/leonor">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/audace/audace-sobre.avif" alt="">
                    <h3>Edifício Audace</h3>
                    <p>Vila Ema</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/audace">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/leonor/leonor-sobre.avif" alt="">
                    <h3>Edifício Leonor</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/catherine-styles">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/catherine styles/catherine-styles-sobre.avif" alt="">
                    <h3>Edifício Catherine</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/maximus-residence">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/maximus residence/maximus-residence-sobre.avif" alt="">
                    <h3>Edifício Maximus</h3>
                    <p>Penha</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/picasso-smart-house">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/picasso smart house/picasso-smart-house-sobre.avif" alt="">
                    <h3>Picasso Smart</h3>
                    <p>Vila Formosa</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/sara">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/sara/sara-sobre.avif" alt="">
                    <h3>Edifício Sara</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/morada-pablo-picasso">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/morada pablo picasso/morada-pablo-picasso-sobre.avif" alt="">
                    <h3>Edifício Picasso</h3>
                    <p>Vila Formosa</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/diane-prime">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/diane/diane-prime-sobre.avif" alt="">
                    <h3>Edifício Diane</h3>
                    <p>Tatuapé</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/rose">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/rose/rose-sobre.avif" alt="">
                    <h3>Edifício Rose</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/edificio-victoria-altos-da-vila">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/victoria/victoria-sobre.avif" alt="">
                    <h3>Edifício Victória</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/emanuele">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/emanuele/emanuele-sobre.avif" alt="">
                    <h3>Emanuele</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="col-md-12">
                  <a href="/yonder/rose">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/rose/rose-sobre.avif" alt="">
                    <h3>Edifício Rose</h3>
                    <p>Vila Matilde</p>
                  </a>
                </div>
              </div>



            </div>
          <div class="swiper-pagination"></div>
        </div>

        </div>
      </div>  
    </div>
  </div>
</section>


<!-- Compromisso Yonder -->
<section id="yonder" class="bg-1 compromisso d-flex align-items-center">
  <div class="container-fluid">
    <div class="row justify-content-around p-4">
    <div class="col-lg-3 d-flex"></div>
      <div class="col-lg-4 d-flex">
        <div class="card shadow p-5">
          <div class="text-center mb-3">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-logo-preto.avif" alt="Yonder Incorporadora" class="img-fluid" style="max-height:60px;">
          </div>
          <h5 class="fw-bold text-uppercase">Compromisso Yonder.</h5>
          <p>
            A <strong>YONDER</strong> é uma das construtoras e incorporadoras que mais cresce na região leste de São Paulo,
            destacando-se na concepção e execução de projetos imobiliários de excelência.
          </p>
          <p>
            O compromisso <strong>YONDER</strong> reflete a essência do nosso nome, nossa cultura organizacional e o compromisso
            com qualidade e transparência em cada etapa dos projetos.
          </p>
          <p>
            <strong>YONDER</strong>: Dedicação além dos limites, resultados além das expectativas.
          </p>
          <p>
            A <strong>YONDER</strong> não para!
          </p>
        </div>
      </div>
      <div class="col-lg-1 d-flex"></div>
    </div>
  </div>
</section>


<!-- Yonder Easy -->
<section id="yonder-easy" class="bg-2 yondereasy d-flex align-items-center">
  <div class="container-fluid">
    <div class="row justify-content-around p-4">
    <div class="col-lg-3 d-flex"></div>
      <div class="col-lg-4 d-flex">
        <div class="card shadow p-5">
          <div class="text-center mb-3">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-easy.avif" alt="Yonder Incorporadora" class="img-fluid" style="max-height:60px;">
          </div>
          <p>
            <strong>YONDER EASY</strong> YONDER EASY é uma empresa <strong>2YGROUP</strong> criada para facilitar o retorno 
            financeiro realizado pelos investidores e clientes que compraram um de nossos empreendimentos.
          </p>
          <p>
            Vendemos, alugamos e administramos o seu patrimônio. <strong>YONDER EASY</strong> tem uma equipe especializada para tornar esse 
            processo uma experiência lucrativa e sem burocracia.
          </p>
          <p>
            Com uma rede de <strong>1.700 corretores</strong> parceiros espalhados por São Paulo e parcerias com universidades, empresas, imobiliárias e empresários,  
            <strong> retorno financeiro se torna rápido e seguro.</strong>
          </p>
          <p>
            Saiba Mais!
          </p>
        </div>
      </div>
      <div class="col-lg-1 d-flex"></div>
    </div>
  </div>
</section>


<!-- MontiHaus -->
<section id="empresa-montihaus" class="bg-3 montihaus d-flex align-items-center">
  <div class="container-fluid">
    <div class="row justify-content-around p-4">
      <div class="col-lg-3 d-flex"></div>
      <div class="col-lg-4 d-flex">
        <div class="card shadow p-5">
          <div class="text-center mb-3">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/monti-hauz.avif" alt="Yonder Incorporadora" class="img-fluid" style="max-height:60px;">
          </div>
          <p>
            A <strong>MONTHAUS</strong> é uma empresa parceira da <strong>2YGROUP</strong> que oferece aos clientes da <strong>YONDER</strong> condições exclusivas para mobiliar seus apartamentos com estilo e funcionalidade.
            seja para morar, venderou alugar, um imóvel mobiliado valoriza o espaço e confere personalidade única aos ambientes.
          </p>
          <p>
            Com a <strong>MONTHAUS</strong>, você conta com flexibilidade de pagamento e planejamento ainda durante a fase de obras. assim, quando o morador chegar, encontrará o apartamento completamente mobiliado e pronto para uso, unindo praticidade e conforto.
          </p>
          <p>
            <strong>MONTHAUS</strong>: Praticidade Que Transforma.
          </p>
          <p>
            Saiba Mais!
          </p>
        </div>
      </div>
      <div class="col-lg-1 d-flex"></div>
    </div>
  </div>
</section>

<!-- Yonder Capital -->
<section id="yonder-capital" class="bg-4 yondercapital d-flex align-items-center">
  <div class="container-fluid">
    <div class="row justify-content-around p-4">
      <div class="col-lg-3 d-flex"></div>
        <div class="col-lg-4 d-flex">
          <div class="card shadow p-4">
            <div class="text-center mb-3">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-capital.avif" alt="Yonder Incorporadora" class="img-fluid" style="max-height:60px;">
            </div>
            <p>
              <strong>YONDER CAPITAL</strong></br>É uma plataforma de investimentos imobiliários fracionados com foco em captação de recursos financeiros com retorno de médio prazo e lucratividade proporcional às vendas de cada empreendimento.
            </p>
            <p>
              <strong>YONDER CAPITAL</strong> proporciona rentabilidade contratual garantida e acesso aos boletins mensais de evolução do capital investido.
            </p>
            <p>
              Saiba Mais!
            </p>
          </div>
        </div>
        <div class="col-lg-1 d-flex"></div>

    </div>
  </div>
</section>

<!-- Yonder Care -->
<section id="yonder-care" class="bg-5 yondercare d-flex align-items-center">
  <div class="container-fluid">
    <div class="row justify-content-around p-4">
      <div class="col-lg-3 d-flex"></div>
        <div class="col-lg-4 d-flex">
          <div class="card shadow p-5">
            <div class="text-center mb-3">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/tonder-care.avif" alt="Yonder Incorporadora" class="img-fluid" style="max-height:60px;">
            </div>
            <p>
              O <strong>YONDER CARE</strong> é o setor da <strong>YONDER</strong> dedicado a oferecer um atendimento personalizado, pensado para cuidar de cada detalhe após a sua compra.
            </p>
            <p>
              Mais do que suporte, O <strong>YONDER CARE</strong> é o seu canal direto para esclarecer dúvidas, acompanhar o progresso do seu projeto e garantir que sua experiência seja única e tranquila.
            </p>
            <p>
              Aqui, reafirmamos o compromisso de sempre entregar mais:</br>

              Mais qualidade, mais cuidado, mais atenção.
            </p>
            <p>
              Mais Para Você.
            </p>
            <p>
              Saiba Mais!
            </p>
          </div>
        </div>
        <div class="col-lg-1 d-flex"></div>
    </div>
  </div>
</section>


<!-- Gráfico em Obras -->
<section class="d-flex align-items-center grafico-background">
  <div class="container grafico-tabela">
    <div class="row justify-content-center grafico-titulo">
      <div class="col-lg-12 text-center my-5">
        <h1>
          STATUS DE VENDAS | OBRAS
        </h1>
      </div>
    </div>
    <div class="col-lg-12 text-center grafico-subtitulo">
      <span>LANÇAMENTOS</span>
    </div>
    <div class="row d-flex justify-content-center grafico-lancamentos">
      <div class="col-lg-12">
      <iframe class="" title="Embedded Content" name="htmlComp-iframe" width="100%" height="100%" allow="fullscreen" data-src="" src="https://www-yonderincorporadora-com-br.filesusr.com/html/b07072_ba077a3212505d71351385da57ca6aa7.html">
      </iframe>
      </div>

    </div>
    <div class="col-lg-12 text-center">
      <span>EM OBRAS</span>
    </div>
    <div class="row grafico-em-obra">
      <iframe class="" title="Embedded Content" name="htmlComp-iframe" width="100%" height="100%" allow="fullscreen" data-src="" src="https://www-yonderincorporadora-com-br.filesusr.com/html/b07072_9b97431b0414190ff8017cc7d8585896.html">

      </iframe>
    </div>
    <div class="col-lg-12 text-center">
      <span>PRÉDIOS PRONTOS</span>
    </div>
    <div class="row grafico-pronto">
      <iframe class="" title="Embedded Content" name="htmlComp-iframe" width="100%" height="100%" allow="fullscreen" data-src="" src="https://www-yonderincorporadora-com-br.filesusr.com/html/b07072_01c4c00edf3d97ecf0bfacb99e753f96.html">

      </iframe>
    </div>
  </div>
</section>

<!-- Google Maps -->
<section class="d-flex align-items-center">
  <div class="container-fluid grafico-tabela">
    <div class="row grafico-titulo">
      <div class="col-lg-12 text-center my-5">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3657.704207494382!2d-46.5632446!3d-23.543138899999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce5e8d48126b81%3A0x88107f82610585a6!2sR.%20Serra%20de%20Botucatu%2C%20878%20-%20Vila%20Gomes%20Cardim%2C%20S%C3%A3o%20Paulo%20-%20SP%2C%2003317-000!5e0!3m2!1spt-BR!2sbr!4v1759256524538!5m2!1spt-BR!2sbr" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

      </div>
    </div>
  </div>
</section>

<!-- Contato -->
<section class="contato d-flex align-items-center">
  <div class="overlay"></div>
  <div class="container">
    <div class="row contact-background justify-content-center text-white p-3 m-1">
      
      <!-- Coluna Formulário -->
      <div class="col-lg-6 col-md-8 mb-4 mb-lg-0">
        <form class="bg-opacity-75 p-4 rounded">
          <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" placeholder="Seu nome">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" class="form-control" id="email" placeholder="Seu email">
          </div>
          <div class="mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input type="text" class="form-control" id="telefone" placeholder="(11) 99999-9999">
          </div>
          <div class="mb-3">
            <label for="mensagem" class="form-label">Insira uma mensagem</label>
            <textarea class="form-control" id="mensagem" rows="4"></textarea>
          </div>
          <div class="mb-3">
            <!-- Simulação de reCAPTCHA -->
            <div class="bg-light p-3 text-dark rounded">[ reCAPTCHA ]</div>
          </div>
          <button type="submit" class="btn btn-warning w-100 fw-bold">Enviar</button>
        </form>
      </div>

      <!-- Coluna Informações -->
      <div class="col-lg-4 col-md-8 d-flex flex-column justify-content-center">
        <div class="bg-opacity-75 p-4 rounded">
          <p><strong>Compre seu imóvel</strong> <a href="tel:+5511913433540" class="text-white">11 91343-3540</a></p>
          <p><strong>Recepção</strong> <a href="tel:+551122932900" class="text-white">11 2293-2900</a></p>
          <p><strong>Envie sua apresentação</strong> <a href="tel:+5511994667611" class="text-white">11 99466-7611</a></p>
          <p><strong>Venda seu terreno</strong> <a href="tel:+5511989078045" class="text-white">11 98907-8045</a></p>
          <p><strong>Seja um corretor parceiro</strong> <a href="tel:+5511966154293" class="text-white">11 96615-4293</a></p>
          <p><a href="mailto:contato@yonderincorporadora.com.br" class="text-white">contato@yonderincorporadora.com.br</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<button type="button" class="btn btn-success btn-whatsapp" id="openHypnobox">
  <i class="bi bi-whatsapp"></i>
</button>

<!-- Modal de Loading (simulação visual) -->
<div class="modal fade" id="hypnoboxModal" tabindex="-1" aria-labelledby="hypnoboxLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-5">
      <h5 class="mb-3">Abrindo atendimento...</h5>
      <div class="spinner-border text-success" role="status"></div>
    </div>
  </div>
</div>

<script>
document.getElementById('openHypnobox').addEventListener('click', function() {
  // Abre o modal temporário (efeito visual de carregamento)
  const modal = new bootstrap.Modal(document.getElementById('hypnoboxModal'));
  modal.show();

  // Abre o chat Hypnobox em uma nova janela
  setTimeout(() => {
    window.open('https://yonder.hypnobox.com.br/?controle=Atendimento&acao=index', '_blank', 'width=450,height=700');
    modal.hide();
  }, 1000);
});
</script>

<?php get_footer(); ?>