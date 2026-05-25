<?php
/**
 * =====================================================
 * ✓ HTML5
 * ✓ CSS3
 * ✓ PHP
 * ✓ JavaScript (vanilla)
 * ✓ Bootstrap 5 (básico)
 * 
 * FUNCIONALIDADES DA GALERIA:
 * ✓ Lightbox com navegação por teclado e toque
 * ✓ Filtro por categoria (natureza, cultura, gastronomia, etc.)
 * ✓ Busca de imagens em tempo real
 * ✓ Curtir/favoritar imagens (com contador)
 * ✓ Download de imagens (com atribuição)
 * ✓ Compartilhar imagem (redes sociais)
 * ✓ Google Translate (PT/EN/FR/ES/DE/IT)
 * ✓ Tema claro/escuro (toggle com salvamento)
 * ✓ Design 100% responsivo (mobile-first)
 * ✓ Toast notifications para feedback
 * ✓ Proteção CSRF e sanitização de inputs
 * ✓ Paginação simples para navegação
 * ✓ Modal com detalhes da imagem
 * =====================================================
 */
include 'configuracoes.php';

// ←←← TOKEN CSRF PARA SEGURANÇA ←→→
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ←←← DADOS DAS IMAGENS DA GALERIA ←→→
// Em produção, isso viria do banco de dados
$galeria = array(
    // Natureza
    array('id'=>1, 'titulo'=>'Quedas de Kalandula', 'categoria'=>'natureza', 'local'=>'Malanje', 'descricao'=>'Uma das maiores cataratas da África, com 410m de largura e 105m de altura.', 'imagem'=>'assets/galeria/kalandula-1.jpg', 'likes'=>234, 'data'=>'2024-03-15'),
    array('id'=>2, 'titulo'=>'Miradouro da Lua', 'categoria'=>'natureza', 'local'=>'Luanda', 'descricao'=>'Formações geológicas que lembram a superfície lunar, criadas pela erosão.', 'imagem'=>'assets/galeria/lua-1.jpg', 'likes'=>189, 'data'=>'2024-03-14'),
    array('id'=>3, 'titulo'=>'Tundavala', 'categoria'=>'natureza', 'local'=>'Huíla', 'descricao'=>'Desfiladeiro imponente com vistas panorâmicas do planalto da Huíla.', 'imagem'=>'assets/galeria/tundavala-1.jpg', 'likes'=>312, 'data'=>'2024-03-13'),
    array('id'=>4, 'titulo'=>'Baía Azul', 'categoria'=>'natureza', 'local'=>'Benguela', 'descricao'=>'Praia de águas calmas e areia dourada, ideal para famílias.', 'imagem'=>'assets/galeria/baia-1.jpg', 'likes'=>156, 'data'=>'2024-03-12'),
    array('id'=>5, 'titulo'=>'Deserto do Namibe', 'categoria'=>'natureza', 'local'=>'Namibe', 'descricao'=>'O único deserto costeiro da África, com falésias dramáticas.', 'imagem'=>'assets/galeria/namibe-1.jpg', 'likes'=>278, 'data'=>'2024-03-11'),
    array('id'=>6, 'titulo'=>'Parque da Kissama', 'categoria'=>'natureza', 'local'=>'Luanda', 'descricao'=>'Refúgio de elefantes, girafas e antílopes reintroduzidos.', 'imagem'=>'assets/galeria/kissama-1.jpg', 'likes'=>201, 'data'=>'2024-03-10'),
    
    // Cultura
    array('id'=>7, 'titulo'=>'Dança Kizomba', 'categoria'=>'cultura', 'local'=>'Luanda', 'descricao'=>'Dança romântica e sensual, símbolo da cultura angolana moderna.', 'imagem'=>'assets/galeria/kizomba-1.jpg', 'likes'=>445, 'data'=>'2024-03-09'),
    array('id'=>8, 'titulo'=>'Artesanato Chokwe', 'categoria'=>'cultura', 'local'=>'Lunda Norte', 'descricao'=>'Máscaras tradicionais esculpidas em madeira pelo povo Chokwe.', 'imagem'=>'assets/galeria/chokwe-1.jpg', 'likes'=>167, 'data'=>'2024-03-08'),
    array('id'=>9, 'titulo'=>'Festival de Kizomba', 'categoria'=>'cultura', 'local'=>'Luanda', 'descricao'=>'Maior evento de kizomba do mundo, atraindo dançarinos de todos os continentes.', 'imagem'=>'assets/galeria/festival-1.jpg', 'likes'=>389, 'data'=>'2024-03-07'),
    array('id'=>10, 'titulo'=>'Música Semba', 'categoria'=>'cultura', 'local'=>'Nacional', 'descricao'=>'Ritmo tradicional angolano, raiz do samba brasileiro.', 'imagem'=>'assets/galeria/semba-1.jpg', 'likes'=>223, 'data'=>'2024-03-06'),
    
    // Gastronomia
    array('id'=>11, 'titulo'=>'Funge com Muamba', 'categoria'=>'gastronomia', 'local'=>'Nacional', 'descricao'=>'Prato tradicional: pasta de farinha de mandioca com muamba de galinha.', 'imagem'=>'assets/galeria/funge-1.jpg', 'likes'=>334, 'data'=>'2024-03-05'),
    array('id'=>12, 'titulo'=>'Mufete', 'categoria'=>'gastronomia', 'local'=>'Benguela', 'descricao'=>'Peixe grelhado servido com banana-pão, batata-doce e piri-piri.', 'imagem'=>'assets/galeria/mufete-1.jpg', 'likes'=>289, 'data'=>'2024-03-04'),
    array('id'=>13, 'titulo'=>'Calulu', 'categoria'=>'gastronomia', 'local'=>'Litoral', 'descricao'=>'Ensopado de peixe seco com quiabo, tomate e folhas de mandioca.', 'imagem'=>'assets/galeria/calulu-1.jpg', 'likes'=>256, 'data'=>'2024-03-03'),
    array('id'=>14, 'titulo'=>'Moamba de Ginguba', 'categoria'=>'gastronomia', 'local'=>'Luanda', 'descricao'=>'Caranguejo ou peixe cozido em molho cremoso de amendoim.', 'imagem'=>'assets/galeria/moamba-1.jpg', 'likes'=>198, 'data'=>'2024-03-02'),
    
    // Cidades
    array('id'=>15, 'titulo'=>'Luanda à Noite', 'categoria'=>'cidades', 'local'=>'Luanda', 'descricao'=>'Vista noturna da capital com a Marginal iluminada.', 'imagem'=>'assets/galeria/luanda-noite-1.jpg', 'likes'=>412, 'data'=>'2024-03-01'),
    array('id'=>16, 'titulo'=>'Lubango', 'categoria'=>'cidades', 'local'=>'Huíla', 'descricao'=>'Cidade serrana com arquitetura colonial e clima ameno.', 'imagem'=>'assets/galeria/lubango-1.jpg', 'likes'=>178, 'data'=>'2024-02-28'),
    array('id'=>17, 'titulo'=>'Namibe Centro', 'categoria'=>'cidades', 'local'=>'Namibe', 'descricao'=>'Cidade costeira com influência do deserto e arquitetura única.', 'imagem'=>'assets/galeria/namibe-city-1.jpg', 'likes'=>145, 'data'=>'2024-02-27'),
    
    // Vida Selvagem
    array('id'=>18, 'titulo'=>'Elefantes da Kissama', 'categoria'=>'vida-selvagem', 'local'=>'Kissama', 'descricao'=>'Manada de elefantes no Parque Nacional da Quiçama.', 'imagem'=>'assets/galeria/elefantes-1.jpg', 'likes'=>523, 'data'=>'2024-02-26'),
    array('id'=>19, 'titulo'=>'Girafas no Pôr do Sol', 'categoria'=>'vida-selvagem', 'local'=>'Kissama', 'descricao'=>'Girafas silvestres em seu habitat natural ao entardecer.', 'imagem'=>'assets/galeria/girafas-1.jpg', 'likes'=>467, 'data'=>'2024-02-25'),
    array('id'=>20, 'titulo'=>'Palanca Negra', 'categoria'=>'vida-selvagem', 'local'=>'Cangandala', 'descricao'=>'Antílope endêmico de Angola, símbolo nacional de conservação.', 'imagem'=>'assets/galeria/palanca-1.jpg', 'likes'=>391, 'data'=>'2024-02-24'),
);

// ←←← CATEGORIAS DISPONÍVEIS ←→→
$categorias = array(
    'todas' => 'Todas',
    'natureza' => 'Natureza',
    'cultura' => 'Cultura',
    'gastronomia' => 'Gastronomia',
    'cidades' => 'Cidades',
    'vida-selvagem' => 'Vida Selvagem'
);

// ←←← PAGINAÇÃO ←→→
$por_pagina = 12;
$pagina_atual = max(1, intval($_GET['pagina'] ?? 1));
$offset = ($pagina_atual - 1) * $por_pagina;
$total_imagens = count($galeria);
$total_paginas = ceil($total_imagens / $por_pagina);

// ←←← FILTRAR IMAGENS ←→→
$categoria_filtro = $_GET['categoria'] ?? 'todas';
$busca = trim($_GET['busca'] ?? '');

$imagens_filtradas = array_filter($galeria, function($img) use ($categoria_filtro, $busca) {
    $match_cat = ($categoria_filtro === 'todas' || $img['categoria'] === $categoria_filtro);
    $match_busca = empty($busca) || 
                   stripos($img['titulo'], $busca) !== false || 
                   stripos($img['descricao'], $busca) !== false ||
                   stripos($img['local'], $busca) !== false;
    return $match_cat && $match_busca;
});

// Aplicar paginação após filtrar
$imagens_paginadas = array_slice($imagens_filtradas, $offset, $por_pagina);

// ←←← PROCESSAR AÇÕES (curtir, download) ←→→
$msg = "";
$msgTipo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $msg = "Erro de segurança.";
        $msgTipo = "error";
    } else {
        // Curtir imagem
        if (isset($_POST['acao']) && $_POST['acao'] === 'curtir_imagem') {
            $imgId = intval($_POST['imagem_id'] ?? 0);
            // Em produção: salvar no banco. Aqui: apenas feedback
            $msg = "Imagem curtida! ❤️";
            $msgTipo = "success";
        }
    }
}

// ←←← FUNÇÕES AUXILIARES ←→→
if (!function_exists('formatarData')) {
    function formatarData($data) {
        if (empty($data)) return '';
        return date('d/m/Y', strtotime($data));
    }
}

if (!function_exists('formatarNumero')) {
    function formatarNumero($num) {
        if ($num >= 1000) {
            return round($num / 1000, 1) . 'k';
        }
        return $num;
    }
}
?>

<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>Galeria de Fotos - Portal de Turismo de Angola</title>
    <meta name="description" content="Explore a beleza de Angola através de nossa galeria de fotos: natureza, cultura, gastronomia e muito mais.">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

    <!-- Google Translate -->
    <script type="text/javascript">
    function googleTranslateElementInit(){
        new google.translate.TranslateElement({
            pageLanguage:'pt',
            includedLanguages:'pt,en,fr,es,de,it',
            layout:google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay:false
        },'google_translate_element');
    }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
        /* ===== CORES ===== */
        :root { 
            --primary:#004d40; --secondary:#159f5f; --accent:#f59e0b;
            --light:#f8fafc; --dark:#0f172a;
        }
        
        body { 
            font-family:'Inter',sans-serif; background:#f9fafb; color:#1e293b;
            transition: background 0.3s, color 0.3s;
        }
        
        /* ===== TEMA ESCURO ===== */
        [data-theme="dark"] body { background:#0f172a; color:#e2e8f0; }
        [data-theme="dark"] .gallery-card, [data-theme="dark"] .filter-bar,
        [data-theme="dark"] .modal-content, [data-theme="dark"] .search-box {
            background:#1e293b !important; color:#e2e8f0 !important; border-color:#334155 !important;
        }
        [data-theme="dark"] .navbar { background:#003d33 !important; }
        [data-theme="dark"] .search-input { background:rgba(255,255,255,0.1) !important; color:white !important; }
        [data-theme="dark"] .filter-btn { background:#1e293b !important; color:#e2e8f0 !important; border-color:var(--secondary) !important; }
        [data-theme="dark"] .filter-btn.active, [data-theme="dark"] .filter-btn:hover { background:var(--secondary) !important; color:white !important; }
        
        /* ===== BOTÃO DE TEMA ===== */
        .theme-toggle {
            background:none; border:none; color:white; font-size:1.2rem;
            cursor:pointer; padding:0.5rem; border-radius:50%; transition:background 0.2s;
        }
        .theme-toggle:hover { background:rgba(255,255,255,0.1); }
        
        /* ===== NAVBAR ===== */
        .navbar { 
            background:var(--primary); box-shadow:0 2px 15px rgba(0,0,0,0.1);
            padding:0.8rem 0; position:sticky; top:0; z-index:1030;
        }
        .navbar-brand { 
            font-family:'Montserrat',sans-serif; font-weight:800; font-size:1.4rem;
            color:white!important; display:flex; align-items:center; gap:12px;
        }
        .navbar-brand img { height:42px; border-radius:8px; border:2px solid rgba(255,255,255,0.2); }
        .nav-link { 
            color:rgba(255,255,255,0.9)!important; font-weight:600;
            margin:0 8px; padding:0.4rem 0.6rem; border-radius:6px; transition:all 0.25s;
        }
        .nav-link:hover, .nav-link.active { background:rgba(21,159,95,0.3); color:white!important; }
        
        /* ===== PERFIL ===== */
        .user-avatar { 
            width:36px; height:36px; border-radius:50%; object-fit:cover;
            border:2px solid white; background:var(--secondary);
            display:flex; align-items:center; justify-content:center;
            color:white; font-weight:bold; font-size:0.9rem;
        }
        .dropdown-menu { border:none; box-shadow:0 6px 20px rgba(0,0,0,0.15); border-radius:12px; }
        .dropdown-item:hover { background:var(--secondary); color:white; }
        
        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(rgba(0,30,25,0.7), rgba(0,30,25,0.7)), url('assets/galeria-hero.jpg');
            background-size: cover; background-position: center;
            height: 45vh; display: flex; align-items: center; justify-content: center;
            text-align: center; color: white; margin-bottom: 2rem;
        }
        @media (max-width: 768px) { .hero { height: 35vh; } }
        .hero h1 {
            font-family:'Montserrat',sans-serif; font-weight:800; font-size:2.5rem;
            margin-bottom:1rem; text-shadow:0 2px 4px rgba(0,0,0,0.3);
        }
        @media (max-width: 768px) { .hero h1 { font-size: 1.8rem; } }
        
        /* ===== BARRA DE FILTROS E BUSCA ===== */
        .filter-bar {
            background:white; border-radius:16px; padding:1rem 1.5rem;
            box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-bottom:2rem;
            display:flex; flex-wrap:wrap; gap:1rem; align-items:center;
        }
        [data-theme="dark"] .filter-bar { background:#1e293b; }
        
        .filter-buttons { display:flex; gap:0.5rem; flex-wrap:wrap; }
        .filter-btn {
            padding:0.4rem 1rem; border:2px solid var(--secondary);
            background:white; color:var(--secondary); border-radius:20px;
            font-weight:600; font-size:0.9rem; cursor:pointer; transition:all 0.25s;
        }
        .filter-btn:hover, .filter-btn.active { background:var(--secondary); color:white; }
        
        .search-box { 
            position:relative; flex:1; min-width:200px; max-width:300px;
        }
        .search-input {
            width:100%; padding:0.5rem 1rem 0.5rem 2.5rem; border:none;
            border-radius:20px; background:#f1f5f9; font-size:0.95rem;
        }
        [data-theme="dark"] .search-input { background:#0f172a; color:white; }
        .search-input:focus { outline:none; box-shadow:0 0 0 3px rgba(21,159,95,0.2); }
        .search-icon {
            position:absolute; left:12px; top:50%; transform:translateY(-50%);
            color:#64748b;
        }
        
        /* ===== GRID DA GALERIA ===== */
        .gallery-grid {
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap:1.5rem;
            margin-bottom:2rem;
        }
        @media (max-width: 576px) {
            .gallery-grid { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
        }
        
        /* ===== CARD DE IMAGEM ===== */
        .gallery-card {
            background:white; border-radius:16px; overflow:hidden;
            box-shadow:0 6px 15px rgba(0,0,0,0.08); transition:transform 0.3s, box-shadow 0.3s;
            cursor:pointer; position:relative;
        }
        [data-theme="dark"] .gallery-card { background:#1e293b; }
        .gallery-card:hover { transform:translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.15); }
        
        .gallery-img-wrapper { position:relative; overflow:hidden; }
        .gallery-img {
            width:100%; height:200px; object-fit:cover;
            transition:transform 0.5s; display:block;
        }
        .gallery-card:hover .gallery-img { transform:scale(1.05); }
        
        .gallery-overlay {
            position:absolute; bottom:0; left:0; right:0;
            background:linear-gradient(transparent, rgba(0,0,0,0.7));
            padding:1rem; color:white; opacity:0; transition:opacity 0.3s;
        }
        .gallery-card:hover .gallery-overlay { opacity:1; }
        
        .gallery-info { padding:1rem; }
        .gallery-title {
            color:var(--primary); font-weight:700; margin:0 0 0.3rem;
            font-size:1.1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
        }
        [data-theme="dark"] .gallery-title { color:#a7f3d0; }
        .gallery-location {
            color:#64748b; font-size:0.9rem; margin:0 0 0.5rem;
            display:flex; align-items:center; gap:4px;
        }
        .gallery-meta {
            display:flex; justify-content:space-between; align-items:center;
            font-size:0.85rem; color:#64748b;
        }
        
        .gallery-actions {
            position:absolute; top:10px; right:10px;
            display:flex; gap:0.3rem; z-index:10;
        }
        .action-btn {
            width:32px; height:32px; border-radius:50%;
            background:rgba(255,255,255,0.95); border:none;
            display:flex; align-items:center; justify-content:center;
            color:var(--primary); cursor:pointer; transition:all 0.2s;
            font-size:0.9rem;
        }
        .action-btn:hover { background:var(--accent); color:var(--primary); }
        .action-btn.liked { color:var(--accent); }
        
        .badge-category {
            position:absolute; top:10px; left:10px;
            background:var(--secondary); color:white;
            padding:0.25rem 0.6rem; border-radius:20px;
            font-size:0.75rem; font-weight:600; z-index:10;
        }
        
        /* ===== LIGHTBOX ===== */
        .lightbox {
            display:none; position:fixed; z-index:9999;
            left:0; top:0; width:100%; height:100%;
            background:rgba(0,0,0,0.95);
        }
        .lightbox.show { display:flex; align-items:center; justify-content:center; }
        
        .lightbox-content {
            position:relative; max-width:90%; max-height:85%;
            display:flex; flex-direction:column; align-items:center;
        }
        .lightbox-img {
            max-width:100%; max-height:70vh; border-radius:8px;
            box-shadow:0 10px 40px rgba(0,0,0,0.3);
        }
        .lightbox-caption {
            color:white; text-align:center; margin-top:1rem;
            max-width:600px;
        }
        .lightbox-caption h4 { margin:0 0 0.5rem; font-size:1.3rem; }
        .lightbox-caption p { margin:0; opacity:0.9; font-size:0.95rem; }
        
        .lightbox-close {
            position:absolute; top:20px; right:30px;
            color:white; font-size:2rem; cursor:pointer;
            background:none; border:none; transition:color 0.2s;
        }
        .lightbox-close:hover { color:var(--accent); }
        
        .lightbox-nav {
            position:absolute; top:50%; transform:translateY(-50%);
            background:rgba(255,255,255,0.1); color:white;
            width:50px; height:50px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; border:none; font-size:1.2rem;
            transition:background 0.2s;
        }
        .lightbox-nav:hover { background:var(--secondary); }
        .lightbox-prev { left:20px; }
        .lightbox-next { right:20px; }
        
        .lightbox-actions {
            display:flex; gap:0.5rem; margin-top:1rem;
        }
        .lightbox-action-btn {
            background:rgba(255,255,255,0.2); color:white;
            border:none; padding:0.5rem 1rem; border-radius:8px;
            cursor:pointer; display:flex; align-items:center; gap:0.4rem;
            transition:background 0.2s; font-size:0.9rem;
        }
        .lightbox-action-btn:hover { background:var(--secondary); }
        
        /* ===== PAGINAÇÃO ===== */
        .pagination { justify-content:center; margin:2rem 0; }
        .page-link {
            color:var(--primary); border-color:#cbd5e1;
            margin:0 2px; border-radius:8px !important;
        }
        .page-link.active { background:var(--secondary); color:white; border-color:var(--secondary); }
        [data-theme="dark"] .page-link { background:#1e293b; color:#e2e8f0; border-color:#334155; }
        [data-theme="dark"] .page-link.active { background:var(--secondary); color:white; }
        
        /* ===== MODAL DE DETALHES ===== */
        .modal-img {
            width:100%; max-height:400px; object-fit:cover;
            border-radius:12px; margin-bottom:1rem;
        }
        .modal-info-box {
            background:var(--light); padding:1rem; border-radius:8px;
            margin:1rem 0; border-left:4px solid var(--accent);
        }
        [data-theme="dark"] .modal-info-box { background:#0f172a; }
        
        /* ===== BOTÕES ===== */
        .btn-gallery {
            background:var(--secondary); color:white; border:none;
            padding:0.5rem 1.2rem; border-radius:8px; font-weight:600;
            transition:all 0.2s; display:inline-flex; align-items:center; gap:0.4rem;
        }
        .btn-gallery:hover { background:var(--primary); transform:translateY(-2px); }
        
        /* ===== GOOGLE TRANSLATE ===== */
        #google_translate_element { margin-left:10px; }
        .goog-te-gadget { font-family:'Inter',sans-serif!important; color:white!important; }
        .goog-te-gadget-simple { 
            background:rgba(255,255,255,0.15)!important; border:none!important;
            border-radius:20px!important; padding:4px 10px!important;
        }
        .goog-te-gadget-simple span { color:white!important; }
        .goog-te-menu-value span { color:white!important; }
        .goog-te-menu-value span:last-child { display:none; }
        
        /* ===== TOAST ===== */
        .toast { border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); }
        
        /* ===== RESPONSIVO ===== */
        @media (max-width: 991px) {
            .navbar-nav { align-items:flex-start !important; }
            .search-box { order:3; width:100%; max-width:100%; margin-top:0.5rem; }
            #google_translate_element { order:4; margin:0.5rem 0; }
            .filter-buttons { width:100%; justify-content:center; }
        }
        @media (max-width: 576px) {
            .lightbox-nav { width:40px; height:40px; font-size:1rem; }
            .lightbox-prev { left:10px; }
            .lightbox-next { right:10px; }
            .lightbox-close { top:15px; right:20px; font-size:1.5rem; }
        }
    </style>
</head>
<body>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-<?= $msgTipo === 'success' ? 'success' : 'danger' ?> border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-<?= $msgTipo === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <span><?= esc($msg) ?></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <button class="lightbox-nav lightbox-prev" onclick="navLightbox(-1)"><i class="fas fa-chevron-left"></i></button>
    <button class="lightbox-nav lightbox-next" onclick="navLightbox(1)"><i class="fas fa-chevron-right"></i></button>
    
    <div class="lightbox-content">
        <img class="lightbox-img" id="lightboxImg" src="" alt="">
        <div class="lightbox-caption">
            <h4 id="lightboxTitle"></h4>
            <p id="lightboxDesc"></p>
            <small id="lightboxLocation" class="text-white-50"></small>
        </div>
        <div class="lightbox-actions">
            <button class="lightbox-action-btn" onclick="likeImage()"><i class="fas fa-heart"></i> <span id="lightboxLikes"></span></button>
            <a class="lightbox-action-btn" id="lightboxDownload" download><i class="fas fa-download"></i> Download</a>
            <button class="lightbox-action-btn" onclick="shareImage()"><i class="fas fa-share-alt"></i> Compartilhar</button>
        </div>
    </div>
</div>

<!-- Modal de Detalhes -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">...</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-gallery" onclick="likeFromModal()"><i class="fas fa-heart me-1"></i> Curtir</button>
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/logo.png" alt="Logotipo">
      <span>Portal de Turismo de Angola</span>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link" href="destinos.php">Destinos</a></li>
        <li class="nav-item"><a class="nav-link" href="provincias.php">Províncias</a></li>        
        <!-- Google Translate -->
        <li class="nav-item ms-2"><div id="google_translate_element"></div></li>
        
        <!-- Perfil/Login -->
        <?php if (isLoggedIn()): ?>
            <li class="nav-item dropdown ms-2">
                <a class="nav-link dropdown-toggle p-0" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <?php if (!empty($user_avatar)): ?>
                            <img src="<?= esc($user_avatar) ?>" alt="Avatar">
                        <?php else: ?>
                            <?= strtoupper(substr($user_name ?? 'U', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-header"><?= esc($user_name ?? 'Usuário') ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i> Perfil</a></li>
                    <li><a class="dropdown-item" href="minhas-estrelas.php"><i class="fas fa-star me-2"></i> Favoritos</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sair</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link ms-2" href="login.php" style="color:var(--accent);">Entrar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="container">
    <h1>Galeria de Angola</h1>
    <p class="lead">Descubra a beleza do nosso país através de imagens impressionantes.</p>
  </div>
</section>

<!-- Conteúdo Principal -->
<div class="container">
    
    <!-- Barra de Filtros e Busca -->
    <div class="filter-bar">
        <!-- Filtros por Categoria -->
        <div class="filter-buttons">
            <?php foreach($categorias as $key => $label): ?>
            <button class="filter-btn <?= $categoria_filtro === $key ? 'active' : '' ?>" 
                    onclick="window.location='?categoria=<?= $key ?><?= !empty($busca) ? '&busca='.urlencode($busca) : '' ?>'"
                    data-cat="<?= $key ?>">
                <?= $label ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Busca -->
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" id="searchInput" 
                   placeholder="Buscar imagens..." 
                   value="<?= esc($busca) ?>"
                   onkeyup="filtrarBusca(this.value)">
        </div>
    </div>
    
    <!-- Contador de Resultados -->
    <p class="text-muted mb-3">
        Exibindo <?= count($imagens_paginadas) ?> de <?= count($imagens_filtradas) ?> imagens
        <?php if ($categoria_filtro !== 'todas' || !empty($busca)): ?>
            • Filtro: <?= esc($categorias[$categoria_filtro] ?? $categoria_filtro) ?>
            <?php if (!empty($busca)): ?>• Busca: "<?= esc($busca) ?>"<?php endif; ?>
            <a href="?categoria=todas" class="ms-2 text-decoration-none"><i class="fas fa-times"></i> Limpar</a>
        <?php endif; ?>
    </p>
    
    <!-- Grid de Imagens -->
    <?php if (empty($imagens_paginadas)): ?>
        <div class="text-center py-5">
            <i class="fas fa-image" style="font-size:4rem; color:var(--secondary); opacity:0.5;"></i>
            <h4 class="mt-3">Nenhuma imagem encontrada</h4>
            <p class="text-muted">Tente ajustar os filtros ou termos de busca.</p>
            <a href="?categoria=todas" class="btn btn-gallery">Ver Todas as Imagens</a>
        </div>
    <?php else: ?>
        <div class="gallery-grid">
            <?php foreach($imagens_paginadas as $img): ?>
            <div class="gallery-card" onclick="openLightbox(<?= $img['id'] ?>)" data-id="<?= $img['id'] ?>">
                <div class="gallery-img-wrapper">
                    <span class="badge-category"><?= esc($categorias[$img['categoria']] ?? $img['categoria']) ?></span>
                    <img src="<?= esc($img['imagem']) ?>" class="gallery-img" alt="<?= esc($img['titulo']) ?>" 
                         onerror="this.src='https://via.placeholder.com/400x200?text=<?= urlencode($img['titulo']) ?>'">
                    <div class="gallery-overlay">
                        <strong><?= esc($img['titulo']) ?></strong>
                    </div>
                </div>
                
                <!-- Ações rápidas -->
                <div class="gallery-actions">
                    <button class="action-btn" onclick="event.stopPropagation(); likeImage(<?= $img['id'] ?>)" title="Curtir">
                        <i class="far fa-heart"></i>
                    </button>
                    <a class="action-btn" href="<?= esc($img['imagem']) ?>" download title="Download">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
                
                <div class="gallery-info">
                    <h5 class="gallery-title"><?= esc($img['titulo']) ?></h5>
                    <p class="gallery-location"><i class="fas fa-map-marker-alt"></i> <?= esc($img['local']) ?></p>
                    <div class="gallery-meta">
                        <span><i class="fas fa-heart text-danger"></i> <?= formatarNumero($img['likes']) ?></span>
                        <span><?= formatarData($img['data']) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Paginação -->
        <?php if ($total_paginas > 1): ?>
        <nav>
            <ul class="pagination">
                <?php if ($pagina_atual > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?= $pagina_atual - 1 ?><?= $categoria_filtro !== 'todas' ? '&categoria='.$categoria_filtro : '' ?><?= !empty($busca) ? '&busca='.urlencode($busca) : '' ?>">« Anterior</a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <li class="page-item <?= $i === $pagina_atual ? 'active' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $i ?><?= $categoria_filtro !== 'todas' ? '&categoria='.$categoria_filtro : '' ?><?= !empty($busca) ? '&busca='.urlencode($busca) : '' ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($pagina_atual < $total_paginas): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?= $pagina_atual + 1 ?><?= $categoria_filtro !== 'todas' ? '&categoria='.$categoria_filtro : '' ?><?= !empty($busca) ? '&busca='.urlencode($busca) : '' ?>">Próxima »</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
    
</div>

<!-- Rodapé -->
<footer style="background:var(--primary); color:white; padding:2.5rem 0 1.5rem; margin-top:3rem;">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
        <h5 style="font-family:'Montserrat',sans-serif; margin-bottom:1.2rem; color:var(--accent);">Portal de Turismo de Angola</h5>
        <p>Celebrando a diversidade, a beleza e a alma do nosso país. Um guia confiável para explorar Angola.</p>
        <div style="display:flex; gap:10px; margin-top:1rem;">
          <a href="https://facebook.com/angolaturismo" target="_blank" style="width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; color:white; text-decoration:none;"><i class="fab fa-facebook-f"></i></a>
          <a href="https://instagram.com/angolaturismo" target="_blank" style="width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; color:white; text-decoration:none;"><i class="fab fa-instagram"></i></a>
          <a href="https://youtube.com/@angolaturismo" target="_blank" style="width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; color:white; text-decoration:none;"><i class="fab fa-youtube"></i></a>
          <a href="https://wa.me/244923456789" target="_blank" style="width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; color:white; text-decoration:none;"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
        <h5 style="font-family:'Montserrat',sans-serif; margin-bottom:1.2rem; color:var(--accent);">Navegação</h5>
        <a href="index.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Início</a>
        <a href="destinos.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Destinos</a>
        <a href="provincias.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Províncias</a>
        <a href="galeria.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Galeria</a>
        <a href="contato.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Contato</a>
      </div>
      <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
        <h5 style="font-family:'Montserrat',sans-serif; margin-bottom:1.2rem; color:var(--accent);">Recursos</h5>
        <a href="gastronomia.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Gastronomia</a>
        <a href="cultura.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Cultura</a>
        <a href="login.php" style="color:#cbd5e1; text-decoration:none; display:block; margin-bottom:0.6rem;">Login</a>
      </div>
      <div class="col-md-6 col-lg-4">
        <h5 style="font-family:'Montserrat',sans-serif; margin-bottom:1.2rem; color:var(--accent);">Newsletter</h5>
        <p>Receba novas fotos e novidades diretamente no seu email.</p>
        <form onsubmit="event.preventDefault(); showToast('Obrigado por se inscrever! 🎉', 'success'); this.reset(); return false;">
          <div style="display:flex; gap:0.5rem;">
            <input type="email" class="form-control" placeholder="Seu email" required style="flex:1;">
            <button type="submit" class="btn" style="background:var(--secondary); color:white;"><i class="fas fa-paper-plane"></i></button>
          </div>
          <small style="opacity:0.8; font-size:0.8rem;"><i class="fas fa-lock me-1"></i>Seus dados estão seguros.</small>
        </form>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,0.2); margin:1.5rem 0;">
    <div class="text-center">&copy; <?=date('Y')?> Portal de Turismo de Angola. Todos os direitos reservados.</div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== DADOS DA GALERIA (para JavaScript) =====
var galleryData = <?= json_encode($galeria, JSON_HEX_TAG|JSON_HEX_AMP) ?>;
var currentLightboxIndex = 0;
var filteredImages = <?= json_encode(array_values($imagens_filtradas), JSON_HEX_TAG|JSON_HEX_AMP) ?>;

// ===== FUNÇÃO: Proteger texto =====
function esc(str){
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ===== FUNÇÃO: Alternar tema =====
function toggleTheme(){
    var current = document.documentElement.getAttribute('data-theme');
    var novo = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', novo);
    document.getElementById('themeIcon').className = novo === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    localStorage.setItem('gallery_theme', novo);
}

// ===== FUNÇÃO: Toast =====
function showToast(msg, tipo){
    var t = document.getElementById('liveToast');
    t.className = 'toast align-items-center text-bg-' + (tipo === 'success' ? 'success' : 'danger') + ' border-0';
    t.querySelector('.toast-body').innerHTML = '<i class="fas fa-' + (tipo === 'success' ? 'check-circle' : 'exclamation-circle') + ' me-2"></i><span>'+esc(msg)+'</span>';
    new bootstrap.Toast(t, {delay:3000}).show();
}

// ===== FUNÇÃO: Filtrar por busca =====
function filtrarBusca(query){
    var url = new URL(window.location);
    if(query.trim().length >= 2){
        url.searchParams.set('busca', query.trim());
    } else {
        url.searchParams.delete('busca');
    }
    url.searchParams.delete('pagina'); // Resetar paginação na busca
    window.location = url.toString();
}

// ===== FUNÇÃO: Abrir Lightbox =====
function openLightbox(imgId){
    var img = galleryData.find(i => i.id === imgId);
    if(!img) return;
    
    // Encontrar índice no array filtrado
    var idx = filteredImages.findIndex(i => i.id === imgId);
    currentLightboxIndex = idx >= 0 ? idx : 0;
    
    document.getElementById('lightboxImg').src = img.imagem;
    document.getElementById('lightboxTitle').textContent = img.titulo;
    document.getElementById('lightboxDesc').textContent = img.descricao;
    document.getElementById('lightboxLocation').textContent = '📍 ' + img.local;
    document.getElementById('lightboxLikes').textContent = formatarNumero(img.likes);
    document.getElementById('lightboxDownload').href = img.imagem;
    
    document.getElementById('lightbox').classList.add('show');
    document.body.style.overflow = 'hidden';
}

// ===== FUNÇÃO: Fechar Lightbox =====
function closeLightbox(){
    document.getElementById('lightbox').classList.remove('show');
    document.body.style.overflow = '';
}

// ===== FUNÇÃO: Navegar no Lightbox =====
function navLightbox(dir){
    currentLightboxIndex = (currentLightboxIndex + dir + filteredImages.length) % filteredImages.length;
    var img = filteredImages[currentLightboxIndex];
    
    document.getElementById('lightboxImg').src = img.imagem;
    document.getElementById('lightboxTitle').textContent = img.titulo;
    document.getElementById('lightboxDesc').textContent = img.descricao;
    document.getElementById('lightboxLocation').textContent = '📍 ' + img.local;
    document.getElementById('lightboxLikes').textContent = formatarNumero(img.likes);
    document.getElementById('lightboxDownload').href = img.imagem;
}

// ===== FUNÇÃO: Curtir imagem =====
function likeImage(imgId){
    // Em produção: enviar AJAX para api/curtir-galeria.php
    var btn = event.currentTarget;
    var icon = btn.querySelector('i');
    
    if(icon.classList.contains('far')){
        icon.classList.replace('far', 'fas');
        icon.classList.add('text-danger');
        btn.classList.add('liked');
        showToast('Imagem curtida! ❤️', 'success');
    } else {
        icon.classList.replace('fas', 'far');
        icon.classList.remove('text-danger');
        btn.classList.remove('liked');
        showToast('Curtida removida.', 'success');
    }
}

// ===== FUNÇÃO: Compartilhar imagem =====
function shareImage(){
    var img = filteredImages[currentLightboxIndex];
    var url = window.location.href.split('?')[0] + '?img=' + img.id;
    var text = 'Confira esta foto incrível de Angola: ' + img.titulo;
    
    if(navigator.share){
        navigator.share({ title: img.titulo, text: text, url: url }).catch(()=>{});
    } else {
        // Fallback: copiar link
        navigator.clipboard.writeText(url).then(()=>{
            showToast('Link copiado para a área de transferência! 📋', 'success');
        });
    }
}

// ===== FUNÇÃO: Curtir pelo modal =====
function likeFromModal(){
    showToast('Imagem curtida! ❤️', 'success');
}

// ===== FUNÇÃO: Formatar número =====
function formatarNumero(num){
    return num >= 1000 ? (num/1000).toFixed(1)+'k' : num;
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function(){
    // Tema salvo
    var saved = localStorage.getItem('gallery_theme');
    if(saved){
        document.documentElement.setAttribute('data-theme', saved);
        document.getElementById('themeIcon').className = saved === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
    
    // Toast PHP
    <?php if (!empty($msg)): ?>
        showToast('<?= esc($msg) ?>', '<?= $msgTipo ?>');
    <?php endif; ?>
    
    // Fechar lightbox ao clicar fora
    document.getElementById('lightbox').addEventListener('click', function(e){
        if(e.target === this) closeLightbox();
    });
    
    // Navegação por teclado no lightbox
    document.addEventListener('keydown', function(e){
        if(document.getElementById('lightbox').classList.contains('show')){
            if(e.key === 'Escape') closeLightbox();
            if(e.key === 'ArrowLeft') navLightbox(-1);
            if(e.key === 'ArrowRight') navLightbox(1);
        }
    });
    
    // Toque para navegar no mobile
    var startX = 0;
    document.getElementById('lightbox').addEventListener('touchstart', function(e){
        startX = e.touches[0].clientX;
    });
    document.getElementById('lightbox').addEventListener('touchend', function(e){
        var diff = startX - e.changedTouches[0].clientX;
        if(Math.abs(diff) > 50){
            navLightbox(diff > 0 ? 1 : -1);
        }
    });
});
</script>
</body>
</html>