<?php
/**
 * =====================================================
 * DESTINOS.PHP - Portal de Turismo de Angola
 * Versão: 2.2.0 - Completa, Organizada e Funcional
 * =====================================================
 * ✓ HTML5 semântico + ARIA para acessibilidade
 * ✓ CSS3 organizado com variáveis e tema escuro
 * ✓ PHP 8+ com funções seguras e try-catch
 * ✓ JavaScript vanilla (sem jQuery)
 * ✓ Bootstrap 5.3 (grid e componentes)
 * 
 * FUNCIONALIDADES:
 * ✓ Barra de Pesquisa com busca em tempo real + teclado
 * ✓ Sistema de curtidas com banco de dados (IDs numéricos)
 * ✓ Google Translate (PT/EN/FR/ES/DE/IT) estilizado
 * ✓ Cards de destinos com imagens e informações
 * ✓ Tema claro/escuro com persistência (localStorage)
 * ✓ Design 100% responsivo (mobile, tablet, desktop)
 * ✓ Proteção CSRF + XSS (função esc())
 * 
 * 🔧 CORREÇÃO PRINCIPAL:
 * - IDs dos destinos são NUMÉRICOS do banco de dados
 * - Validação de foreign key antes de inserir voto
 * =====================================================
 */

// Incluir configurações do sistema
include 'configuracoes.php';

// ←←← FUNÇÕES DE SEGURANÇA E UTILITÁRIAS ←→→
if (!function_exists('esc')) {
    function esc($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('verificarVoto')) {
    function verificarVoto($pontoId, $usuarioId, $pdo) {
        if (!$usuarioId || !is_numeric($pontoId)) return false;
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM votos WHERE usuario_id = ? AND ponto_turistico_id = ? LIMIT 1");
            $stmt->execute([(int) $usuarioId, (int) $pontoId]);
            return (bool) $stmt->fetch();
        } catch (Exception $e) {
            error_log("Erro verificarVoto: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('getTotalCurtidas')) {
    function getTotalCurtidas($pontoId, $pdo) {
        if (!is_numeric($pontoId)) return 0;
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM votos WHERE ponto_turistico_id = ?");
            $stmt->execute([(int) $pontoId]);
            return (int) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Erro getTotalCurtidas: " . $e->getMessage());
            return 0;
        }
    }
}

if (!function_exists('getNomeProvincia')) {
    function getNomeProvincia($provinciaId, $pdo) {
        try {
            $stmt = $pdo->prepare("SELECT nome FROM provincias WHERE id = ? LIMIT 1");
            $stmt->execute([(int) $provinciaId]);
            return $stmt->fetchColumn() ?: 'Angola';
        } catch (Exception $e) {
            return 'Angola';
        }
    }
}

// ←←← BUSCAR DESTINOS DO BANCO DE DADOS ←→→
// IDs numéricos reais para evitar foreign key error
$destinos = [];
try {
    $stmt = $pdo->prepare("
        SELECT id, nome, slug, provincia_id, tipo, descricao_curta, descricao_longa, 
               imagem_principal, latitude, longitude, preco, created_at 
        FROM pontos_turisticos 
        WHERE ativo = 1 
        ORDER BY nome ASC
    ");
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($resultados as $row) {
        $id = (int) $row['id']; // ID NUMÉRICO - ESSENCIAL PARA FOREIGN KEY
        $destinos[$id] = [
            'id' => $id,
            'nome' => $row['nome'],
            'local' => $row['provincia_id'] ? getNomeProvincia($row['provincia_id'], $pdo) : 'Angola',
            'tipo' => $row['tipo'] ?? 'Destino',
            'descricao' => $row['descricao_curta'],
            'descricao_longa' => $row['descricao_longa'],
            'img' => $row['imagem_principal'] ?? 'assets/placeholder.jpg',
            'coords' => [$row['latitude'], $row['longitude']],
            'preco' => $row['preco'] ?? 'Grátis',
            'texto_busca' => strtolower($row['nome'] . ' ' . ($row['descricao_curta'] ?? '') . ' ' . ($row['tipo'] ?? ''))
        ];
    }
} catch (Exception $e) {
    error_log("Erro ao buscar destinos: " . $e->getMessage());
    // Fallback com destinos de exemplo (IDs numéricos válidos)
    $destinos = [
        1 => ['id'=>1,'nome'=>'Quedas de Kalandula','local'=>'Malanje','tipo'=>'Natureza • Aventura','descricao'=>'Uma das maiores cataratas da África.','img'=>'assets/Queda.jpg','texto_busca'=>'quedas kalandula malanje natureza'],
        2 => ['id'=>2,'nome'=>'Miradouro da Lua','local'=>'Luanda','tipo'=>'Geologia • Pôr do Sol','descricao'=>'Formações que lembram a superfície lunar.','img'=>'assets/Miradouro_lua.jpg','texto_busca'=>'miradouro lua luanda geologia'],
        3 => ['id'=>3,'nome'=>'Tundavala','local'=>'Huíla','tipo'=>'Montanha • Fotografia','descricao'=>'Vistas panorâmicas do planalto.','img'=>'assets/Tundavala.jpg','texto_busca'=>'tundavala huíla lubango montanha'],
        4 => ['id'=>4,'nome'=>'Baía Azul','local'=>'Benguela','tipo'=>'Praia • Relax','descricao'=>'Águas calmas e areia dourada.','img'=>'assets/baia_azul.jpg','texto_busca'=>'baía azul benguela praia'],
        5 => ['id'=>5,'nome'=>'Deserto do Namibe','local'=>'Namibe','tipo'=>'Deserto • Aventura','descricao'=>'Único deserto costeiro da África.','img'=>'assets/namibe.jpg','texto_busca'=>'deserto namibe namibia'],
        6 => ['id'=>6,'nome'=>'Parque da Kissama','local'=>'Luanda','tipo'=>'Safári • Vida Selvagem','descricao'=>'Elefantes, girafas e antílopes.','img'=>'assets/kissama.jpg','texto_busca'=>'kissama parque safári'],
        7 => ['id'=>7,'nome'=>'Forte de São Miguel','local'=>'Luanda','tipo'=>'História • Cultura','descricao'=>'Fortaleza colonial do século XVII.','img'=>'assets/forte-sao-miguel.jpg','texto_busca'=>'forte são miguel luanda história'],
        8 => ['id'=>8,'nome'=>'Cabo Ledo','local'=>'Bengo','tipo'=>'Praia • Surf','descricao'=>'Praia paradisíaca para surf e relax.','img'=>'assets/cabo-ledo.jpg','texto_busca'=>'cabo ledo bengo praia surf'],
        9 => ['id'=>9,'nome'=>'Serra da Leba','local'=>'Huíla','tipo'=>'Estrada • Paisagem','descricao'=>'Estrada sinuosa com vistas espetaculares.','img'=>'assets/serra-leba.jpg','texto_busca'=>'serra leba huíla estrada'],
        10 => ['id'=>10,'nome'=>'Ilha do Mussulo','local'=>'Luanda','tipo'=>'Praia • Ilha','descricao'=>'Ilha de areia branca e águas cristalinas.','img'=>'assets/mussulo.jpg','texto_busca'=>'mussulo ilha luanda praia'],
        11 => ['id'=>11,'nome'=>'Quedas do Rio Kwanza','local'=>'Cuanza Sul','tipo'=>'Natureza • Rio','descricao'=>'Cataratas no majestoso Rio Kwanza.','img'=>'assets/kwanza-quedas.jpg','texto_busca'=>'kw anza quedas rio natureza'],
        12 => ['id'=>12,'nome'=>'Biodiversity Park','local'=>'Luanda','tipo'=>'Parque • Família','descricao'=>'Parque urbano com fauna e flora angolanas.','img'=>'assets/biodiversity.jpg','texto_busca'=>'biodiversity parque luanda família']
    ];
}

// Preparar JSON para JavaScript (array numérico)
$destinosJson = json_encode(array_values($destinos), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32)) ?>">
    <title>Destinos - Portal de Turismo de Angola</title>
    <meta name="description" content="Explore os destinos mais belos de Angola: praias, montanhas, desertos e parques nacionais.">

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
        /* ===== VARIÁVEIS DE CORES ===== */
        :root {
            --primary: #004d40;
            --secondary: #159f5f;
            --accent: #f59e0b;
            --light: #f8fafc;
            --dark: #0f172a;
            --text: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        /* ===== TEMA ESCURO ===== */
        [data-theme="dark"] {
            --light: #0f172a;
            --dark: #f8fafc;
            --text: #e2e8f0;
            --text-muted: #94a3b8;
            --border: #334155;
        }
        [data-theme="dark"] body { background: var(--light); color: var(--text); }
        [data-theme="dark"] .navbar { background: #003d33 !important; }
        [data-theme="dark"] .destination-card,
        [data-theme="dark"] .tips-box { background: #1e293b !important; color: var(--text) !important; }
        [data-theme="dark"] .card-title { color: #a7f3d0 !important; }
        [data-theme="dark"] .badge-custom { background: #0c4a35 !important; color: #6ee7b7 !important; }
        [data-theme="dark"] .search-input { background: rgba(255,255,255,0.1) !important; color: white !important; }
        [data-theme="dark"] .search-results { background: #1e293b; border-color: var(--border); }
        [data-theme="dark"] .search-item { border-color: var(--border); }
        [data-theme="dark"] .search-item:hover { background: #334155; }
        [data-theme="dark"] .search-item-title { color: #a7f3d0; }
        [data-theme="dark"] .search-item-desc { color: var(--text-muted); }
        [data-theme="dark"] .likes-count { background: #0c4a35; color: #6ee7b7; }

        /* ===== GERAL ===== */
        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            color: var(--text);
            scroll-behavior: smooth;
            transition: background 0.3s, color 0.3s;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--primary);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 0.8rem 0;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .navbar-brand img {
            height: 42px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.2);
        }
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 600;
            margin: 0 8px;
            padding: 0.4rem 0.6rem;
            border-radius: 6px;
            transition: all 0.25s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(21,159,95,0.3);
            color: white !important;
        }

        /* ===== PERFIL USUÁRIO ===== */
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            background: var(--secondary);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: bold; font-size: 0.9rem;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            border-radius: 12px;
            padding: 0.5rem 0;
        }
        .dropdown-item:hover { background: var(--secondary); color: white; }

        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(rgba(0,30,25,0.7), rgba(0,30,25,0.7)), url('assets/baia.jpg');
            background-size: cover;
            background-position: center;
            height: 50vh;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }
        @media (max-width: 768px) { .hero { height: 40vh; } }
        @media (max-width: 480px) { .hero { height: 35vh; } }
        .hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 2.8rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        @media (max-width: 768px) { .hero h1 { font-size: 2.2rem; } }
        @media (max-width: 480px) { .hero h1 { font-size: 1.8rem; } }
        .hero p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        /* ===== BARRA DE PESQUISA ===== */
        .search-container { position: relative; max-width: 400px; margin: 0 auto; }
        @media(max-width:991px) {
            .search-container { margin: 0.5rem auto 0; max-width: 100%; width: 100%; }
        }
        .search-input {
            width: 100%;
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            border: none;
            border-radius: 20px;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        .search-input::placeholder { color: rgba(255,255,255,0.7); }
        .search-input:focus {
            background: rgba(255,255,255,0.25);
            outline: none;
            box-shadow: 0 0 0 3px rgba(245,158,11,0.3);
        }
        .search-icon {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.8);
            pointer-events: none;
        }
        .search-results {
            position: absolute;
            top: 100%; left: 0; right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1040;
            display: none;
            margin-top: 5px;
            border: 1px solid var(--border);
        }
        .search-results.show { display: block; animation: slideDown 0.2s ease; }
        @keyframes slideDown { from { opacity:0; transform:translateY(-10px) } to { opacity:1; transform:translateY(0) } }
        .search-item {
            padding: 0.8rem 1.2rem;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: background 0.2s;
            display: flex; align-items: center; gap: 10px;
        }
        .search-item:hover, .search-item.active { background: var(--light); }
        .search-item-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: var(--secondary);
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; flex-shrink: 0;
        }
        .search-item-content { flex: 1; min-width: 0; }
        .search-item-title {
            font-weight: 600; color: var(--primary);
            margin-bottom: 0.2rem;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .search-item-title mark { background: rgba(245,158,11,0.3); padding: 0 2px; border-radius: 2px; }
        .search-item-desc {
            font-size: 0.85rem; color: var(--text-muted);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .search-no-results { padding: 1rem; text-align: center; color: var(--text-muted); }

        /* ===== TÍTULOS DE SEÇÃO ===== */
        .section-title {
            font-family: 'Montserrat', sans-serif;
            color: var(--primary);
            position: relative;
            padding-bottom: 0.8rem;
            margin: 2.5rem 0 2rem;
            text-align: center;
        }
        .section-title:after {
            content: '';
            position: absolute; bottom: 0; left: 50%;
            transform: translateX(-50%);
            width: 70px; height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        /* ===== CARDS DE DESTINOS ===== */
        .destination-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
            background: white;
        }
        .destination-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .card-img-wrapper { position: relative; overflow: hidden; }
        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s;
            width: 100%;
        }
        @media(max-width:576px) { .card-img-top { height: 160px; } }
        .destination-card:hover .card-img-top { transform: scale(1.05); }
        .card-body { padding: 1.5rem; flex-grow: 1; }
        @media(max-width:576px) { .card-body { padding: 1rem; } }
        .card-title {
            color: var(--primary);
            margin: 1rem 0 0.5rem;
            font-size: 1.3rem;
            font-weight: 700;
        }
        @media(max-width:576px) { .card-title { font-size: 1.1rem; } }
        .badge-custom {
            background: #ecfdf5;
            color: var(--secondary);
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            font-size: 0.8rem;
            display: inline-block;
        }

        /* ===== BOTÃO DE CURTIR ===== */
        .like-btn {
            background: none; border: none;
            font-size: 1.4rem; cursor: pointer;
            color: var(--text-muted);
            transition: all 0.25s;
            padding: 0.3rem; border-radius: 8px;
        }
        .like-btn:hover:not(.liked) {
            background: #f1f5f9; color: #94a3b8;
        }
        .like-btn.liked {
            color: var(--accent);
            transform: scale(1.1);
            animation: pulse 0.3s ease;
        }
        @keyframes pulse {
            0% { transform: scale(1) }
            50% { transform: scale(1.3) }
            100% { transform: scale(1.1) }
        }
        .likes-count {
            background: #f0fdf4;
            color: var(--secondary);
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex; align-items: center; gap: 4px;
        }

        /* ===== CAIXA DE DICAS ===== */
        .tips-box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            padding: 1.5rem;
        }
        .tips-box li {
            padding: 0.5rem 0;
            border-bottom: 1px dashed var(--border);
        }
        .tips-box li:last-child { border-bottom: none; }

        /* ===== RODAPÉ ===== */
        footer {
            background: var(--primary);
            color: white;
            padding: 2.5rem 0 1.5rem;
            margin-top: 4rem;
        }
        footer h5 {
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 1.2rem;
            color: var(--accent);
        }
        footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s;
            display: block;
            margin-bottom: 0.6rem;
        }
        footer a:hover { color: white; }
        .social-icons a {
            display: inline-flex;
            align-items: center; justify-content: center;
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            margin: 0 6px;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        .social-icons a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }

        /* ===== TOAST ===== */
        .toast {
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
        }

        /* ===== GOOGLE TRANSLATE ===== */
        #google_translate_element { margin-left: 10px; }
        .goog-te-gadget { font-family: 'Inter', sans-serif !important; color: white !important; }
        .goog-te-gadget-simple {
            background: rgba(255,255,255,0.15) !important;
            border: none !important;
            border-radius: 20px !important;
            padding: 4px 10px !important;
        }
        .goog-te-gadget-simple span, .goog-te-menu-value span { color: white !important; }
        .goog-te-menu-value span:last-child { display: none; }
        .goog-te-banner-frame { display: none !important; }
        body { top: 0 !important; }

        /* ===== BOTÕES ===== */
        .btn-outline-modern {
            color: var(--secondary);
            border-color: var(--secondary);
            padding: 0.4rem 1rem;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-outline-modern:hover {
            background: var(--secondary); color: white;
        }
        .btn-primary-modern {
            background: var(--secondary);
            border-color: var(--secondary);
            padding: 0.4rem 1rem;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary-modern:hover {
            background: var(--primary); border-color: var(--primary);
        }

        /* ===== THEME TOGGLE ===== */
        .theme-toggle {
            background: none; border: none;
            color: white; font-size: 1.2rem;
            cursor: pointer; padding: 0.5rem;
            border-radius: 50%;
            transition: background 0.2s;
        }
        .theme-toggle:hover { background: rgba(255,255,255,0.1); }

        /* ===== RESPONSIVO ===== */
        @media(max-width:991px) {
            .navbar-nav { align-items: flex-start !important; }
            .search-container { order: 3; width: 100%; margin-top: 1rem; }
            #google_translate_element { order: 4; margin: 0.5rem 0; }
        }
    </style>
</head>
<body>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="polite">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-star me-2" aria-hidden="true"></i>
                <span>Adicionado às suas estrelas!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/logo.png" alt="Logotipo Portal de Turismo">
            <span>Portal de Turismo de Angola</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>

                <!-- Barra de Pesquisa -->
                <li class="nav-item my-2 my-lg-0 ms-lg-3">
                    <div class="search-container">
                        <i class="fas fa-search search-icon" aria-hidden="true"></i>
                        <input type="text" class="search-input" id="globalSearch" placeholder="Buscar destinos..." autocomplete="off" aria-label="Buscar destinos">
                        <div class="search-results" id="searchResults" role="listbox"></div>
                    </div>
                </li>

                <!-- Google Translate -->
                <li class="nav-item ms-2"><div id="google_translate_element" aria-label="Traduzir site"></div></li>

                <!-- Perfil ou Login -->
                <?php if (isLoggedIn()): ?>
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link dropdown-toggle p-0" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu do usuário">
                        <div class="user-avatar">
                            <?php if (!empty($user_avatar)): ?>
                                <img src="<?= esc($user_avatar) ?>" alt="Foto de perfil">
                            <?php else: ?>
                                <?= strtoupper(substr($user_name ?? 'U', 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-header"><?= esc($user_name ?? 'Usuário') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i> Perfil</a></li>
                        <li><a class="dropdown-item" href="minhas-estrelas.php"><i class="fas fa-star me-2"></i> Minhas Estrelas</a></li>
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

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Destinos Imperdíveis em Angola</h1>
        <p class="lead">De praias virgens a desertos surreais, explore a diversidade geográfica do nosso país.</p>
    </div>
</section>

<!-- Conteúdo Principal -->
<main class="container">

    <h2 class="section-title">Explore por Região</h2>

    <!-- Grid de Destinos -->
    <div class="row g-4" id="destinosGrid">
        <?php if (empty($destinos)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Nenhum destino cadastrado no momento.</p>
                <?php if (isAdmin()): ?>
                    <a href="admin/pontos.php" class="btn btn-primary-modern">Cadastrar Destinos</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($destinos as $d):
                $id = (int) $d['id']; // ID NUMÉRICO PARA FOREIGN KEY
                $ja_votou = verificarVoto($id, $usuario_id, $pdo);
                $total = getTotalCurtidas($id, $pdo);
            ?>
            <article class="col-md-6 col-lg-4 destino-item" data-id="<?= $id ?>">
                <div class="destination-card">
                    <div class="card-img-wrapper">
                        <img src="<?= esc($d['img']) ?>" 
                             class="card-img-top" 
                             alt="<?= esc($d['nome']) ?>" 
                             loading="lazy"
                             onerror="this.src='https://via.placeholder.com/400x200?text=<?= urlencode($d['nome']) ?>'">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($d['nome']) ?></h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>
                            <?= esc($d['local']) ?>
                        </p>
                        <span class="badge-custom mb-3">
                            <i class="fas fa-tag me-1" aria-hidden="true"></i>
                            <?= esc($d['tipo']) ?>
                        </span>
                        <p class="mb-3"><?= esc($d['descricao']) ?></p>

                        <!-- Botão de curtir -->
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <?php if (isLoggedIn()): ?>
                                <button class="like-btn <?= $ja_votou ? 'liked' : '' ?>"
                                        data-id="<?= $id ?>"
                                        onclick="likePoint(this)"
                                        <?= $ja_votou ? 'disabled' : '' ?>
                                        aria-label="<?= $ja_votou ? 'Já curtido' : 'Adicionar aos favoritos' ?>">
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                </button>
                                <span class="likes-count">
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <span class="vote-count"><?= $total ?></span>
                                </span>
                            <?php else: ?>
                                <button class="btn btn-sm btn-primary-modern" onclick="showLoginAlert()">
                                    <i class="fas fa-star me-1" aria-hidden="true"></i> Estrela
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Dicas Práticas -->
    <div class="text-center mt-5 mb-5">
        <h2 class="section-title">Planeie a Sua Viagem</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="tips-box">
                    <h4 class="text-center mb-3" style="color: var(--primary);">
                        <i class="fas fa-lightbulb me-2" aria-hidden="true"></i>Dicas Práticas
                    </h4>
                    <ul class="list-unstyled mb-0">
                        <li><i class="fas fa-calendar-alt me-2 text-success" aria-hidden="true"></i> <strong>Época ideal:</strong> Maio a Setembro (estação seca)</li>
                        <li><i class="fas fa-car me-2 text-success" aria-hidden="true"></i> <strong>Transporte:</strong> Aluguer de carro com motorista para zonas remotas</li>
                        <li><i class="fas fa-hotel me-2 text-success" aria-hidden="true"></i> <strong>Alojamento:</strong> Hotéis em capitais; lodges ecológicos nos parques</li>
                        <li><i class="fas fa-phone me-2 text-success" aria-hidden="true"></i> <strong>Emergência:</strong> 112 (Polícia), 115 (Ambulância)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                <h5>Portal de Turismo de Angola</h5>
                <p>Celebrando a diversidade, a beleza e a alma do nosso país. Um guia confiável para explorar Angola.</p>
                <div class="social-icons mt-3">
                    <a href="https://facebook.com/angolaturismo" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/angolaturismo" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com/@angolaturismo" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/244923456789" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
                <h5>Links</h5>
                <a href="index.php">Início</a>
                <a href="destinos.php">Destinos</a>
                <a href="provincias.php">Províncias</a>
                <a href="pacotes.php">Pacotes</a>
            </div>
            <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
                <h5>Recursos</h5>
                <a href="gastronomia.php">Gastronomia</a>
                <a href="contato.php">Contato</a>
                <a href="login.php">Login</a>
            </div>
            <div class="col-md-6 col-lg-4">
                <h5>Contato</h5>
                <p><i class="fas fa-map-marker-alt me-2" aria-hidden="true"></i> Luanda, Angola</p>
                <p><i class="fas fa-phone me-2" aria-hidden="true"></i> +244 952-499-660</p>
                <p><i class="fas fa-envelope me-2" aria-hidden="true"></i> info@turismoangola.ao</p>
            </div>
        </div>
        <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
        <div class="text-center">&copy; <?= date('Y') ?> Portal de Turismo de Angola. Todos os direitos reservados.</div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== DADOS DOS DESTINOS (array numérico) =====
var destinosData = <?= $destinosJson ?>;
var searchActiveIndex = -1;
var searchResultsCache = [];

// ===== FUNÇÕES UTILITÁRIAS =====
function esc(str) {
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function highlightMatch(text, query) {
    if (!query) return esc(text);
    var regex = new RegExp('(' + query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
    return esc(text).replace(regex, '<mark>$1</mark>');
}

// ===== TEMA CLARO/ESCURO =====
function toggleTheme() {
    var current = document.documentElement.getAttribute('data-theme');
    var novo = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', novo);
    var icon = document.getElementById('themeIcon');
    if (icon) icon.className = novo === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    localStorage.setItem('theme', novo);
}

// ===== TOAST =====
function showToast() {
    var toastEl = document.getElementById('liveToast');
    if (!toastEl) return;
    var toast = new bootstrap.Toast(toastEl, { delay: 2500 });
    toast.show();
}

// ===== SISTEMA DE CURTIDAS =====
function likePoint(btn) {
    var pontoId = btn.getAttribute('data-id');
    
    // VALIDAÇÃO: pontoId deve ser número inteiro
    if (!pontoId || isNaN(parseInt(pontoId))) {
        alert('Erro: ID do destino inválido.');
        return;
    }
    
    var countEl = btn.nextElementSibling?.querySelector('.vote-count');
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    fetch('api/curtir.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'ponto_id=' + encodeURIComponent(parseInt(pontoId)) + '&csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            btn.classList.add('liked');
            btn.disabled = true;
            if (countEl) countEl.textContent = data.total;
            showToast();
        } else {
            if (data.total !== undefined && countEl) countEl.textContent = data.total;
            if (data.message) {
                if (data.message.includes('foreign key') || data.message.includes('Integrity constraint')) {
                    alert('Erro: Este destino não existe no banco de dados. Contate o administrador.');
                } else {
                    alert(data.message);
                }
            }
        }
    })
    .catch(function(error) {
        console.error('Erro:', error);
        alert('Erro de conexão. Verifique se api/curtir.php existe.');
    });
}

function showLoginAlert() {
    alert('Faça login para adicionar este destino às suas estrelas!');
}

// ===== BUSCA AVANÇADA =====
function performSearch(query) {
    query = query.trim().toLowerCase();
    if (query.length < 2) return [];
    var results = [];
    for (var i = 0; i < destinosData.length; i++) {
        var d = destinosData[i];
        if (d.texto_busca && d.texto_busca.indexOf(query) >= 0) {
            results.push({
                id: d.id,
                titulo: d.nome,
                descricao: d.local + ' • ' + d.tipo,
                icon: 'fa-map-marker-alt',
                color: '#159f5f'
            });
        }
    }
    return results;
}

function renderSearchResults(results, query) {
    var container = document.getElementById('searchResults');
    if (!container) return;

    if (results.length === 0) {
        container.innerHTML = '<div class="search-no-results"><i class="fas fa-search me-2"></i>Nenhum destino encontrado</div>';
        container.classList.add('show');
        searchResultsCache = [];
        searchActiveIndex = -1;
        return;
    }

    var html = '';
    var limit = Math.min(results.length, 8);
    for (var r = 0; r < limit; r++) {
        var item = results[r];
        html += '<div class="search-item" role="option" data-index="' + r + '" data-id="' + item.id + '" onclick="selectSearchResult(' + item.id + ')">' +
            '<div class="search-item-icon" style="background:' + item.color + '"><i class="fas ' + item.icon + '"></i></div>' +
            '<div class="search-item-content">' +
                '<div class="search-item-title">' + highlightMatch(item.titulo, query) + '</div>' +
                '<div class="search-item-desc">' + highlightMatch(item.descricao, query) + '</div>' +
            '</div>' +
        '</div>';
    }
    container.innerHTML = html;
    container.classList.add('show');
    searchResultsCache = results.slice(0, limit);
    searchActiveIndex = -1;
}

function navigateSearchResults(direction) {
    if (searchResultsCache.length === 0) return;
    var items = document.querySelectorAll('.search-item');
    if (searchActiveIndex >= 0 && items[searchActiveIndex]) {
        items[searchActiveIndex].classList.remove('active');
    }
    searchActiveIndex += direction;
    if (searchActiveIndex < 0) searchActiveIndex = searchResultsCache.length - 1;
    if (searchActiveIndex >= searchResultsCache.length) searchActiveIndex = 0;
    if (items[searchActiveIndex]) {
        items[searchActiveIndex].classList.add('active');
        items[searchActiveIndex].scrollIntoView({ block: 'nearest' });
    }
}

function selectSearchResult(id) {
    document.getElementById('searchResults').classList.remove('show');
    var card = document.querySelector('.destino-item[data-id="' + id + '"]');
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        card.querySelector('.destination-card')?.style.setProperty('box-shadow', '0 0 0 3px var(--accent)', 'important');
        setTimeout(function() {
            card.querySelector('.destination-card')?.style.removeProperty('box-shadow');
        }, 2000);
    }
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function() {
    // Tema salvo
    var savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-theme', savedTheme);
        var icon = document.getElementById('themeIcon');
        if (icon) icon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }

    // Remover barra do Google Translate
    setTimeout(function() {
        var iframe = document.querySelector('.goog-te-banner-frame');
        if (iframe) iframe.style.display = 'none';
        document.body.style.top = '0';
    }, 1000);

    // ===== BUSCA =====
    var searchInput = document.getElementById('globalSearch');
    var searchResults = document.getElementById('searchResults');

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            var query = e.target.value.trim();
            if (query.length < 2) {
                searchResults.classList.remove('show');
                searchResults.innerHTML = '';
                searchActiveIndex = -1;
                return;
            }
            var results = performSearch(query);
            renderSearchResults(results, query);
        });

        // Navegação por teclado
        searchInput.addEventListener('keydown', function(e) {
            if (!searchResults.classList.contains('show')) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); navigateSearchResults(1); }
            if (e.key === 'ArrowUp') { e.preventDefault(); navigateSearchResults(-1); }
            if (e.key === 'Enter' && searchActiveIndex >= 0) {
                e.preventDefault();
                var item = searchResultsCache[searchActiveIndex];
                if (item) selectSearchResult(item.id);
            }
            if (e.key === 'Escape') {
                searchResults.classList.remove('show');
                searchActiveIndex = -1;
            }
        });

        // Fechar ao clicar fora
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.remove('show');
                searchActiveIndex = -1;
            }
        });
    }
});
</script>
</body>
</html>