<?php
/**
 * =====================================================
 * ARQUIVO: pacotes.php
 * AUTOR: Manuel Luciano
 * PROJETO: TCC - Portal de Turismo de Angola
 * INSTITUIÇÃO: [Sua Instituição]
 * ANO: 2026
 * FINALIDADE: Defesa Académica - Propriedade Intelectual Reservada
 * 
 * TECNOLOGIAS USADAS (apenas o que você conhece):
 * ✓ HTML5
 * ✓ CSS3
 * ✓ PHP
 * ✓ JavaScript (vanilla)
 * ✓ Bootstrap 5 (básico)
 * 
 * FUNCIONALIDADES:
 * ✓ Barra de Pesquisa com busca em pacotes
 * ✓ Filtro por tipo de pacote (aventura, relax, cultural, etc.)
 * ✓ Modal com detalhes completos do pacote
 * ✓ Sistema de favoritos para pacotes
 * ✓ Comparação de pacotes (selecionar até 3)
 * ✓ Google Translate (PT/EN/FR/ES/DE/IT)
 * ✓ Tema claro/escuro (toggle com salvamento)
 * ✓ Cards interativos com hover e animações
 * ✓ Design responsivo (funciona em celular e computador)
 * =====================================================
 */
include 'configuracoes.php';
requireLogin(); // Só acessível se logado

// ←←← DADOS DOS PACOTES (para busca, filtros e modal) ←→→
$pacotes = array(
    array(
        'id' => 'classico',
        'nome' => 'Angola Clássica',
        'tipo' => 'Cultural',
        'duracao' => 7,
        'preco' => 1200000,
        'descricao' => 'Luanda, Malanje, Huíla e Benguela em 7 dias. Experiência completa da diversidade angolana.',
        'imagem' => 'assets/pacotes/angola-classica.jpg',
        'itinerario' => 'Dia 1: Chegada em Luanda. Dia 2: Miradouro da Lua e cidade. Dia 3: Voo para Malanje, Quedas de Kalandula. Dia 4: Parque do Cangandala. Dia 5: Voo para Lubango, Tundavala. Dia 6: Serra da Leba e retorno a Benguela. Dia 7: Praia da Baía Azul e partida.',
        'inclusoes' => 'Voos domésticos, hospedagem em hotéis 3-4 estrelas, café da manhã, guia turístico local, traslados aeroporto-hotel, seguro viagem básico.',
        'exclusoes' => 'Almoço e jantar, bebidas, gorjetas, gastos pessoais, vistos e vacinas.',
        'destinos' => array('Luanda', 'Malanje', 'Huíla', 'Benguela'),
        'dificuldade' => 'Fácil',
        'grupo_max' => 12,
        'destaque' => true
    ),
    array(
        'id' => 'safari',
        'nome' => 'Safári na Natureza',
        'tipo' => 'Aventura',
        'duracao' => 5,
        'preco' => 950000,
        'descricao' => 'Explore o Parque da Kissama com guia especializado. Safári fotográfico e observação de vida selvagem.',
        'imagem' => 'assets/pacotes/safari-natureza.jpg',
        'itinerario' => 'Dia 1: Chegada em Luanda e traslado ao lodge. Dia 2: Safári matinal no Parque da Kissama. Dia 3: Observação de aves e caminhada guiada. Dia 4: Safári ao pôr do sol. Dia 5: Café da manhã e partida.',
        'inclusoes' => 'Hospedagem em lodge ecológico, todas as refeições, guia especializado em vida selvagem, veículo 4x4 para safári, binóculos para observação, seguro viagem.',
        'exclusoes' => 'Voos internacionais, bebidas alcoólicas, gorjetas, equipamentos fotográficos profissionais.',
        'destinos' => array('Luanda', 'Kissama', 'Cuando Cubango'),
        'dificuldade' => 'Médio',
        'grupo_max' => 8,
        'destaque' => true
    ),
    array(
        'id' => 'praia',
        'nome' => 'Praias e Relaxamento',
        'tipo' => 'Relax',
        'duracao' => 7,
        'preco' => 750000,
        'descricao' => '7 dias nas praias de Benguela e Namibe. Sol, mar e gastronomia à beira-mar.',
        'imagem' => 'assets/pacotes/praias-relax.jpg',
        'itinerario' => 'Dia 1: Chegada em Benguela. Dia 2-3: Baía Azul e Praia Morena. Dia 4: Traslado para Namibe. Dia 5-6: Tômbua e deserto costeiro. Dia 7: Último dia de praia e partida.',
        'inclusoes' => 'Hospedagem em resorts à beira-mar, café da manhã e jantar, traslados, atividades de praia (caiaque, stand-up paddle), seguro viagem.',
        'exclusoes' => 'Voos, almoço, bebidas, spa e massagens, gastos pessoais.',
        'destinos' => array('Benguela', 'Namibe', 'Baía Azul'),
        'dificuldade' => 'Fácil',
        'grupo_max' => 20,
        'destaque' => false
    ),
    array(
        'id' => 'cultural',
        'nome' => 'Rota Cultural Angolana',
        'tipo' => 'Cultural',
        'duracao' => 10,
        'preco' => 1800000,
        'descricao' => 'Imersão na cultura angolana: música, dança, artesanato e tradições de norte a sul.',
        'imagem' => 'assets/pacotes/rota-cultural.jpg',
        'itinerario' => 'Dia 1-2: Luanda e cultura urbana. Dia 3-4: Uíge e artesanato bakongo. Dia 5-6: Malanje e tradições. Dia 7-8: Huambo e Huíla. Dia 9-10: Namibe e cultura herero.',
        'inclusoes' => 'Todos os voos internos, hospedagem, todas as refeições, guias culturais locais, ingressos para festivais e museus, workshop de artesanato.',
        'exclusoes' => 'Voos internacionais, bebidas alcoólicas, compras pessoais, gorjetas extras.',
        'destinos' => array('Luanda', 'Uíge', 'Malanje', 'Huambo', 'Huíla', 'Namibe'),
        'dificuldade' => 'Médio',
        'grupo_max' => 15,
        'destaque' => true
    ),
    array(
        'id' => 'aventura',
        'nome' => 'Aventura no Deserto',
        'tipo' => 'Aventura',
        'duracao' => 6,
        'preco' => 1100000,
        'descricao' => 'Deserto do Namibe, falésias de Tômbua e Parque Iona. Para quem busca emoção e paisagens únicas.',
        'imagem' => 'assets/pacotes/aventura-deserto.jpg',
        'itinerario' => 'Dia 1: Chegada no Namibe. Dia 2: Trilha nas falésias. Dia 3-4: Parque Iona e safári fotográfico. Dia 5: Dunas e pôr do sol no deserto. Dia 6: Retorno e partida.',
        'inclusoes' => 'Hospedagem em acampamento ecológico e lodge, todas as refeições, guia de aventura, equipamento de trekking, veículo 4x4, seguro aventura.',
        'exclusoes' => 'Voos, bebidas, equipamentos pessoais de camping, gorjetas.',
        'destinos' => array('Namibe', 'Tômbua', 'Parque Iona'),
        'dificuldade' => 'Difícil',
        'grupo_max' => 10,
        'destaque' => false
    ),
    array(
        'id' => 'gastronomia',
        'nome' => 'Rota Gastronômica',
        'tipo' => 'Gastronomia',
        'duracao' => 5,
        'preco' => 850000,
        'descricao' => 'Descubra os sabores de Angola: de mercados locais a restaurantes premiados.',
        'imagem' => 'assets/pacotes/rota-gastronomica.jpg',
        'itinerario' => 'Dia 1: Mercado de Luanda e aula de culinária. Dia 2: Restaurante tradicional em Benguela. Dia 3: Pesca e preparo de mufete. Dia 4: Degustação em Namibe. Dia 5: Encerramento com jantar de gala.',
        'inclusoes' => 'Hospedagem, todas as refeições, aulas de culinária com chefs locais, degustações guiadas, traslados, seguro viagem.',
        'exclusoes' => 'Voos, bebidas alcoólicas premium, compras em mercados, gorjetas.',
        'destinos' => array('Luanda', 'Benguela', 'Namibe'),
        'dificuldade' => 'Fácil',
        'grupo_max' => 12,
        'destaque' => false
    )
);
?>

<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= bin2hex(random_bytes(32)) ?>">
    <title>Pacotes de Viagem - Portal de Turismo de Angola</title>
    <meta name="description" content="Escolha o pacote ideal para sua aventura em Angola: cultural, aventura, praia ou gastronomia.">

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
            background:#f9fafb; 
            color:#1e293b; 
            scroll-behavior:smooth;
            transition: background 0.3s, color 0.3s;
        }
        
        /* ===== TEMA ESCURO ===== */
        [data-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }
        [data-theme="dark"] .package-card,
        [data-theme="dark"] .modal-content,
        [data-theme="dark"] .search-results,
        [data-theme="dark"] .compare-bar {
            background: #1e293b !important;
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .card-title,
        [data-theme="dark"] .section-title,
        [data-theme="dark"] .price {
            color: #a7f3d0 !important;
        }
        [data-theme="dark"] .badge-exclusive {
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
        
        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(rgba(0,30,25,0.7), rgba(0,30,25,0.7)), url('assets/pacotes/hero-pacotes.jpg');
            background-size: cover;
            background-position: center;
            height: 40vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }
        @media (max-width: 768px) { .hero { height: 30vh; } }
        .hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        @media (max-width: 768px) { .hero h1 { font-size: 1.8rem; } }
        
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
        
        /* ===== FILTROS DE TIPO ===== */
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
        
        /* ===== CARDS DE PACOTES ===== */
        .package-card { 
            border:none; 
            border-radius:16px; 
            overflow:hidden; 
            box-shadow:0 6px 15px rgba(0,0,0,0.08); 
            transition:transform 0.3s,box-shadow 0.3s; 
            height:100%; 
            background:white; 
            display:flex;
            flex-direction:column;
        }
        .package-card:hover { 
            transform:translateY(-8px); 
            box-shadow:0 12px 25px rgba(0,0,0,0.15); 
        }
        .card-img-wrapper {
            position: relative;
        }
        .card-img-top { 
            height:200px; 
            object-fit:cover; 
            transition:transform 0.5s; 
            width:100%; 
        }
        @media(max-width:576px){.card-img-top{height:160px}}
        .package-card:hover .card-img-top { 
            transform:scale(1.05); 
        }
        .badge-exclusive { 
            position:absolute;
            top:15px;
            right:15px;
            background:var(--accent); 
            color:var(--primary); 
            font-weight:700; 
            padding:0.2rem 0.6rem; 
            border-radius:20px;
            font-size:0.85rem;
            z-index:10;
        }
        .card-body { 
            padding:1.5rem; 
            flex-grow:1; 
            display:flex;
            flex-direction:column;
        }
        @media(max-width:576px){.card-body{padding:1rem}}
        .card-title { 
            color:var(--primary); 
            margin-bottom:0.5rem; 
            font-size:1.3rem; 
            font-weight:700; 
        }
        .package-meta {
            display:flex;
            gap:1rem;
            margin:0.5rem 0;
            font-size:0.9rem;
            color:#64748b;
        }
        .package-meta i {
            color:var(--secondary);
            margin-right:4px;
        }
        .price { 
            font-weight:800; 
            color:var(--accent);
            font-size:1.3rem;
        }
        .package-actions {
            margin-top:auto;
            display:flex;
            gap:0.5rem;
            flex-wrap:wrap;
        }
        .btn-favorite {
            background:none;
            border:2px solid var(--secondary);
            color:var(--secondary);
            padding:0.4rem 0.8rem;
            border-radius:8px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.2s;
        }
        .btn-favorite:hover, .btn-favorite.active {
            background:var(--secondary);
            color:white;
        }
        .btn-compare {
            background:none;
            border:2px solid var(--accent);
            color:var(--accent);
            padding:0.4rem 0.8rem;
            border-radius:8px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.2s;
        }
        .btn-compare:hover, .btn-compare.active {
            background:var(--accent);
            color:var(--primary);
        }
        .btn-book {
            background:var(--secondary);
            color:white;
            border:none;
            padding:0.4rem 1rem;
            border-radius:8px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.2s;
        }
        .btn-book:hover {
            background:var(--primary);
        }
        
        /* ===== BARRA DE COMPARAÇÃO ===== */
        .compare-bar {
            position:fixed;
            bottom:0;
            left:0;
            right:0;
            background:white;
            box-shadow:0 -2px 15px rgba(0,0,0,0.1);
            padding:1rem 2rem;
            z-index:1000;
            display:none;
        }
        .compare-bar.show {
            display:flex;
            align-items:center;
            justify-content:space-between;
        }
        .compare-items {
            display:flex;
            gap:1rem;
            align-items:center;
        }
        .compare-item {
            background:var(--light);
            padding:0.5rem 1rem;
            border-radius:8px;
            font-size:0.9rem;
            display:flex;
            align-items:center;
            gap:0.5rem;
        }
        .compare-item .remove {
            cursor:pointer;
            color:#ef4444;
        }
        .btn-compare-final {
            background:var(--accent);
            color:var(--primary);
            border:none;
            padding:0.5rem 1.5rem;
            border-radius:8px;
            font-weight:700;
            cursor:pointer;
        }
        
        /* ===== MODAL DE DETALHES DO PACOTE ===== */
        .modal-package-img {
            height:250px;
            object-fit:cover;
            border-radius:12px;
            margin-bottom:1rem;
        }
        .modal-info-box {
            background:var(--light);
            padding:1rem;
            border-radius:8px;
            margin:1rem 0;
            border-left:4px solid var(--accent);
        }
        [data-theme="dark"] .modal-info-box {
            background:#0f172a;
        }
        .modal-info-box h6 {
            color:var(--primary);
            margin-bottom:0.5rem;
        }
        [data-theme="dark"] .modal-info-box h6 {
            color:#a7f3d0;
        }
        .modal-info-box ul {
            margin:0;
            padding-left:1.2rem;
        }
        .modal-info-box li {
            margin-bottom:0.3rem;
        }
        .itinerary-day {
            background:var(--light);
            padding:0.8rem;
            border-radius:8px;
            margin:0.5rem 0;
        }
        [data-theme="dark"] .itinerary-day {
            background:#0f172a;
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
        
        /* ===== RESPONSIVO SIMPLES ===== */
        @media(max-width:991px){
            .navbar-nav { align-items:flex-start !important; }
            .search-container { order:3; width:100%; margin-top:1rem; }
            #google_translate_element { order:4; margin:0.5rem 0; }
            .filter-buttons { flex-direction: column; align-items: center; }
            .filter-btn { width: 100%; max-width: 200px; }
            .compare-bar { flex-direction: column; gap: 1rem; padding: 1rem; }
            .compare-items { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>

<!-- Mensagem Toast (aparece no canto) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="fas fa-check me-2"></i><span id="toastMessage">Ação realizada!</span></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- Modal de Detalhes do Pacote -->
<div class="modal fade" id="packageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPackageTitle">...</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalPackageBody">
                <!-- Conteúdo carregado via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <a href="#" id="modalBookNow" class="btn btn-primary-modern">
                    <i class="fas fa-calendar-check me-1"></i> Reservar Agora
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Barra de Comparação (fixa no rodapé) -->
<div class="compare-bar" id="compareBar">
    <div class="compare-items" id="compareItems">
        <!-- Itens adicionados via JavaScript -->
    </div>
    <div>
        <button class="btn btn-compare-final" onclick="showCompareModal()">
            <i class="fas fa-balance-scale me-1"></i> Comparar (<span id="compareCount">0</span>/3)
        </button>
        <button class="btn btn-sm btn-outline-secondary ms-2" onclick="clearCompare()">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- Barra de Navegação (menu) -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/logo.png" alt="Logotipo">
      <span>Portal de Turismo</span>
    </a>
    
   
    
    <!-- Itens do menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="provincias.php">Províncias</a></li>
        
        <!-- Barra de Pesquisa -->
        <li class="nav-item my-2 my-lg-0 ms-lg-3">
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" id="globalSearch" placeholder="Buscar pacotes...">
                <div class="search-results" id="searchResults"></div>
            </div>
        </li>

        <!-- Google Translate -->
        <li class="nav-item ms-2"><div id="google_translate_element"></div></li>

        
        <!-- Perfil do Usuário -->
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
                <li><a class="dropdown-item" href="minhas-estrelas.php"><i class="fas fa-star me-2"></i> Meus Favoritos</a></li>
                <li><a class="dropdown-item" href="reservas.php"><i class="fas fa-calendar-check me-2"></i> Minhas Reservas</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sair</a></li>
            </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Pacotes de Viagem Exclusivos</h1>
    <p class="lead">Escolha a aventura perfeita para explorar Angola com conforto e segurança.</p>
  </div>
</section>

<!-- Conteúdo Principal -->
<div class="container">
  
  <!-- Título e Filtros -->
  <h2 class="section-title">Nossos Pacotes</h2>
  
  <!-- Botões de Filtro por Tipo -->
  <div class="filter-buttons">
    <button class="filter-btn active" data-filter="all">Todos</button>
    <button class="filter-btn" data-filter="cultural">Cultural</button>
    <button class="filter-btn" data-filter="aventura">Aventura</button>
    <button class="filter-btn" data-filter="relax">Relax</button>
    <button class="filter-btn" data-filter="gastronomia">Gastronomia</button>
  </div>
  
  <!-- Grid de Pacotes -->
  <div class="row g-4" id="packagesGrid">
    <?php foreach($pacotes as $pacote): ?>
    <div class="col-md-6 col-lg-4 package-item" data-type="<?= strtolower(esc($pacote['tipo'])) ?>">
      <div class="package-card">
        <div class="card-img-wrapper">
            <?php if($pacote['destaque']): ?>
                <span class="badge-exclusive"><i class="fas fa-crown me-1"></i>Exclusivo</span>
            <?php endif; ?>
            <img src="<?= esc($pacote['imagem']) ?>" class="card-img-top" alt="<?= esc($pacote['nome']) ?>" onerror="this.src='https://via.placeholder.com/400x200?text=<?= urlencode($pacote['nome']) ?>'">
        </div>
        <div class="card-body">
          <h5 class="card-title"><?= esc($pacote['nome']) ?></h5>
          <span class="badge bg-light text-dark mb-2"><i class="fas fa-tag me-1"></i><?= esc($pacote['tipo']) ?></span>
          <div class="package-meta">
            <span><i class="fas fa-clock"></i> <?= $pacote['duracao'] ?> dias</span>
            <span><i class="fas fa-users"></i> Máx. <?= $pacote['grupo_max'] ?></span>
            <span><i class="fas fa-hiking"></i> <?= esc($pacote['dificuldade']) ?></span>
          </div>
          <p class="mt-2"><?= esc($pacote['descricao']) ?></p>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="price">AOA <?= number_format($pacote['preco'], 0, ',', '.') ?></span>
          </div>
          <div class="package-actions mt-3">
            <button class="btn-favorite" onclick="toggleFavorite('<?= esc($pacote['id']) ?>')" title="Adicionar aos favoritos">
                <i class="far fa-heart"></i>
            </button>
            <button class="btn-compare" onclick="toggleCompare('<?= esc($pacote['id']) ?>', '<?= esc($pacote['nome']) ?>')" title="Comparar pacotes">
                <i class="fas fa-balance-scale"></i>
            </button>
            <button class="btn btn-outline-modern btn-sm" onclick="showPackageModal('<?= esc($pacote['id']) ?>')">
                <i class="fas fa-info-circle me-1"></i> Detalhes
            </button>
            <a href="reservas.php?pacote=<?= esc($pacote['id']) ?>" class="btn-book">
                <i class="fas fa-calendar-check me-1"></i> Reservar
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  
  <!-- Dica de Viagem -->
  <div class="tips-box mt-5 p-4" style="background:var(--light); border-radius:12px; border-left:4px solid var(--secondary);">
    <h5><i class="fas fa-lightbulb me-2"></i>Dica de Especialista</h5>
    <p class="mb-0">Reserve com pelo menos 30 dias de antecedência para garantir melhores preços e disponibilidade. Pacotes exclusivos têm vagas limitadas!</p>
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
        <a href="pacotes.php">Pacotes</a>
        <a href="contato.php">Contato</a>
      </div>
      <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
        <h5>Recursos</h5>
        <a href="reservas.php">Minhas Reservas</a>
        <a href="minhas-estrelas.php">Favoritos</a>
        <a href="dicas.php">Dicas de Viagem</a>
        <a href="faq.php">FAQ</a>
      </div>
      <div class="col-md-6 col-lg-4">
        <h5>Dicas e Novidades</h5>
        <p>Receba ofertas exclusivas de pacotes diretamente no seu celular.</p>
          </div>
          <small style="opacity:0.8;font-size:0.8rem;"><i class="fas fa-lock me-1"></i>Seus dados estão seguros. Sem spam.</small>
        </form>
      </div>
    </div>
    <hr class="my-4" style="border-color:rgba(255,255,255,0.2);">
    <div class="text-center">&copy; <?=date('Y')?> Portal de Turismo de Angola. Todos os direitos reservados.</div>
  </div>
</footer>

<!-- Scripts (apenas Bootstrap e JavaScript simples) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== DADOS DOS PACOTES (para busca e modal) =====
var pacotesData = <?=json_encode($pacotes, JSON_HEX_TAG|JSON_HEX_AMP)?>;

// ===== Variáveis globais para comparação =====
var compareList = [];
var MAX_COMPARE = 3;

// ===== FUNÇÃO: Proteger texto contra ataques (segurança) =====
function esc(str){
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ===== FUNÇÃO: Formatar preço em Kwanza =====
function formatarPreco(valor){
    return 'AOA ' + valor.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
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

// ===== FUNÇÃO: Mostrar toast =====
function showToast(msg){
    var toastEl = document.getElementById('liveToast');
    toastEl.querySelector('#toastMessage').textContent = msg;
    var toast = new bootstrap.Toast(toastEl, {delay: 2500});
    toast.show();
}

// ===== FUNÇÃO: Alternar favorito =====
function toggleFavorite(packageId){
    var favorites = JSON.parse(localStorage.getItem('pacotes_favoritos') || '[]');
    var index = favorites.indexOf(packageId);
    
    if(index === -1){
        favorites.push(packageId);
        showToast('Pacote adicionado aos favoritos! ❤️');
    } else {
        favorites.splice(index, 1);
        showToast('Pacote removido dos favoritos.');
    }
    
    localStorage.setItem('pacotes_favoritos', JSON.stringify(favorites));
    
    // Atualizar ícone visualmente
    var btn = event.currentTarget;
    btn.classList.toggle('active');
    var icon = btn.querySelector('i');
    icon.className = favorites.indexOf(packageId) !== -1 ? 'fas fa-heart' : 'far fa-heart';
}

// ===== FUNÇÃO: Alternar comparação =====
function toggleCompare(packageId, packageName){
    var index = compareList.findIndex(p => p.id === packageId);
    
    if(index === -1){
        // Adicionar
        if(compareList.length >= MAX_COMPARE){
            showToast('Você só pode comparar até ' + MAX_COMPARE + ' pacotes.');
            return;
        }
        compareList.push({id: packageId, nome: packageName});
        showToast('Pacote adicionado para comparação.');
    } else {
        // Remover
        compareList.splice(index, 1);
        showToast('Pacote removido da comparação.');
    }
    
    updateCompareBar();
    
    // Atualizar botão visualmente
    var btn = event.currentTarget;
    btn.classList.toggle('active');
}

// ===== FUNÇÃO: Atualizar barra de comparação =====
function updateCompareBar(){
    var bar = document.getElementById('compareBar');
    var itemsContainer = document.getElementById('compareItems');
    var countSpan = document.getElementById('compareCount');
    
    countSpan.textContent = compareList.length;
    
    if(compareList.length > 0){
        bar.classList.add('show');
        itemsContainer.innerHTML = compareList.map(function(p){
            return '<div class="compare-item">'+
                '<i class="fas fa-check-circle text-success"></i>'+
                '<span>'+esc(p.nome)+'</span>'+
                '<span class="remove" onclick="removeFromCompare(\''+p.id+'\')"><i class="fas fa-times"></i></span>'+
            '</div>';
        }).join('');
    } else {
        bar.classList.remove('show');
    }
}

// ===== FUNÇÃO: Remover da comparação =====
function removeFromCompare(packageId){
    var index = compareList.findIndex(p => p.id === packageId);
    if(index !== -1){
        compareList.splice(index, 1);
        updateCompareBar();
        
        // Atualizar botão no card
        var btns = document.querySelectorAll('.btn-compare');
        btns.forEach(function(btn){
            if(btn.getAttribute('onclick').indexOf(packageId) !== -1){
                btn.classList.remove('active');
            }
        });
    }
}

// ===== FUNÇÃO: Limpar comparação =====
function clearCompare(){
    compareList = [];
    updateCompareBar();
    
    // Resetar todos os botões
    document.querySelectorAll('.btn-compare').forEach(function(btn){
        btn.classList.remove('active');
    });
    
    showToast('Comparação limpa.');
}

// ===== FUNÇÃO: Mostrar modal de comparação =====
function showCompareModal(){
    if(compareList.length < 2){
        showToast('Selecione pelo menos 2 pacotes para comparar.');
        return;
    }
    
    // Criar conteúdo da comparação
    var html = '<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Característica</th>';
    compareList.forEach(function(p){
        html += '<th>'+esc(p.nome)+'</th>';
    });
    html += '</tr></thead><tbody>';
    
    // Adicionar linhas de comparação
    var comparacoes = [
        {label: 'Tipo', key: 'tipo'},
        {label: 'Duração', key: 'duracao', format: function(v){return v+' dias';}},
        {label: 'Preço', key: 'preco', format: formatarPreco},
        {label: 'Dificuldade', key: 'dificuldade'},
        {label: 'Grupo Máximo', key: 'grupo_max', format: function(v){return v+' pessoas';}},
        {label: 'Destinos', key: 'destinos', format: function(v){return v.join(', ');}}
    ];
    
    comparacoes.forEach(function(comp){
        html += '<tr><td><strong>'+comp.label+'</strong></td>';
        compareList.forEach(function(p){
            var pacote = pacotesData.find(function(pkg){ return pkg.id === p.id; });
            var value = pacote ? pacote[comp.key] : '-';
            if(comp.format) value = comp.format(value);
            html += '<td>'+esc(value)+'</td>';
        });
        html += '</tr>';
    });
    
    html += '</tbody></table></div>';
    
    // Mostrar em um novo modal simples
    var modalHtml = '<div class="modal fade" id="compareModal" tabindex="-1"><div class="modal-dialog modal-xl"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Comparar Pacotes</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">'+html+'</div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button></div></div></div></div>';
    
    // Adicionar ao body e mostrar
    var tempDiv = document.createElement('div');
    tempDiv.innerHTML = modalHtml;
    document.body.appendChild(tempDiv.firstChild);
    
    new bootstrap.Modal(document.getElementById('compareModal')).show();
    
    // Limpar após fechar
    document.getElementById('compareModal').addEventListener('hidden.bs.modal', function(){
        this.remove();
    });
}

// ===== FUNÇÃO: Mostrar modal com detalhes do pacote =====
function showPackageModal(packageId){
    // Buscar pacote nos dados
    var pacote = pacotesData.find(function(p){ return p.id === packageId; });
    if(!pacote) return;
    
    // Preencher modal
    document.getElementById('modalPackageTitle').textContent = pacote.nome;
    
    var itineraryHtml = pacote.itinerario.split('. ').filter(function(d){return d.trim();}).map(function(day){
        return '<div class="itinerary-day"><small class="text-muted">'+esc(day)+'</small></div>';
    }).join('');
    
    document.getElementById('modalPackageBody').innerHTML = 
        '<img src="'+pacote.imagem+'" class="modal-package-img" alt="'+pacote.nome+'" onerror="this.src=\'https://via.placeholder.com/600x250?text='+encodeURIComponent(pacote.nome)+'\'">'+
        '<p class="badge-custom"><i class="fas fa-tag me-1"></i>'+pacote.tipo+'</p>'+
        '<p>'+pacote.descricao+'</p>'+
        '<div class="row mt-3">'+
            '<div class="col-6"><small><i class="fas fa-clock me-1"></i> <strong>Duração:</strong></small><br><span>'+pacote.duracao+' dias</span></div>'+
            '<div class="col-6"><small><i class="fas fa-users me-1"></i> <strong>Grupo:</strong></small><br><span>Máx. '+pacote.grupo_max+' pessoas</span></div>'+
            '<div class="col-6"><small><i class="fas fa-hiking me-1"></i> <strong>Dificuldade:</strong></small><br><span>'+pacote.dificuldade+'</span></div>'+
            '<div class="col-6"><small><i class="fas fa-money-bill me-1"></i> <strong>Preço:</strong></small><br><span class="price">'+formatarPreco(pacote.preco)+'</span></div>'+
        '</div>'+
        '<div class="modal-info-box">'+
            '<h6><i class="fas fa-map me-2"></i>Itinerário</h6>'+
            itineraryHtml+
        '</div>'+
        '<div class="modal-info-box">'+
            '<h6><i class="fas fa-check-circle me-2 text-success"></i>Incluído</h6>'+
            '<ul><li>'+pacote.inclusoes.split(',').map(function(i){return esc(i.trim());}).join('</li><li>')+'</li></ul>'+
        '</div>'+
        '<div class="modal-info-box">'+
            '<h6><i class="fas fa-times-circle me-2 text-danger"></i>Não Incluído</h6>'+
            '<ul><li>'+pacote.exclusoes.split(',').map(function(e){return esc(e.trim());}).join('</li><li>')+'</li></ul>'+
        '</div>';
    
    // Atualizar link de reserva
    document.getElementById('modalBookNow').href = 'reservas.php?pacote='+pacote.id;
    
    // Mostrar modal
    new bootstrap.Modal(document.getElementById('packageModal')).show();
}

// ===== FUNÇÃO: Buscar texto em um pacote =====
function matchSearch(pacote, query){
    query = query.toLowerCase();
    if(pacote.nome && pacote.nome.toLowerCase().indexOf(query) >= 0) return true;
    if(pacote.tipo && pacote.tipo.toLowerCase().indexOf(query) >= 0) return true;
    if(pacote.descricao && pacote.descricao.toLowerCase().indexOf(query) >= 0) return true;
    if(pacote.destinos && pacote.destinos.some(function(d){ return d.toLowerCase().indexOf(query) >= 0; })) return true;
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
    
    // ===== Carregar favoritos salvos =====
    var favorites = JSON.parse(localStorage.getItem('pacotes_favoritos') || '[]');
    document.querySelectorAll('.btn-favorite').forEach(function(btn){
        var packageId = btn.getAttribute('onclick').match(/'([^']+)'/)[1];
        if(favorites.indexOf(packageId) !== -1){
            btn.classList.add('active');
            btn.querySelector('i').className = 'fas fa-heart';
        }
    });
    
    // ===== FILTROS DE TIPO =====
    var filterBtns = document.querySelectorAll('.filter-btn');
    var packageItems = document.querySelectorAll('.package-item');
    
    filterBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
            // Remover classe active de todos
            filterBtns.forEach(function(b){ b.classList.remove('active'); });
            // Adicionar ao clicado
            this.classList.add('active');
            
            var filter = this.getAttribute('data-filter');
            
            // Filtrar cards
            packageItems.forEach(function(item){
                var type = item.getAttribute('data-type');
                
                if(filter === 'all' || type.includes(filter)){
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
            
            // 🔍 Buscar nos pacotes
            for(var i=0; i<pacotesData.length; i++){
                var p = pacotesData[i];
                if(matchSearch(p, query)){
                    results.push({
                        id: p.id,
                        titulo: p.nome,
                        descricao: p.tipo + ' • ' + p.duracao + ' dias',
                        preco: formatarPreco(p.preco),
                        icon: 'fa-suitcase',
                        color: '#06b6d4'
                    });
                }
            }
            
            // 📊 Mostrar resultados na tela
            if(results.length > 0){
                var html = '';
                var limit = Math.min(results.length, 8);
                
                for(var r=0; r<limit; r++){
                    var item = results[r];
                    html += '<div class="search-item" onclick="showPackageModal(\''+item.id+'\')">'+
                        '<div class="search-item-icon" style="background:'+item.color+'"><i class="fas '+item.icon+'"></i></div>'+
                        '<div class="search-item-content">'+
                            '<div class="search-item-title">'+esc(item.titulo)+'</div>'+
                            '<div class="search-item-desc">'+esc(item.descricao)+' • '+item.preco+'</div>'+
                        '</div>'+
                    '</div>';
                }
                
                searchResults.innerHTML = html;
                searchResults.classList.add('show');
            } else {
                searchResults.innerHTML = '<div class="search-no-results"><i class="fas fa-search me-2"></i>Nenhum pacote encontrado</div>';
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
    
    // ===== NEWSLETTER =====
    var newsletterForm = document.getElementById('newsletterForm');
    if(newsletterForm){
        newsletterForm.addEventListener('submit', function(e){
            e.preventDefault();
            var email = document.getElementById('newsletterEmail').value;
            if(email && email.indexOf('@') > 0){
                showToast('Obrigado por se inscrever! 🎉');
                newsletterForm.reset();
            } else {
                alert('Por favor, insira um email válido.');
            }
        });
    }
});
</script>
</body>
</html>