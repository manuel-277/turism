<?php
include 'configuracoes.php';

// ←←← DADOS DOS ELEMENTOS CULTURAIS (para busca e modal) ←→→
$cultura = array(
    array(
        'id' => 'musica',
        'titulo' => 'Música e Dança',
        'categoria' => 'Expressão Artística',
        'icone' => 'fa-drum',
        'descricao' => 'A música angolana é rica e diversificada, com ritmos que conquistaram o mundo.',
        'detalhes' => '<p><strong>Kizomba:</strong> Dança romântica e sensual, nascida em Luanda nos anos 80. Ritmo suave que conquistou Europa e Américas.</p><p><strong>Semba:</strong> Ritmo tradicional angolano, raiz do samba brasileiro. Dança alegre e contagiante, símbolo da identidade nacional.</p><p><strong>Kuduro:</strong> Ritmo eletrônico acelerado, criado nos musseques de Luanda. Energia pura e movimento intenso.</p><p><strong>Rebita:</strong> Dança de salão tradicional, com trajes elegantes e passos refinados. Patrimônio cultural de Angola.</p>',
        'img' => 'assets/Circuito Cultural de Luanda.jpg',
        'dica' => 'Participe de uma aula de kizomba em Luanda para viver a cultura angolana na prática.'
    ),
    array(
        'id' => 'gastronomia',
        'titulo' => 'Gastronomia Típica',
        'categoria' => 'Culinária',
        'icone' => 'fa-utensils',
        'descricao' => 'Sabores únicos que contam a história do povo angolano através de ingredientes locais.',
        'detalhes' => '<p><strong>Funge com Muamba:</strong> Pasta de farinha de mandioca acompanhada de muamba de galinha ou peixe. Base da alimentação angolana.</p><p><strong>Calulu:</strong> Ensopado de peixe seco ou carne com quiabo, tomate e folhas de mandioca. Sabor único e nutritivo.</p><p><strong>Mufete:</strong> Peixe grelhado servido com banana-pão, batata-doce e molho de piri-piri. Prato tradicional da costa.</p><p><strong>Moamba de Ginguba:</strong> Caranguejo ou peixe cozido em molho de amendoim. Prato cremoso e cheio de sabor.</p>',
        'img' => 'assets/Mufete.jpg',
        'dica' => 'Experimente os pratos em restaurantes locais para autenticidade. Peça recomendações aos moradores.'
    ),
    array(
        'id' => 'artesanato',
        'titulo' => 'Artesanato Local',
        'categoria' => 'Artesanato',
        'icone' => 'fa-spa',
        'descricao' => 'Peças únicas feitas à mão, carregadas de tradição, significado e identidade cultural.',
        'detalhes' => '<p><strong>Máscaras Chokwe:</strong> Esculturas em madeira com significados espirituais. Feitas pelo povo Chokwe do nordeste angolano.</p><p><strong>Cestos de Vime:</strong> Trançados artesanais usados para armazenamento e decoração. Técnica passada de geração em geração.</p><p><strong>Joias de Sementes:</strong> Colares e pulseiras feitas com sementes nativas, contas e metais. Arte sustentável e colorida.</p><p><strong>Pinturas em Panos:</strong> Tecidos pintados à mão com motivos tradicionais. Usados como decoração ou vestuário.</p>',
        'img' => 'assets/Artesanato.jpg',
        'dica' => 'Compre artesanato diretamente dos artesãos em feiras locais. Valorize o trabalho manual e a cultura.'
    ),
    array(
        'id' => 'festivais',
        'titulo' => 'Festivais e Celebrações',
        'categoria' => 'Eventos',
        'icone' => 'fa-theater-masks',
        'descricao' => 'Celebrações que unem o povo angolano em música, dança, fé e tradição.',
        'detalhes' => '<p><strong>Festival de Kizomba:</strong> Maior evento de kizomba do mundo, realizado em Luanda. Atrai dançarinos de todos os continentes.</p><p><strong>Carnaval de Luanda:</strong> Desfiles coloridos, música ao vivo e dança nas ruas. Celebração da cultura popular angolana.</p><p><strong>Festa de Nossa Senhora da Conceição:</strong> Festa religiosa e cultural em Cabinda, com procissões, música tradicional e gastronomia local.</p><p><strong>Feira Internacional de Luanda (FILDA):</strong> Maior feira de negócios da África Austral. Oportunidade para turismo de negócios e cultura.</p>',
        'img' => 'assets/Festivais e Celebrações.jpg',
        'dica' => 'Planeje sua viagem para coincidir com festivais. Reserve hospedagem com antecedência.'
    ),
    array(
        'id' => 'etnias',
        'titulo' => 'Línguas e Etnias',
        'categoria' => 'Diversidade',
        'icone' => 'fa-users',
        'descricao' => 'Angola é um mosaico de mais de 40 grupos étnicos, cada um com sua língua, tradições e identidade.',
        'detalhes' => '<p><strong>Ovimbundu:</strong> Maior grupo étnico, predominante no planalto central. Cultura rica em música, dança e agricultura.</p><p><strong>Kimbundu:</strong> Grupo predominante em Luanda e região. Influência forte na língua portuguesa angolana.</p><p><strong>Bakongo:</strong> Grupo do norte, com forte ligação histórica ao Reino do Kongo. Tradições preservadas em rituais e artesanato.</p><p><strong>Lunda-Chokwe:</strong> Grupo do leste, conhecido por máscaras cerimoniais e arte em madeira.</p>',
        'img' => 'assets/Etnias e Línguas.jpg',
        'dica' => 'Aprenda cumprimentos básicos em umbundo ou kimbundu. O esforço é sempre apreciado pelos locais.'
    ),
    array(
        'id' => 'patrimonio',
        'titulo' => 'Patrimônio Histórico',
        'categoria' => 'História',
        'icone' => 'fa-monument',
        'descricao' => 'Marcas do passado que contam a história de Angola: fortalezas, igrejas e sítios arqueológicos.',
        'detalhes' => '<p><strong>Fortaleza de São Miguel:</strong> Construída em 1576 em Luanda. Abriga o Museu das Forças Armadas e oferece vista panorâmica da cidade.</p><p><strong>Igreja do Carmo:</strong> Igreja barroca do século XVII em Luanda. Exemplo da arquitetura colonial portuguesa.</p><p><strong>M\'banza-Kongo:</strong> Antiga capital do Reino do Kongo, Patrimônio Mundial da UNESCO. Sítio arqueológico de grande importância histórica.</p><p><strong>Estação do Caminho de Ferro do Huambo:</strong> Preservada como monumento histórico. Símbolo do desenvolvimento ferroviário angolano.</p>',
        'img' => 'assets/Patrimônio Histórico.jpg',
        'dica' => 'Contrate guias locais para visitas a sítios históricos. Eles compartilham histórias que não estão nos livros.'
    )
);

// ←←← DADOS DOS VÍDEOS ←→→
$videos = array(
    array(
        'titulo' => 'Origens da Kizomba',
        'descricao' => 'Documentário sobre o nascimento da kizomba em Luanda e sua expansão pelo mundo.',
        'video_id' => '/JfswcounSUg',
        'duracao' => '12:30'
    ),
    array(
        'titulo' => 'Semba: A Raiz Angolana',
        'descricao' => 'História e dança do semba, ritmo tradicional que influenciou o samba brasileiro.',
        'video_id' => '54TxAcyV1FQ',
        'duracao' => '10:15'
    ),
    array(
        'titulo' => 'Cultura Ovimbundu',
        'descricao' => 'Tradições, música e artesanato do maior grupo étnico de Angola.',
        'video_id' => 'l50Amyzk6sk',
        'duracao' => '15:45'
    ),
    array(
        'titulo' => 'Carnaval de Luanda',
        'descricao' => 'Cores, música e alegria do carnaval angolano nas ruas da capital.',
        'video_id' => 'xKT-curStoQ',
        'duracao' => '08:20'
    )
);
?>

<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= bin2hex(random_bytes(32)) ?>">
    <title>Cultura Angolana - Portal de Turismo de Angola</title>
    <meta name="description" content="Descubra a rica cultura de Angola: música, dança, gastronomia, artesanato, festivais e patrimônio histórico.">

    <!-- Bootstrap CSS (você conhece) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

    <!-- Google Translate (exatamente como você pediu) -->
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
        /* ===== CORES DO SITE (fácil de mudar) ===== */
        :root { 
            --primary:#004d40;      /* Verde escuro */
            --secondary:#159f5f;    /* Verde médio */
            --accent:#f59e0b;       /* Laranja/dourado */
            --light:#f8fafc;        /* Fundo claro */
            --dark:#0f172a;         /* Texto escuro */
        }
        
        /* ===== CONFIGURAÇÕES GERAIS ===== */
        body { 
            font-family:'Inter',sans-serif; 
            background:#f9fafc; 
            color:#1e293b; 
            scroll-behavior:smooth;
            transition: background 0.3s, color 0.3s;
        }
        
        /* ===== TEMA ESCURO ===== */
        [data-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }
        [data-theme="dark"] .culture-card,
        [data-theme="dark"] .modal-content,
        [data-theme="dark"] .search-results,
        [data-theme="dark"] .tips-box {
            background: #1e293b !important;
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .card-title,
        [data-theme="dark"] .section-title {
            color: #a7f3d0 !important;
        }
        [data-theme="dark"] .badge-custom {
            background: #0c4a35 !important;
            color: #6ee7b7 !important;
        }
        [data-theme="dark"] .navbar {
            background: #003d33 !important;
        }
        [data-theme="dark"] .search-input {
            background: rgba(255,255,255,0.1) !important;
            color: white !important;
        }
        [data-theme="dark"] .filter-btn {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: var(--secondary) !important;
        }
        [data-theme="dark"] .filter-btn.active,
        [data-theme="dark"] .filter-btn:hover {
            background: var(--secondary) !important;
            color: white !important;
        }
        
        /* ===== BOTÃO DE TEMA ===== */
        .theme-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: background 0.2s;
        }
        .theme-toggle:hover {
            background: rgba(255,255,255,0.1);
        }
        
        /* ===== BARRA DE NAVEGAÇÃO ===== */
        .navbar { 
            background:var(--primary); 
            box-shadow:0 2px 15px rgba(0,0,0,0.1); 
            padding:0.8rem 0; 
            position:sticky; 
            top:0; 
            z-index:1030; 
        }
        .navbar-brand { 
            font-family:'Montserrat',sans-serif; 
            font-weight:800; 
            font-size:1.4rem; 
            color:white!important; 
            display:flex; 
            align-items:center; 
            gap:12px; 
        }
        .navbar-brand img { 
            height:42px; 
            border-radius:8px; 
            object-fit:cover; 
            border:2px solid rgba(255,255,255,0.2); 
        }
        .nav-link { 
            color:rgba(255,255,255,0.9)!important; 
            font-weight:600; 
            margin:0 8px; 
            padding:0.4rem 0.6rem; 
            border-radius:6px; 
            transition:all 0.25s; 
        }
        .nav-link:hover,.nav-link.active { 
            background:rgba(21,159,95,0.3); 
            color:white!important; 
        }
        
        /* ===== PERFIL DO USUÁRIO ===== */
        .user-avatar { 
            width:36px; 
            height:36px; 
            border-radius:50%; 
            object-fit:cover; 
            border:2px solid white; 
            background:var(--secondary); 
            display:flex; 
            align-items:center; 
            justify-content:center; 
            color:white; 
            font-weight:bold; 
            font-size:0.9rem;
        }
        .dropdown-menu { 
            border:none; 
            box-shadow:0 6px 20px rgba(0,0,0,0.15); 
            border-radius:12px; 
            padding:0.5rem 0; 
        }
        .dropdown-item:hover { 
            background:var(--secondary); 
            color:white; 
        }
        
        /* ===== HERO SECTION (banner principal) ===== */
        .hero {
            background: linear-gradient(rgba(0,30,25,0.6), rgba(0,30,25,0.6)), url('assets/gastronomia.jpg');
            background-size: cover;
            background-position: center;
            height: 50vh;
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
        @media (max-width: 768px) { .hero p { font-size: 1rem; } }
        
        /* ===== BARRA DE PESQUISA ===== */
        .search-container { 
            position:relative; 
            max-width:400px; 
            margin:0 auto; 
        }
        @media(max-width:991px){
            .search-container{
                margin:0.5rem auto 0; 
                max-width:100%;
                width:100%;
            }
        }
        .search-input { 
            width:100%; 
            padding:0.5rem 1rem 0.5rem 2.5rem; 
            border:none; 
            border-radius:20px; 
            background:rgba(255,255,255,0.15); 
            color:white; 
            font-size:0.95rem; 
            transition:all 0.3s; 
        }
        .search-input::placeholder { 
            color:rgba(255,255,255,0.7); 
        }
        .search-input:focus { 
            background:rgba(255,255,255,0.25); 
            outline:none; 
            box-shadow:0 0 0 3px rgba(245,158,11,0.3); 
        }
        .search-icon { 
            position:absolute; 
            left:12px; 
            top:50%; 
            transform:translateY(-50%); 
            color:rgba(255,255,255,0.8); 
        }
        .search-results { 
            position:absolute; 
            top:100%; 
            left:0; 
            right:0; 
            background:white; 
            border-radius:12px; 
            box-shadow:0 10px 40px rgba(0,0,0,0.15); 
            max-height:400px; 
            overflow-y:auto; 
            z-index:1040; 
            display:none; 
            margin-top:5px; 
        }
        .search-results.show { 
            display:block; 
        }
        .search-item { 
            padding:0.8rem 1.2rem; 
            border-bottom:1px solid #f1f5f9; 
            cursor:pointer; 
            transition:background 0.2s; 
            display:flex; 
            align-items:center; 
            gap:10px; 
        }
        .search-item:hover { 
            background:var(--light); 
        }
        .search-item-icon { 
            width:32px; 
            height:32px; 
            border-radius:8px; 
            background:var(--secondary); 
            color:white; 
            display:flex; 
            align-items:center; 
            justify-content:center; 
            font-size:0.9rem; 
            flex-shrink:0;
        }
        .search-item-content { flex:1; min-width:0; }
        .search-item-title { 
            font-weight:600; 
            color:var(--primary); 
            margin-bottom:0.2rem;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .search-item-desc { 
            font-size:0.85rem; 
            color:#64748b;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .search-no-results { 
            padding:1rem; 
            text-align:center; 
            color:#64748b; 
        }
        
        /* ===== FILTROS DE CATEGORIA ===== */
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            margin: 1.5rem 0 2rem;
        }
        .filter-btn {
            padding: 0.4rem 1rem;
            border: 2px solid var(--secondary);
            background: white;
            color: var(--secondary);
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.25s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: var(--secondary);
            color: white;
        }
        
        /* ===== TÍTULOS DAS SEÇÕES ===== */
        .section-title { 
            font-family:'Montserrat',sans-serif; 
            color:var(--primary); 
            position:relative; 
            padding-bottom:0.8rem; 
            margin:2.5rem 0 2rem; 
            text-align:center; 
        }
        .section-title:after { 
            content:''; 
            position:absolute; 
            bottom:0; 
            left:50%; 
            transform:translateX(-50%); 
            width:70px; 
            height:4px; 
            background:var(--accent); 
            border-radius:2px; 
        }
        
        /* ===== CARDS DE CULTURA ===== */
        .culture-card { 
            background:white; 
            border-radius:20px; 
            overflow:hidden; 
            box-shadow:0 8px 25px rgba(0,0,0,0.08); 
            transition:transform 0.3s,box-shadow 0.3s; 
            height:100%; 
            cursor:pointer;
        }
        .culture-card:hover { 
            transform:translateY(-8px); 
            box-shadow:0 12px 30px rgba(0,0,0,0.15); 
        }
        .card-img-top { 
            height:220px; 
            object-fit:cover; 
            transition:transform 0.5s; 
            width:100%; 
        }
        @media(max-width:576px){.card-img-top{height:160px}}
        .culture-card:hover .card-img-top { 
            transform:scale(1.05); 
        }
        .card-body { 
            padding:1.8rem; 
            text-align:center;
        }
        @media(max-width:576px){.card-body{padding:1rem}}
        .card-title { 
            color:var(--primary); 
            margin-bottom:1rem; 
            font-size:1.4rem; 
            font-family:'Montserrat',sans-serif;
        }
        .icon-large { 
            font-size:2.4rem; 
            color:var(--secondary); 
            margin-bottom:1.2rem; 
        }
        .badge-custom { 
            background:#ecfdf5; 
            color:var(--secondary); 
            font-weight:600; 
            padding:0.25rem 0.7rem; 
            border-radius:50px; 
            font-size:0.85rem;
            display:inline-block;
            margin:0.2rem 0.3rem 0.2rem 0;
        }
        
        /* ===== CONTAINER DE VÍDEO ===== */
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 12px;
            margin: 1rem 0;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        
        /* ===== MODAL DE DETALHES CULTURAIS ===== */
        .modal-culture-img {
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .modal-info-box {
            background: var(--light);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border-left: 4px solid var(--accent);
        }
        [data-theme="dark"] .modal-info-box {
            background: #0f172a;
        }
        .modal-info-box h6 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        [data-theme="dark"] .modal-info-box h6 {
            color: #a7f3d0;
        }
        
        /* ===== CAIXA DE DICAS ===== */
        .tips-box { 
            background:var(--light); 
            border-left:4px solid var(--secondary); 
            padding:1.2rem; 
            border-radius:0 10px 10px 0; 
            margin:1rem 0; 
        }
        [data-theme="dark"] .tips-box {
            background: #1e293b;
        }
        .tips-box h5 { 
            color:var(--primary); 
            margin-bottom:0.5rem; 
        }
        [data-theme="dark"] .tips-box h5 {
            color: #a7f3d0;
        }
        .tips-box p { 
            color:#475569; 
            margin:0; 
            font-size:0.95rem; 
        }
        [data-theme="dark"] .tips-box p {
            color: #cbd5e1;
        }
        
        /* ===== RODAPÉ ===== */
        footer { 
            background:var(--primary); 
            color:white; 
            padding:2.5rem 0 1.5rem; 
            margin-top:4rem; 
        }
        footer h5 { 
            font-family:'Montserrat',sans-serif; 
            margin-bottom:1.2rem; 
            color:var(--accent); 
        }
        footer a { 
            color:#cbd5e1; 
            text-decoration:none; 
            transition:color 0.2s; 
            display:block; 
            margin-bottom:0.6rem; 
        }
        footer a:hover { color:white; }
        .social-icons a { 
            display:inline-flex; 
            align-items:center; 
            justify-content:center; 
            width:40px; 
            height:40px; 
            background:rgba(255,255,255,0.15); 
            border-radius:50%; 
            margin:0 6px; 
            color:white; 
            font-size:1.1rem; 
            transition:all 0.3s; 
        }
        .social-icons a:hover { 
            background:var(--accent); 
            transform:translateY(-3px); 
        }
        
        /* ===== TOAST (mensagem flutuante) ===== */
        .toast { 
            border-radius:10px; 
            box-shadow:0 6px 18px rgba(0,0,0,0.2); 
        }
        
        /* ===== GOOGLE TRANSLATE ===== */
        #google_translate_element { margin-left:10px; }
        .goog-te-gadget { font-family:'Inter',sans-serif!important; color:white!important; }
        .goog-te-gadget-simple { 
            background:rgba(255,255,255,0.15)!important; 
            border:none!important; 
            border-radius:20px!important; 
            padding:4px 10px!important; 
        }
        .goog-te-gadget-simple span { color:white!important; }
        .goog-te-menu-value span { color:white!important; }
        .goog-te-menu-value span:last-child { display:none; }
        
        /* ===== BOTÕES ===== */
        .btn-outline-modern { 
            color:var(--secondary); 
            border-color:var(--secondary); 
            padding:0.4rem 1rem; 
            font-weight:600; 
            border-radius:8px; 
        }
        .btn-outline-modern:hover { 
            background:var(--secondary); 
            color:white; 
        }
        .btn-primary-modern { 
            background:var(--secondary); 
            border-color:var(--secondary); 
            padding:0.4rem 1rem; 
            font-weight:600; 
            border-radius:8px; 
        }
        .btn-primary-modern:hover { 
            background:var(--primary); 
            border-color:var(--primary); 
        }
        
        /* ===== RESPONSIVO SIMPLES ===== */
        @media(max-width:991px){
            .navbar-nav { align-items:flex-start !important; }
            .search-container { order:3; width:100%; margin-top:1rem; }
            #google_translate_element { order:4; margin:0.5rem 0; }
            .filter-buttons { flex-direction: column; align-items: center; }
            .filter-btn { width: 100%; max-width: 200px; }
        }
    </style>
</head>
<body>

<!-- Mensagem Toast (aparece no canto) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="fas fa-heart me-2"></i>Elemento cultural salvo!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- Modal de Detalhes Culturais -->
<div class="modal fade" id="cultureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCultureTitle">...</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalCultureBody">
                <!-- Conteúdo carregado via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary-modern" onclick="saveCulture()">
                    <i class="fas fa-bookmark me-1"></i> Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Barra de Navegação (menu) -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/logo.png" alt="Logotipo">
      <span>Portal de Turismo de Angola</span>
    </a>
    
    <!-- Botão menu mobile (Bootstrap padrão) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <!-- Itens do menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
        <!-- Barra de Pesquisa -->
        <li class="nav-item my-2 my-lg-0 ms-lg-3">
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" id="globalSearch" placeholder="Buscar cultura...">
                <div class="search-results" id="searchResults"></div>
            </div>
        </li>

        <!-- Google Translate -->
        <li class="nav-item ms-2"><div id="google_translate_element"></div></li>
        
        <!-- Perfil ou Login -->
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

<!-- Hero Section (banner principal) -->
<section class="hero">
  <div class="container">
    <h1>A Alma Cultural de Angola</h1>
    <p class="lead text-white">Música, dança, gastronomia, artesanato e tradições que contam a história de um povo.</p>
  </div>
</section>

<!-- Conteúdo Principal -->
<div class="container">
  
  <!-- Título e Filtros -->
  <h2 class="section-title">Pilares da Identidade Angolana</h2>
  
  <!-- Botões de Filtro por Categoria -->
  <div class="filter-buttons">
    <button class="filter-btn active" data-filter="all">Todos</button>
    <button class="filter-btn" data-filter="expressão">Expressão Artística</button>
    <button class="filter-btn" data-filter="culinária">Culinária</button>
    <button class="filter-btn" data-filter="artesanato">Artesanato</button>
    <button class="filter-btn" data-filter="eventos">Eventos</button>
    <button class="filter-btn" data-filter="diversidade">Diversidade</button>
    <button class="filter-btn" data-filter="história">História</button>
  </div>
  
  <!-- Grid de Elementos Culturais -->
  <div class="row g-4" id="cultureGrid">
    <?php foreach($cultura as $item): ?>
    <div class="col-md-6 col-lg-4 culture-item" data-category="<?= strtolower(esc($item['categoria'])) ?>">
      <div class="culture-card" onclick="showCultureModal('<?= esc($item['id']) ?>')">
        <img src="<?= esc($item['img']) ?>" class="card-img-top" alt="<?= esc($item['titulo']) ?>" onerror="this.src='https://via.placeholder.com/400x220?text=<?= urlencode($item['titulo']) ?>'">
        <div class="card-body">
          <div class="icon-large"><i class="fas <?= esc($item['icone']) ?>"></i></div>
          <h3 class="card-title"><?= esc($item['titulo']) ?></h3>
          <span class="badge-custom"><i class="fas fa-tag me-1"></i><?= esc($item['categoria']) ?></span>
          <p class="mt-2"><?= esc($item['descricao']) ?></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  
  <!-- Seção de Vídeos Culturais -->
  <h2 class="section-title mt-5">Vídeos da Cultura Angolana</h2>
  <p class="text-center mb-4">Documentários e registros que celebram a riqueza cultural de Angola.</p>
  
  <div class="row g-4">
    <?php foreach($videos as $video): ?>
    <div class="col-md-6">
      <div class="culture-card">
        <div class="card-body">
          <h4 class="card-title"><?= esc($video['titulo']) ?></h4>
          <div class="video-container">
            <iframe src="https://www.youtube.com/embed/<?= esc($video['video_id']) ?>" title="<?= esc($video['titulo']) ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          </div>
          <p class="mb-2"><?= esc($video['descricao']) ?></p>
          <small class="text-muted"><i class="fas fa-clock me-1"></i><?= esc($video['duracao']) ?></small>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  
  <!-- Caixa de Dica Cultural -->
  <div class="tips-box mt-5">
    <h5><i class="fas fa-lightbulb me-2"></i>Dica Cultural</h5>
    <p>Respeite as tradições locais ao visitar comunidades. Peça permissão antes de fotografar pessoas. Aprenda cumprimentos básicos em português ou línguas locais como umbundo — o esforço é sempre apreciado e abre portas para experiências autênticas.</p>
  </div>
  
  <!-- Botão para voltar ao início -->
  <div class="text-center mt-5 mb-5">
    <a href="index.php" class="btn btn-primary-modern px-4 py-2">
      <i class="fas fa-home me-2"></i>Voltar para o Início
    </a>
  </div>
  
</div>

<!-- Rodapé -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
        <h5>Portal de Turismo de Angola</h5>
        <p>Celebrando a diversidade, a beleza e a alma do nosso país. Um guia confiável para explorar Angola.</p>
        <div class="social-icons mt-3">
          <a href="https://facebook.com/angolaturismo" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://instagram.com/angolaturismo" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://youtube.com/@angolaturismo" target="_blank"><i class="fab fa-youtube"></i></a>
          <a href="https://wa.me/244923456789" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
        <h5>Navegação</h5>
        <a href="index.php">Início</a>
        <a href="destinos.php">Destinos</a>
        <a href="provincias.php">Províncias</a>
        <a href="cultura.php">Cultura</a>
        <a href="contato.php">Contato</a>
      </div>
      <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
        <h5>Recursos</h5>
        <a href="gastronomia.php">Gastronomia</a>
        <a href="dicas.php">Dicas de Viagem</a>
        <a href="login.php">Login</a>
      </div>
      <div class="col-md-6 col-lg-4">
        <h5>Contato</h5>
        <p><i class="fas fa-map-marker-alt me-2"></i> Luanda, Angola</p>
        <p><i class="fas fa-phone me-2"></i> +244 900 000 000</p>
        <p><i class="fas fa-envelope me-2"></i> info@turismoangola.ao</p>
      </div>
    </div>
    <hr class="my-4" style="border-color:rgba(255,255,255,0.2);">
    <div class="text-center">&copy; <?=date('Y')?> Portal de Turismo de Angola. Todos os direitos reservados.</div>
  </div>
</footer>

<!-- Scripts (apenas Bootstrap e JavaScript simples) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== DADOS DA CULTURA (para busca e modal) =====
var culturaData = <?=json_encode($cultura, JSON_HEX_TAG|JSON_HEX_AMP)?>;

// ===== FUNÇÃO: Proteger texto contra ataques (segurança) =====
function esc(str){
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ===== FUNÇÃO: Alternar tema claro/escuro =====
function toggleTheme(){
    var currentTheme = document.documentElement.getAttribute('data-theme');
    var newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    
    // Atualizar ícone
    var icon = document.getElementById('themeIcon');
    if(newTheme === 'dark'){
        icon.className = 'fas fa-sun';
    } else {
        icon.className = 'fas fa-moon';
    }
    
    // Salvar preferência
    localStorage.setItem('theme', newTheme);
}

// ===== FUNÇÃO: Mostrar modal com detalhes culturais =====
function showCultureModal(cultureId){
    // Buscar elemento cultural nos dados
    var item = null;
    for(var i=0; i<culturaData.length; i++){
        if(culturaData[i].id === cultureId){
            item = culturaData[i];
            break;
        }
    }
    if(!item) return;
    
    // Preencher modal
    document.getElementById('modalCultureTitle').textContent = item.titulo;
    document.getElementById('modalCultureBody').innerHTML = 
        '<img src="'+item.img+'" class="modal-culture-img" alt="'+item.titulo+'" onerror="this.src=\'https://via.placeholder.com/600x250?text='+encodeURIComponent(item.titulo)+'\'">'+
        '<p class="badge-custom"><i class="fas fa-tag me-1"></i>'+item.categoria+'</p>'+
        '<p>'+item.descricao+'</p>'+
        '<div class="modal-info-box">'+
            '<h6><i class="fas fa-info-circle me-2"></i>Sobre</h6>'+
            item.detalhes+
        '</div>'+
        '<div class="tips-box">'+
            '<h6><i class="fas fa-lightbulb me-2"></i>Dica Cultural</h6>'+
            '<p>'+item.dica+'</p>'+
        '</div>';
    
    // Mostrar modal
    new bootstrap.Modal(document.getElementById('cultureModal')).show();
    
    // Mostrar toast
    showToast();
}

// ===== FUNÇÃO: Salvar elemento cultural (simulação) =====
function saveCulture(){
    showToast('Elemento cultural salvo nos seus favoritos! 📚');
}

// ===== FUNÇÃO: Mostrar mensagem toast =====
function showToast(msg){
    var toastEl = document.getElementById('liveToast');
    if(msg) toastEl.querySelector('.toast-body').innerHTML = '<i class="fas fa-info-circle me-2"></i>'+msg;
    var toast = new bootstrap.Toast(toastEl, {delay: 2500});
    toast.show();
}

// ===== FUNÇÃO: Buscar texto em elemento cultural =====
function matchSearch(item, query){
    query = query.toLowerCase();
    if(item.titulo && item.titulo.toLowerCase().indexOf(query) >= 0) return true;
    if(item.categoria && item.categoria.toLowerCase().indexOf(query) >= 0) return true;
    if(item.descricao && item.descricao.toLowerCase().indexOf(query) >= 0) return true;
    if(item.detalhes && item.detalhes.toLowerCase().indexOf(query) >= 0) return true;
    return false;
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function(){
    
    // ===== Aplicar tema salvo =====
    var savedTheme = localStorage.getItem('theme');
    if(savedTheme){
        document.documentElement.setAttribute('data-theme', savedTheme);
        var icon = document.getElementById('themeIcon');
        if(savedTheme === 'dark'){
            icon.className = 'fas fa-sun';
        } else {
            icon.className = 'fas fa-moon';
        }
    }
    
    // ===== FILTROS DE CATEGORIA =====
    var filterBtns = document.querySelectorAll('.filter-btn');
    var cultureItems = document.querySelectorAll('.culture-item');
    
    filterBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
            // Remover classe active de todos
            filterBtns.forEach(function(b){ b.classList.remove('active'); });
            // Adicionar ao clicado
            this.classList.add('active');
            
            var filter = this.getAttribute('data-filter');
            
            // Filtrar cards
            cultureItems.forEach(function(item){
                var category = item.getAttribute('data-category');
                
                if(filter === 'all' || category.includes(filter)){
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // ===== BARRA DE PESQUISA =====
    var searchInput = document.getElementById('globalSearch');
    var searchResults = document.getElementById('searchResults');
    
    if(searchInput){
        searchInput.addEventListener('input', function(e){
            var query = e.target.value.trim().toLowerCase();
            
            // Se tiver menos de 2 letras, esconde os resultados
            if(query.length < 2){ 
                searchResults.classList.remove('show'); 
                searchResults.innerHTML = ''; 
                return; 
            }
            
            var results = [];
            
            // 🔍 Buscar nos elementos culturais
            for(var i=0; i<culturaData.length; i++){
                var c = culturaData[i];
                if(matchSearch(c, query)){
                    results.push({
                        id: c.id,
                        titulo: c.titulo,
                        descricao: c.categoria,
                        icon: c.icone,
                        color: '#8b5cf6'
                    });
                }
            }
            
            // 📊 Mostrar resultados na tela
            if(results.length > 0){
                var html = '';
                var limit = Math.min(results.length, 8);
                
                for(var r=0; r<limit; r++){
                    var item = results[r];
                    html += '<div class="search-item" onclick="showCultureModal(\''+item.id+'\')">'+
                        '<div class="search-item-icon" style="background:'+item.color+'"><i class="fas '+item.icon+'"></i></div>'+
                        '<div class="search-item-content">'+
                            '<div class="search-item-title">'+esc(item.titulo)+'</div>'+
                            '<div class="search-item-desc">'+esc(item.descricao)+'</div>'+
                        '</div>'+
                    '</div>';
                }
                
                searchResults.innerHTML = html;
                searchResults.classList.add('show');
            } else {
                searchResults.innerHTML = '<div class="search-no-results"><i class="fas fa-search me-2"></i>Nenhum elemento cultural encontrado</div>';
                searchResults.classList.add('show');
            }
        });
        
        // Fechar resultados ao clicar fora da busca
        document.addEventListener('click', function(e){
            if(!searchInput.contains(e.target) && !searchResults.contains(e.target)){
                searchResults.classList.remove('show');
            }
        });
    }
});
</script>
</body>
</html>