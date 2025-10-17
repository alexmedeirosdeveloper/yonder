<?php
/**
 * Funções do tema Yonder
 */

// 🔹 Configurações básicas do tema
function yonder_setup() {
    // Suporte ao <title> dinâmico
    add_theme_support('title-tag');

    // Suporte a imagens destacadas
    add_theme_support('post-thumbnails');

    // Registro de menus
    register_nav_menus([
        'main_menu' => __('Menu Principal', 'yonder'),
        'footer_menu' => __('Menu do Rodapé', 'yonder')
    ]);
}
add_action('after_setup_theme', 'yonder_setup');


// 🔹 Carregar CSS e JS
function yonder_enqueue_assets() {

    // --- CSS ---

    // Bootstrap (CDN)
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );

    // Reset
    wp_enqueue_style(
        'yonder-reset',
        get_template_directory_uri() . '/assets/css/reset.css',
        [],
        filemtime(get_template_directory() . '/assets/css/reset.css') // cache busting
    );

    // Style principal
    wp_enqueue_style(
        'yonder-style',
        get_template_directory_uri() . '/assets/css/style.css',
        ['yonder-reset'],
        filemtime(get_template_directory() . '/assets/css/style.css')
    );

    // Responsivo
    wp_enqueue_style(
        'yonder-responsive',
        get_template_directory_uri() . '/assets/css/responsive.css',
        ['yonder-style'],
        filemtime(get_template_directory() . '/assets/css/responsive.css')
    );

    // Carregar style.css da raiz (para compatibilidade com o WP)
    wp_enqueue_style('yonder-theme-style', get_stylesheet_uri());


    // --- JS ---

    // Bootstrap (bundle com Popper)
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );

    // JS principal
    wp_enqueue_script(
        'yonder-main',
        get_template_directory_uri() . '/assets/js/main.js',
        ['bootstrap'],
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'yonder_enqueue_assets');


// Integração API Hypnobox


    // Configuração por formulário (mapeamento)


    // Monta payload conforme API Hypnobox


    // Debug do payload

    // 🔹 Envia via API
    /*$response = wp_remote_post('https://yonder.hypnobox.com.br/email.receber.php', [
        'method'  => 'POST',
        'headers' => [
            'Authorization' => 'Basic ' . base64_encode('USUARIO:SENHA'),
            'Content-Type'  => 'application/json',
        ],
        'body'    => wp_json_encode($payload),
        'timeout' => 45
    ]);

    // 🔹 Debug da resposta
    if (is_wp_error($response)) {
        error_log("Erro Hypnobox (Form $form_id): " . $response->get_error_message());
    } else {
        $status_code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        error_log("Status Hypnobox (Form $form_id): $status_code");
        error_log("Resposta Hypnobox (Form $form_id): $body");
    }

    
}*/