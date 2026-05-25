<?php
include 'configuracoes.php';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= bin2hex(random_bytes(32)) ?>">
    <title>Províncias de Angola - Portal de Turismo de Angola</title>
    <meta name="description" content="Descubra as 18 províncias de Angola: Luanda, Malanje, Huíla, Benguela e muito mais.">

    <!-- Bootstrap CSS (você conhece) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@700:800&display=swap" rel="stylesheet">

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
            background: linear-gradient(rgba(0,30,25,0.85), rgba(0,30,25,0.85)), url('assets/hero.jpg');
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
        
        /* ===== FILTROS DE REGIÃO ===== */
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
        
        /* ===== CARDS DE PROVÍNCIAS ===== */
        .province-card { 
            border:none; 
            border-radius:16px; 
            overflow:hidden; 
            box-shadow:0 6px 15px rgba(0,0,0,0.08); 
            transition:transform 0.3s,box-shadow 0.3s; 
            height:100%; 
            background:white; 
            cursor:pointer;
            text-decoration:none;
            color:inherit;
            display:block;
        }
        .province-card:hover { 
            transform:translateY(-8px); 
            box-shadow:0 12px 25px rgba(0,0,0,0.15); 
        }
        .card-img-top { 
            height:200px; 
            object-fit:cover; 
            transition:transform 0.5s; 
            width:100%; 
        }
        @media(max-width:576px){.card-img-top{height:160px}}
        .province-card:hover .card-img-top { 
            transform:scale(1.05); 
        }
        .card-body { 
            padding:1.5rem; 
            flex-grow:1; 
        }
        @media(max-width:576px){.card-body{padding:1rem}}
        .card-title { 
            color:var(--primary); 
            margin-bottom:0.8rem; 
            font-size:1.35rem; 
            font-weight:700; 
        }
        @media(max-width:576px){.card-title{font-size:1.1rem}}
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
        
        /* ===== MODAL DE DETALHES ===== */
        .modal-province-img {
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .modal-province-info {
            background: var(--light);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .modal-province-info h6 {
            color: var(--primary);
            margin-bottom: 0.5rem;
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
            <div class="toast-body"><i class="fas fa-info-circle me-2"></i>Província selecionada!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- Modal de Detalhes da Província -->
<div class="modal fade" id="provinceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProvinceTitle">...</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalProvinceBody">
                <!-- Conteúdo carregado via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <a href="#" id="modalSeeDestinos" class="btn btn-primary-modern">Ver Destinos</a>
            </div>
        </div>
    </div>
</div>

<!-- Barra de Navegação (menu) -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/logo.png" alt="Logotipo">
      <span>Portal de Turismo</span>
    </a>
    
    <!-- Botão menu mobile (Bootstrap padrão) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <!-- Itens do menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link" href="destinos.php">Destinos</a></li>
     
        <!-- Barra de Pesquisa -->
        <li class="nav-item my-2 my-lg-0 ms-lg-3">
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" id="globalSearch" placeholder="Buscar províncias...">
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
    <h1>As Províncias de Angola</h1>
    <p class="lead">Cada uma com sua história, paisagens únicas e cultura vibrante.</p>
  </div>
</section>

<!-- Conteúdo Principal -->
<div class="container">
  
  <!-- Título e Filtros -->
  <h2 class="section-title">Explore por Província</h2>
  
  <!-- Botões de Filtro por Região/Tipo -->
  <div class="filter-buttons">
    <button class="filter-btn active" data-filter="all">Todas</button>
    <button class="filter-btn" data-filter="litoral">Litoral</button>
    <button class="filter-btn" data-filter="interior">Interior</button>
    <button class="filter-btn" data-filter="natureza">Natureza</button>
    <button class="filter-btn" data-filter="cultura">Cultura</button>
    <button class="filter-btn" data-filter="aventura">Aventura</button>
  </div>
  
  <!-- Grid de Províncias -->
  <div class="row g-4" id="provincesGrid">
    
    <!-- Luanda -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral cultura">
      <div class="province-card" onclick="showProvinceModal('luanda')">
        <img src="assets/provincias/luanda.png" class="card-img-top" alt="Luanda" onerror="this.src='https://via.placeholder.com/400x200?text=Luanda'">
        <div class="card-body">
          <h5 class="card-title">Luanda</h5>
          <span class="badge-custom"><i class="fas fa-city me-1"></i>Capital</span>
          <p class="mt-2">Capital vibrante com praias urbanas, Fortaleza de São Miguel, Mercado Roque Santeiro e vida noturna agitada.</p>
        </div>
      </div>
    </div>
    
    <!-- Bengo -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral natureza">
      <div class="province-card" onclick="showProvinceModal('bengo')">
        <img src="assets/provincias/bengo.jpg" class="card-img-top" alt="Bengo" onerror="this.src='https://via.placeholder.com/400x200?text=Bengo'">
        <div class="card-body">
          <h5 class="card-title">Bengo</h5>
          <span class="badge-custom"><i class="fas fa-tree me-1"></i>Natureza</span>
          <p class="mt-2">Reserva Natural do Mangue Grande, Rio Cuanza e ecoturismo. Ideal para observação de aves e canoagem.</p>
        </div>
      </div>
    </div>
    
    <!-- Benguela -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral cultura">
      <div class="province-card" onclick="showProvinceModal('benguela')">
        <img src="assets/provincias/benguela.jpg" class="card-img-top" alt="Benguela" onerror="this.src='https://via.placeholder.com/400x200?text=Benguela'">
        <div class="card-body">
          <h5 class="card-title">Benguela</h5>
          <span class="badge-custom"><i class="fas fa-umbrella-beach me-1"></i>Praias</span>
          <p class="mt-2">Baía Azul, Praia Morena e comboios históricos. Gastronomia à base de peixe fresco em restaurantes acessíveis.</p>
        </div>
      </div>
    </div>
    
    <!-- Bié -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior cultura">
      <div class="province-card" onclick="showProvinceModal('bie')">
        <img src="assets/provincias/Bié.png" class="card-img-top" alt="Bié" onerror="this.src='https://via.placeholder.com/400x200?text=Bié'">
        <div class="card-body">
          <h5 class="card-title">Bié</h5>
          <span class="badge-custom"><i class="fas fa-mountain me-1"></i>Planalto</span>
          <p class="mt-2">Planalto central com clima ameno e rica cultura ovimbundu. Centro espiritual e agrícola do país.</p>
        </div>
      </div>
    </div>
    
    <!-- Cabinda -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral natureza">
      <div class="province-card" onclick="showProvinceModal('cabinda')">
        <img src="assets/provincias/cabinda.jpg" class="card-img-top" alt="Cabinda" onerror="this.src='https://via.placeholder.com/400x200?text=Cabinda'">
        <div class="card-body">
          <h5 class="card-title">Cabinda</h5>
          <span class="badge-custom"><i class="fas fa-oil-can me-1"></i>Petróleo</span>
          <p class="mt-2">Enclave com praias virgens e a exuberante Floresta de Mayombe. Rica em biodiversidade e recursos naturais.</p>
        </div>
      </div>
    </div>
    
    <!-- Cuando Cubango -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza aventura">
      <div class="province-card" onclick="showProvinceModal('cuando_cubango')">
        <img src="assets/provincias/cuando Cubango.jpg" class="card-img-top" alt="Cuando Cubango" onerror="this.src='https://via.placeholder.com/400x200?text=Cuando+Cubango'">
        <div class="card-body">
          <h5 class="card-title">Cuando Cubango</h5>
          <span class="badge-custom"><i class="fas fa-paw me-1"></i>Safári</span>
          <p class="mt-2">Savanas infinitas e vida selvagem. Reintrodução de elefantes, girafas e antílopes em seu habitat natural.</p>
        </div>
      </div>
    </div>
    
    <!-- Cuanza Norte -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza">
      <div class="province-card" onclick="showProvinceModal('cuanza_norte')">
        <img src="assets/provincias/cuanza Norte.png" class="card-img-top" alt="Cuanza Norte" onerror="this.src='https://via.placeholder.com/400x200?text=Cuanza+Norte'">
        <div class="card-body">
          <h5 class="card-title">Cuanza Norte</h5>
          <span class="badge-custom"><i class="fas fa-water me-1"></i>Rios</span>
          <p class="mt-2">Vale do Rio Cuanza, agricultura e acesso norte às Quedas de Kalandula. Rota histórica da colonização.</p>
        </div>
      </div>
    </div>
    
    <!-- Cuanza Sul -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral cultura">
      <div class="province-card" onclick="showProvinceModal('cuanza_sul')">
        <img src="assets/provincias/cuanza Sul.jpeg" class="card-img-top" alt="Cuanza Sul" onerror="this.src='https://via.placeholder.com/400x200?text=Cuanza+Sul'">
        <div class="card-body">
          <h5 class="card-title">Cuanza Sul</h5>
          <span class="badge-custom"><i class="fas fa-seedling me-1"></i>Agricultura</span>
          <p class="mt-2">Solo fértil, tradições agrícolas e Porto Amboim. Praias tranquilas e culinária local autêntica.</p>
        </div>
      </div>
    </div>
    
    <!-- Cunene -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza aventura">
      <div class="province-card" onclick="showProvinceModal('cunene')">
        <img src="assets/provincias/cunene.jpg" class="card-img-top" alt="Cunene" onerror="this.src='https://via.placeholder.com/400x200?text=Cunene'">
        <div class="card-body">
          <h5 class="card-title">Cunene</h5>
          <span class="badge-custom"><i class="fas fa-border-all me-1"></i>Fronteira</span>
          <p class="mt-2">Fronteira com a Namíbia, extensão do Deserto do Namibe e rica cultura herero. Paisagens áridas únicas.</p>
        </div>
      </div>
    </div>
    
    <!-- Huambo -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior cultura">
      <div class="province-card" onclick="showProvinceModal('huambo')">
        <img src="assets/provincias/huambo.jpg" class="card-img-top" alt="Huambo" onerror="this.src='https://via.placeholder.com/400x200?text=Huambo'">
        <div class="card-body">
          <h5 class="card-title">Huambo</h5>
          <span class="badge-custom"><i class="fas fa-landmark me-1"></i>Cultura</span>
          <p class="mt-2">Cidade histórica com Estação do Caminho de Ferro preservada. Coração político e cultural do planalto central.</p>
        </div>
      </div>
    </div>
    
    <!-- Huíla -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza aventura">
      <div class="province-card" onclick="showProvinceModal('huila')">
        <img src="assets/provincias/huila.jpg" class="card-img-top" alt="Huíla" onerror="this.src='https://via.placeholder.com/400x200?text=Huíla'">
        <div class="card-body">
          <h5 class="card-title">Huíla</h5>
          <span class="badge-custom"><i class="fas fa-mountain me-1"></i>Montanhas</span>
          <p class="mt-2">Miradouro da Tundavala, Serra da Leba e Lubango. Clima fresco o ano todo — perfeito para trekking e fotografia.</p>
        </div>
      </div>
    </div>
    
    <!-- Lunda Norte -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza">
      <div class="province-card" onclick="showProvinceModal('lunda_norte')">
        <img src="assets/provincias/Lunda Norte.jpg" class="card-img-top" alt="Lunda Norte" onerror="this.src='https://via.placeholder.com/400x200?text=Lunda+Norte'">
        <div class="card-body">
          <h5 class="card-title">Lunda Norte</h5>
          <span class="badge-custom"><i class="fas fa-gem me-1"></i>Diamantes</span>
          <p class="mt-2">Centro diamantífero, Rio Cuango e florestas exuberantes. Visitas guiadas às minas com autorização prévia.</p>
        </div>
      </div>
    </div>
    
    <!-- Lunda Sul -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior cultura">
      <div class="province-card" onclick="showProvinceModal('lunda_sul')">
        <img src="assets/provincias/Lunda Sul.jpg" class="card-img-top" alt="Lunda Sul" onerror="this.src='https://via.placeholder.com/400x200?text=Lunda+Sul'">
        <div class="card-body">
          <h5 class="card-title">Lunda Sul</h5>
          <span class="badge-custom"><i class="fas fa-industry me-1"></i>Mineração</span>
          <p class="mt-2">Extração de diamantes, cultura chokwe e os Rios Kwango e Kasai. Zona de grande interesse geológico.</p>
        </div>
      </div>
    </div>
    
    <!-- Malanje -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza aventura">
      <div class="province-card" onclick="showProvinceModal('malanje')">
        <img src="assets/provincias/malanje.jpg" class="card-img-top" alt="Malanje" onerror="this.src='https://via.placeholder.com/400x200?text=Malanje'">
        <div class="card-body">
          <h5 class="card-title">Malanje</h5>
          <span class="badge-custom"><i class="fas fa-water me-1"></i>Natureza</span>
          <p class="mt-2">Terra das majestosas Quedas de Kalandula e do Parque Nacional do Cangandala. Paraíso do ecoturismo.</p>
        </div>
      </div>
    </div>
    
    <!-- Moxico -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior aventura">
      <div class="province-card" onclick="showProvinceModal('moxico')">
        <img src="assets/provincias/Moxico.jpg" class="card-img-top" alt="Moxico" onerror="this.src='https://via.placeholder.com/400x200?text=Moxico'">
        <div class="card-body">
          <h5 class="card-title">Moxico</h5>
          <span class="badge-custom"><i class="fas fa-seedling me-1"></i>Savana</span>
          <p class="mt-2">Território vasto banhado pelo Rio Zambeze e rica cultura lunda. Ideal para turismo de aventura.</p>
        </div>
      </div>
    </div>
    
    <!-- Namibe -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral natureza aventura">
      <div class="province-card" onclick="showProvinceModal('namibe')">
        <img src="assets/provincias/Namibe.jpg" class="card-img-top" alt="Namibe" onerror="this.src='https://via.placeholder.com/400x200?text=Namibe'">
        <div class="card-body">
          <h5 class="card-title">Namibe</h5>
          <span class="badge-custom"><i class="fas fa-sun me-1"></i>Deserto</span>
          <p class="mt-2">Deserto do Namibe, Falésias de Tômbua e Parque Iona. Único deserto costeiro da África — ideal para safáris fotográficos.</p>
        </div>
      </div>
    </div>
    
    <!-- Uíge -->
    <div class="col-md-6 col-lg-4 province-item" data-category="interior natureza cultura">
      <div class="province-card" onclick="showProvinceModal('uige')">
        <img src="assets/provincias/Uíge.jpeg" class="card-img-top" alt="Uíge" onerror="this.src='https://via.placeholder.com/400x200?text=Uíge'">
        <div class="card-body">
          <h5 class="card-title">Uíge</h5>
          <span class="badge-custom"><i class="fas fa-tree me-1"></i>Floresta</span>
          <p class="mt-2">Florestas tropicais, cachoeiras de Pungo Andongo e rica cultura bakongo. Região de tradições e artesanato.</p>
        </div>
      </div>
    </div>
    
    <!-- Zaire -->
    <div class="col-md-6 col-lg-4 province-item" data-category="litoral cultura natureza">
      <div class="province-card" onclick="showProvinceModal('zaire')">
        <img src="assets/provincias/Zaire.jpg" class="card-img-top" alt="Zaire" onerror="this.src='https://via.placeholder.com/400x200?text=Zaire'">
        <div class="card-body">
          <h5 class="card-title">Zaire</h5>
          <span class="badge-custom"><i class="fas fa-water me-1"></i>Rio Congo</span>
          <p class="mt-2">Fronteira com o Congo, Rio Congo e florestas tropicais. Berço do antigo Reino do Kongo — Patrimônio UNESCO.</p>
        </div>
      </div>
    </div>
    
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
        <h5>Links</h5>
        <a href="index.php">Início</a>
        <a href="provincias.php">Províncias</a>
        <a href="destinos.php">Destinos</a>
        <a href="pacotes.php">Pacotes</a>
      </div>
      <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
        <h5>Recursos</h5>
        <a href="gastronomia.php">Gastronomia</a>
        <a href="contato.php">Contato</a>
        <a href="login.php">Login</a>
      </div>
      <div class="col-md-6 col-lg-4">
      </div>
    </div>
    <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
    <div class="text-center">&copy; <?= date('Y') ?> Portal de Turismo de Angola. Todos os direitos reservados.</div>
  </div>
</footer>

<!-- Scripts (apenas Bootstrap e JavaScript simples) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== DADOS DAS PROVÍNCIAS (para busca e modal) =====
var provinciasData = {
    'luanda': {
        nome: 'Luanda',
        categoria: 'Capital • Litoral',
        descricao: 'Capital vibrante com praias urbanas, Fortaleza de São Miguel, Mercado Roque Santeiro e vida noturna agitada.',
        imagem: 'assets/provincias/luanda.png',
        detalhes: '<p><strong>População:</strong> ~8 milhões</p><p><strong>Clima:</strong> Tropical semiárido</p><p><strong>Atrações:</strong> Fortaleza de São Miguel, Ilha do Cabo, Mercado Roque Santeiro, Museu Nacional de Antropologia</p><p><strong>Dica:</strong> Visite a Ilha do Cabo ao pôr do sol para ver o melhor de Luanda.</p>',
        destinos: ['Miradouro da Lua', 'Kissama', 'Baía de Luanda']
    },
    'bengo': {
        nome: 'Bengo',
        categoria: 'Natureza • Litoral',
        descricao: 'Reserva Natural do Mangue Grande, Rio Cuanza e ecoturismo. Ideal para observação de aves e canoagem.',
        imagem: 'assets/provincias/bengo.jpg',
        detalhes: '<p><strong>População:</strong> ~450 mil</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Reserva do Mangue Grande, Rio Cuanza, praias tranquilas</p><p><strong>Dica:</strong> Leve binóculos para observar aves migratórias.</p>',
        destinos: ['Mangue Grande', 'Rio Cuanza']
    },
    'benguela': {
        nome: 'Benguela',
        categoria: 'Praias • Cultura',
        descricao: 'Baía Azul, Praia Morena e comboios históricos. Gastronomia à base de peixe fresco em restaurantes acessíveis.',
        imagem: 'assets/provincias/benguela.jpg',
        detalhes: '<p><strong>População:</strong> ~650 mil</p><p><strong>Clima:</strong> Tropical com influência marítima</p><p><strong>Atrações:</strong> Baía Azul, Praia Morena, Museu Ferroviário</p><p><strong>Dica:</strong> Experimente o peixe fresco nos restaurantes à beira-mar.</p>',
        destinos: ['Baía Azul', 'Praia Morena']
    },
    'bie': {
        nome: 'Bié',
        categoria: 'Planalto • Cultura',
        descricao: 'Planalto central com clima ameno e rica cultura ovimbundu. Centro espiritual e agrícola do país.',
        imagem: 'assets/provincias/Bié.png',
        detalhes: '<p><strong>População:</strong> ~1,5 milhão</p><p><strong>Clima:</strong> Tropical de altitude</p><p><strong>Atrações:</strong> Cultura ovimbundu, paisagens do planalto</p><p><strong>Dica:</strong> Visite durante festivais tradicionais para experiência cultural autêntica.</p>',
        destinos: ['Kuito', 'Andulo']
    },
    'cabinda': {
        nome: 'Cabinda',
        categoria: 'Floresta • Petróleo',
        descricao: 'Enclave com praias virgens e a exuberante Floresta de Mayombe. Rica em biodiversidade e recursos naturais.',
        imagem: 'assets/provincias/cabinda.jpg',
        detalhes: '<p><strong>População:</strong> ~800 mil</p><p><strong>Clima:</strong> Tropical úmido</p><p><strong>Atrações:</strong> Floresta de Mayombe, praias isoladas</p><p><strong>Dica:</strong> Contrate guias locais para trilhas na floresta.</p>',
        destinos: ['Mayombe', 'Praia de Tando-Zinze']
    },
    'cuando_cubango': {
        nome: 'Cuando Cubango',
        categoria: 'Safári • Vida Selvagem',
        descricao: 'Savanas infinitas e vida selvagem. Reintrodução de elefantes, girafas e antílopes em seu habitat natural.',
        imagem: 'assets/provincias/cuando Cubango.jpg',
        detalhes: '<p><strong>População:</strong> ~550 mil</p><p><strong>Clima:</strong> Semiárido</p><p><strong>Atrações:</strong> Parque Nacional do Mavinga, vida selvagem</p><p><strong>Dica:</strong> Safáris guiados são obrigatórios para segurança.</p>',
        destinos: ['Mavinga', 'Rio Cubango']
    },
    'cuanza_norte': {
        nome: 'Cuanza Norte',
        categoria: 'Rios • Agricultura',
        descricao: 'Vale do Rio Cuanza, agricultura e acesso norte às Quedas de Kalandula. Rota histórica da colonização.',
        imagem: 'assets/provincias/cuanza Norte.png',
        detalhes: '<p><strong>População:</strong> ~500 mil</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Rio Cuanza, acesso a Kalandula</p><p><strong>Dica:</strong> Combine com visita a Malanje para ver as quedas.</p>',
        destinos: ['N\'Dalatando', 'Caminho para Kalandula']
    },
    'cuanza_sul': {
        nome: 'Cuanza Sul',
        categoria: 'Agricultura • Praias',
        descricao: 'Solo fértil, tradições agrícolas e Porto Amboim. Praias tranquilas e culinária local autêntica.',
        imagem: 'assets/provincias/cuanza Sul.jpeg',
        detalhes: '<p><strong>População:</strong> ~2 milhões</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Porto Amboim, praias, agricultura</p><p><strong>Dica:</strong> Visite mercados locais para produtos frescos.</p>',
        destinos: ['Porto Amboim', 'Praias do Cuanza Sul']
    },
    'cunene': {
        nome: 'Cunene',
        categoria: 'Fronteira • Deserto',
        descricao: 'Fronteira com a Namíbia, extensão do Deserto do Namibe e rica cultura herero. Paisagens áridas únicas.',
        imagem: 'assets/provincias/cunene.jpg',
        detalhes: '<p><strong>População:</strong> ~400 mil</p><p><strong>Clima:</strong> Árido</p><p><strong>Atrações:</strong> Cultura herero, paisagens desérticas</p><p><strong>Dica:</strong> Leve água e protetor solar - o sol é intenso.</p>',
        destinos: ['Ondjiva', 'Fronteira com Namíbia']
    },
    'huambo': {
        nome: 'Huambo',
        categoria: 'Cultura • História',
        descricao: 'Cidade histórica com Estação do Caminho de Ferro preservada. Coração político e cultural do planalto central.',
        imagem: 'assets/provincias/huambo.jpg',
        detalhes: '<p><strong>População:</strong> ~2 milhões</p><p><strong>Clima:</strong> Tropical de altitude</p><p><strong>Atrações:</strong> Estação Ferroviária, Museu do Huambo</p><p><strong>Dica:</strong> Caminhe pelo centro histórico para ver a arquitetura colonial.</p>',
        destinos: ['Huambo Centro', 'Estação Ferroviária']
    },
    'huila': {
        nome: 'Huíla',
        categoria: 'Montanhas • Aventura',
        descricao: 'Miradouro da Tundavala, Serra da Leba e Lubango. Clima fresco o ano todo — perfeito para trekking e fotografia.',
        imagem: 'assets/provincias/huila.jpg',
        detalhes: '<p><strong>População:</strong> ~2,5 milhões</p><p><strong>Clima:</strong> Fresco de altitude</p><p><strong>Atrações:</strong> Tundavala, Serra da Leba, Cristo Rei</p><p><strong>Dica:</strong> Vá ao Tundavala ao amanhecer para fotos incríveis.</p>',
        destinos: ['Tundavala', 'Serra da Leba', 'Lubango']
    },
    'lunda_norte': {
        nome: 'Lunda Norte',
        categoria: 'Diamantes • Florestas',
        descricao: 'Centro diamantífero, Rio Cuango e florestas exuberantes. Visitas guiadas às minas com autorização prévia.',
        imagem: 'assets/provincias/Lunda Norte.jpg',
        detalhes: '<p><strong>População:</strong> ~900 mil</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Rio Cuango, minas de diamante</p><p><strong>Dica:</strong> Autorização especial necessária para visitar minas.</p>',
        destinos: ['Dundo', 'Rio Cuango']
    },
    'lunda_sul': {
        nome: 'Lunda Sul',
        categoria: 'Mineração • Cultura',
        descricao: 'Extração de diamantes, cultura chokwe e os Rios Kwango e Kasai. Zona de grande interesse geológico.',
        imagem: 'assets/provincias/Lunda Sul.jpg',
        detalhes: '<p><strong>População:</strong> ~550 mil</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Cultura chokwe, rios Kwango e Kasai</p><p><strong>Dica:</strong> Conheça a arte chokwe nos mercados locais.</p>',
        destinos: ['Saurimo', 'Rios Kwango e Kasai']
    },
    'malanje': {
        nome: 'Malanje',
        categoria: 'Natureza • Aventura',
        descricao: 'Terra das majestosas Quedas de Kalandula e do Parque Nacional do Cangandala. Paraíso do ecoturismo.',
        imagem: 'assets/provincias/malanje.jpg',
        detalhes: '<p><strong>População:</strong> ~1 milhão</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Quedas de Kalandula, Parque do Cangandala</p><p><strong>Dica:</strong> Visite Kalandula na estação chuvosa para ver as quedas no máximo.</p>',
        destinos: ['Quedas de Kalandula', 'Cangandala']
    },
    'moxico': {
        nome: 'Moxico',
        categoria: 'Savana • Aventura',
        descricao: 'Território vasto banhado pelo Rio Zambeze e rica cultura lunda. Ideal para turismo de aventura.',
        imagem: 'assets/provincias/Moxico.jpg',
        detalhes: '<p><strong>População:</strong> ~800 mil</p><p><strong>Clima:</strong> Tropical</p><p><strong>Atrações:</strong> Rio Zambeze, cultura lunda</p><p><strong>Dica:</strong> Contrate guias para explorar áreas remotas.</p>',
        destinos: ['Luena', 'Rio Zambeze']
    },
    'namibe': {
        nome: 'Namibe',
        categoria: 'Deserto • Aventura',
        descricao: 'Deserto do Namibe, Falésias de Tômbua e Parque Iona. Único deserto costeiro da África — ideal para safáris fotográficos.',
        imagem: 'assets/provincias/Namibe.jpg',
        detalhes: '<p><strong>População:</strong> ~500 mil</p><p><strong>Clima:</strong> Desértico costeiro</p><p><strong>Atrações:</strong> Deserto do Namibe, Parque Iona, Tômbua</p><p><strong>Dica:</strong> Leve água extra - o deserto é implacável.</p>',
        destinos: ['Deserto do Namibe', 'Parque Iona', 'Tômbua']
    },
    'uige': {
        nome: 'Uíge',
        categoria: 'Floresta • Cultura',
        descricao: 'Florestas tropicais, cachoeiras de Pungo Andongo e rica cultura bakongo. Região de tradições e artesanato.',
        imagem: 'assets/provincias/Uíge.jpeg',
        detalhes: '<p><strong>População:</strong> ~1,5 milhão</p><p><strong>Clima:</strong> Tropical úmido</p><p><strong>Atrações:</strong> Pungo Andongo, cultura bakongo</p><p><strong>Dica:</strong> Visite artesãos locais para comprar peças autênticas.</p>',
        destinos: ['Uíge Centro', 'Pungo Andongo']
    },
    'zaire': {
        nome: 'Zaire',
        categoria: 'Rio Congo • Patrimônio',
        descricao: 'Fronteira com o Congo, Rio Congo e florestas tropicais. Berço do antigo Reino do Kongo — Patrimônio UNESCO.',
        imagem: 'assets/provincias/Zaire.jpg',
        detalhes: '<p><strong>População:</strong> ~600 mil</p><p><strong>Clima:</strong> Tropical úmido</p><p><strong>Atrações:</strong> Rio Congo, sítios do Reino do Kongo</p><p><strong>Dica:</strong> Explore a história do Reino do Kongo com guias especializados.</p>',
        destinos: ['M\'banza-Kongo', 'Rio Congo']
    }
};

// ===== FUNÇÃO: Proteger texto contra ataques (segurança) =====
function esc(str){
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ===== FUNÇÃO: Mostrar modal com detalhes da província =====
function showProvinceModal(provinceId){
    var p = provinciasData[provinceId];
    if(!p) return;
    
    // Preencher modal
    document.getElementById('modalProvinceTitle').textContent = p.nome;
    document.getElementById('modalProvinceBody').innerHTML = 
        '<img src="'+p.imagem+'" class="modal-province-img" alt="'+p.nome+'" onerror="this.src=\'https://via.placeholder.com/600x250?text='+encodeURIComponent(p.nome)+'\'">'+
        '<p class="badge-custom">'+p.categoria+'</p>'+
        '<p>'+p.descricao+'</p>'+
        '<div class="modal-province-info">'+
            '<h6><i class="fas fa-info-circle me-2"></i>Mais Informações</h6>'+
            p.detalhes+
        '</div>'+
        '<h6><i class="fas fa-map-marker-alt me-2"></i>Destinos na Província</h6>'+
        '<ul class="list-unstyled">'+
            p.destinos.map(function(d){ return '<li><i class="fas fa-chevron-right me-2 text-success"></i>'+d+'</li>'; }).join('')+
        '</ul>';
    
    // Atualizar link "Ver Destinos"
    document.getElementById('modalSeeDestinos').href = 'destinos.php?provincia='+provinceId;
    
    // Mostrar modal
    new bootstrap.Modal(document.getElementById('provinceModal')).show();
    
    // Mostrar toast
    showToast();
}

// ===== FUNÇÃO: Mostrar mensagem toast =====
function showToast(){ 
    var toastEl = document.getElementById('liveToast'); 
    var toast = new bootstrap.Toast(toastEl, {delay: 2000}); 
    toast.show(); 
}

// ===== FILTROS DE REGIÃO/TIPO =====
document.addEventListener('DOMContentLoaded', function(){
    var filterBtns = document.querySelectorAll('.filter-btn');
    var provinceItems = document.querySelectorAll('.province-item');
    
    filterBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
            // Remover classe active de todos
            filterBtns.forEach(function(b){ b.classList.remove('active'); });
            // Adicionar ao clicado
            this.classList.add('active');
            
            var filter = this.getAttribute('data-filter');
            
            // Filtrar cards
            provinceItems.forEach(function(item){
                if(filter === 'all' || item.getAttribute('data-category').includes(filter)){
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
            
            // 🔍 Buscar nas províncias
            for(var key in provinciasData){
                var p = provinciasData[key];
                if(p.nome.toLowerCase().indexOf(query) >= 0 || 
                   p.categoria.toLowerCase().indexOf(query) >= 0 ||
                   p.descricao.toLowerCase().indexOf(query) >= 0){
                    results.push({
                        id: key,
                        titulo: p.nome,
                        descricao: p.categoria
                    });
                }
            }
            
            // 📊 Mostrar resultados na tela
            if(results.length > 0){
                var html = '';
                var limit = Math.min(results.length, 8);
                
                for(var r=0; r<limit; r++){
                    var item = results[r];
                    html += '<div class="search-item" onclick="showProvinceModal(\''+item.id+'\')">'+
                        '<div class="search-item-icon"><i class="fas fa-map"></i></div>'+
                        '<div class="search-item-content">'+
                            '<div class="search-item-title">'+esc(item.titulo)+'</div>'+
                            '<div class="search-item-desc">'+esc(item.descricao)+'</div>'+
                        '</div>'+
                    '</div>';
                }
                
                searchResults.innerHTML = html;
                searchResults.classList.add('show');
            } else {
                searchResults.innerHTML = '<div class="search-no-results"><i class="fas fa-search me-2"></i>Nenhuma província encontrada</div>';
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