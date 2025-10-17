<?php
/**
 * Template Name: Trabalhe Conosco
 */

get_header(); ?>


<section class="trabalhe-conosco-section py-5 text-white bg-black">
  <div class="container-fluid">
    <div class="row d-flex justify-content-center align-items-center text-center mb-5">
      <!-- Texto e formulário -->
      <div class="col-lg-4 mb-4 mb-lg-0">
      <h2 class="fw-bold mb-3">Trabalhe Conosco</h2>
        <p>
          Na Yonder, acreditamos que o nosso maior patrimônio são as pessoas que fazem parte da nossa equipe.
          Estamos sempre em busca de profissionais apaixonados, criativos e comprometidos em construir um futuro melhor.
          Se você deseja fazer parte de um ambiente inovador e colaborativo, inscreva-se e venha construir conosco!
        </p>
      </div>

</div>

<div class="row align-items-center mb-5">

  <div class="d-flex justify-content-center col-lg-6 mb-4 mb-lg-0">

      <div class="col-lg-8 mb-4 mb-lg-0">

        <form class="mt-4">
          <div class="mb-3">
            <input type="text" class="form-control" placeholder="Nome" required>
          </div>
          <div class="mb-3">
            <input type="tel" class="form-control" placeholder="Telefone" required>
          </div>
          <div class="mb-3">
            <input type="email" class="form-control" placeholder="E-mail" required>
          </div>
          <div class="mb-3">
            <select class="form-select" required>
              <option selected disabled>Escolha uma opção*</option>
              <option value="Vagas">Vagas</option>
              <option value="Parcerias">Parcerias</option>
            </select>
          </div>
          <div class="mb-3">
            <input type="file" class="form-control">
          </div>
          <div class="mb-3">
            <div class="g-recaptcha" data-sitekey="SUA_CHAVE_AQUI"></div>
          </div>
          <button type="submit" class="btn btn-warning w-100 fw-bold text-dark text-uppercase">
            Enviar
          </button>
        </form>
      </div>
  </div>  

      <!-- Imagem -->
      <div class="col-lg-6 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/trabalhe-conosco.avif" alt="Trabalhe Conosco" class="img-fluid rounded">
      </div>
    </div>

    <!-- Lista de Vagas -->
    <div class="row g-0 trabalhe-conosco-coluna">
      <!-- Card -->
      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Gerente Imobiliário</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência Comprovada</li>
            <li>Estabilidade com Lançamento e Gestão</li>
            <li>Experiência com RH e Marketing e Vendas</li>
            <li>Registro no CRECI ativo</li>
            <li>Segunda a Sábado das 9h00 às 19h00</li>
            <li>Local de Trabalho: Tatuapé</li>
            <li>Salário + Comissões</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
        <h6 class="titulo-trabalhe-conosco">Consultora de Vendas Imobiliárias</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência Comprovada</li>
            <li>Boa comunicação e foco em resultados</li>
            <li>Experiência em prospecção de clientes e fechamento de vendas</li>
            <li>Segunda a Sábado das 9h00 às 19h00</li>
            <li>Local de Trabalho: Tatuapé</li>
            <li>Salário + Comissões</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Corretor Imobiliário</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência em vendas imobiliárias comprovada</li>
            <li>Carteira de clientes será um diferencial</li>
            <li>Registro ativo no CRECI</li>
            <li>Disponibilidade para visitas</li>
            <li>Segunda a Sábado das 9h00 às 19h00</li>
            <li>Local de Trabalho: Tatuapé</li>
            <li>Salário + Comissões</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Estágio em Administração Imobiliária</h6>
          <ul class="text-start mt-3 small">
            <li>Estar cursando Administração ou Gestão Imobiliária</li>
            <li>Interesse em aprender sobre processos administrativos no setor imobiliário.</li>
            <li>Proatividade e facilidade para trabalhar em equipe.</li>
            <li>Estágio</li>
            <li>Segunda a Sexta das</li>
            <li>Local de Trabalho: Tatuapé</li>
            <li>Envie seu currículo para rh@yonderincorporadora.com.br</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Engenheiro Calculista Estrutural</h6>
          <ul class="text-start mt-3 small">
            <li>Graduação em Engenharia Civil</li>
            <li>Experiência com TQS</li>
            <li>Conhecimento em software de cálculos estruturais, e interpretação de projetos.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Pedreiro - Bloqueiro</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência na área de construção civil</li>
            <li>Habilidades com blocos e alvenarias</li>
            <li>Capacidade de trabalhar com segurança e eficiência.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Ajudante de Obras</h6>
          <ul class="text-start mt-3 small">
            <li>Desejável experiência anterior em obras, disposição para aprender e habilidade para trabalhar em equipe.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Pintor</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência prévia em pintura, conhecimento de técnicas e materiais, e habilidades manuais para aplicar acabamentos com qualidade</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Carpinteiro</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência na área, habilidade com ferramentas de carpintaria e conhecimento em construção civil.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">SDR - Comercial</h6>
          <ul class="text-start mt-3 small">
            <li>Habilidade de comunicação, experiência em vendas e foco em metas.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Corretor Imobiliário</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência no setor imobiliário, habilidade em negociação e atendimento ao cliente.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Corretor Imobiliário Plantão de Vendas</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência em vendas imobiliárias e disponibilidade para trabalhar em plantões.</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 p-1 trabalhe-conosco-linha">
        <div class="h-100 text-white border-0 p-5 m-0 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/yonder-simbolo.avif" alt="Ícone Yonder" class="icon mb-3 mx-auto">
          <h6 class="titulo-trabalhe-conosco">Assistente Comercial</h6>
          <ul class="text-start mt-3 small">
            <li>Experiência em rotinas comerciais, boa comunicação e organização.</li>
          </ul>
        </div>
      </div>

      <!-- Continue com os demais cargos... -->
    </div>
  </div>
</section>

    <?php get_footer(); ?>