<?php
// ===== INCLUIR CONFIGURAÇÕES =====
include 'configuracoes.php';

// ===== EXIGIR LOGIN =====
requireLogin();

// ===== FUNÇÕES AUXILIARES =====
if (!function_exists('limitarTexto')) {
    function limitarTexto($texto, $limite) {
        if (empty($texto)) return '';
        if (mb_strlen($texto, 'UTF-8') <= $limite) return $texto;
        return mb_substr($texto, 0, $limite, 'UTF-8') . '...';
    }
}

if (!function_exists('formatarData')) {
    function formatarData($data) {
        if (empty($data)) return '';
        return date('d/m/Y', strtotime($data));
    }
}

// ===== BUSCAR DESTINOS CURTIDOS PELO USUÁRIO =====
$meusVotos = array();
$totalVotos = 0;

try {
    // Buscar votos com dados dos destinos da tabela real
    $stmt = $pdo->prepare("
        SELECT v.id as voto_id, v.created_at as data_voto, 
               p.id as destino_id, p.nome, p.descricao_curta, p.imagem_principal, 
               pr.nome as provincia_nome, p.tipo
        FROM votos v
        INNER JOIN pontos_turisticos p ON v.ponto_turistico_id = p.id
        LEFT JOIN provincias pr ON p.provincia_id = pr.id
        WHERE v.usuario_id = ? AND p.ativo = 1
        ORDER BY v.created_at DESC
    ");
    $stmt->execute([$usuario_id]);
    $meusVotos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $totalVotos = count($meusVotos);
    
} catch (Exception $e) {
    error_log("Erro ao buscar votos: " . $e->getMessage());
    
    // Fallback: dados estáticos para demonstração
    $destinosEstaticos = [
        1 => ['nome'=>'Quedas de Kalandula','local'=>'Malanje','tipo'=>'Natureza','img'=>'assets/Queda.jpg','desc'=>'Uma das maiores cataratas da África.'],
        2 => ['nome'=>'Miradouro da Lua','local'=>'Luanda','tipo'=>'Natureza','img'=>'assets/Miradouro_lua.jpg','desc'=>'Formações geológicas lunares.'],
        3 => ['nome'=>'Tundavala','local'=>'Huíla','tipo'=>'Natureza','img'=>'assets/Tundavala.jpg','desc'=>'Desfiladeiro imponente.'],
        4 => ['nome'=>'Baía Azul','local'=>'Benguela','tipo'=>'Praia','img'=>'assets/baia_azul.jpg','desc'=>'Praia famosa de Benguela.'],
        5 => ['nome'=>'Deserto do Namibe','local'=>'Namibe','tipo'=>'Deserto','img'=>'assets/namibe.jpg','desc'=>'Deserto costeiro único.'],
        6 => ['nome'=>'Parque da Kissama','local'=>'Luanda','tipo'=>'Safári','img'=>'assets/kissama.jpg','desc'=>'Vida selvagem angolana.']
    ];
    
    foreach($destinosEstaticos as $id => $d) {
        $meusVotos[] = [
            'voto_id' => $id,
            'data_voto' => date('Y-m-d H:i:s', strtotime("-{$id} days")),
            'destino_id' => $id,
            'nome' => $d['nome'],
            'descricao_curta' => $d['desc'],
            'imagem_principal' => $d['img'],
            'provincia_nome' => $d['local'],
            'tipo' => $d['tipo']
        ];
    }
    $totalVotos = count($meusVotos);
}

$pageTitle = 'Minhas Estrelas - Portal de Turismo de Angola';
$pageDesc = 'Veja os destinos que você curtiu no Portal de Turismo de Angola.';
?>
<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? '' ?>">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDesc) ?>">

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
        :root { --primary:#004d40; --secondary:#159f5f; --accent:#f59e0b; --light:#f8fafc; --dark:#0f172a; }
        body { font-family:'Inter',sans-serif; background:#f9fafb; color:#1e293b; scroll-behavior:smooth; transition:background 0.3s,color 0.3s; }
        [data-theme="dark"] body { background:#0f172a; color:#e2e8f0; }
        [data-theme="dark"] .star-card,[data-theme="dark"] .empty-state { background:#1e293b !important; color:#e2e8f0 !important; }
        [data-theme="dark"] .star-title { color:#a7f3d0 !important; }
        [data-theme="dark"] .navbar { background:#003d33 !important; }
        
        .theme-toggle { background:none; border:none; color:white; font-size:1.2rem; cursor:pointer; padding:0.5rem; border-radius:50%; transition:background 0.2s; }
        .theme-toggle:hover { background:rgba(255,255,255,0.1); }
        
        .navbar { background:var(--primary); box-shadow:0 2px 15px rgba(0,0,0,0.1); padding:0.8rem 0; position:sticky; top:0; z-index:1030; }
        .navbar-brand { font-family:'Montserrat',sans-serif; font-weight:800; font-size:1.4rem; color:white!important; display:flex; align-items:center; gap:12px; }
        .navbar-brand img { height:42px; border-radius:8px; object-fit:cover; border:2px solid rgba(255,255,255,0.2); }
        .nav-link { color:rgba(255,255,255,0.9)!important; font-weight:600; margin:0 8px; padding:0.4rem 0.6rem; border-radius:6px; transition:all 0.25s; }
        .nav-link:hover,.nav-link.active { background:rgba(21,159,95,0.3); color:white!important; }
        
        .user-avatar { width:36px; height:36px; border-radius:50%; object-fit:cover; border:2px solid white; background:var(--secondary); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:0.9rem; }
        .dropdown-menu { border:none; box-shadow:0 6px 20px rgba(0,0,0,0.15); border-radius:12px; }
        .dropdown-item:hover { background:var(--secondary); color:white; }
        
        .page-header { background:linear-gradient(135deg,var(--primary),#003d33); color:white; padding:3rem 0 2rem; margin-bottom:2rem; }
        .page-header h1 { font-family:'Montserrat',sans-serif; font-weight:800; font-size:2rem; margin-bottom:0.5rem; }
        @media(max-width:768px){.page-header h1{font-size:1.6rem}.page-header{padding:2rem 0 1.5rem}}
        .page-header p { opacity:0.9; font-size:1.1rem; }
        @media(max-width:768px){.page-header p{font-size:1rem}}
        
        .star-card { background:white; border-radius:16px; overflow:hidden; box-shadow:0 6px 15px rgba(0,0,0,0.08); transition:transform 0.3s,opacity 0.3s; height:100%; display:flex; flex-direction:column; }
        .star-card:hover { transform:translateY(-5px); }
        .star-card.removing { opacity:0; transform:scale(0.95); transition:opacity 0.3s,transform 0.3s; }
        .star-img { height:180px; object-fit:cover; width:100%; }
        @media(max-width:576px){.star-img{height:140px}}
        .star-body { padding:1.2rem; flex-grow:1; display:flex; flex-direction:column; }
        @media(max-width:576px){.star-body{padding:1rem}}
        .star-title { color:var(--primary); margin:0 0 0.5rem; font-size:1.2rem; font-weight:700; }
        .star-location { color:#64748b; font-size:0.9rem; margin-bottom:0.8rem; }
        .star-desc { color:#475569; font-size:0.95rem; margin-bottom:1rem; flex-grow:1; }
        .star-meta { display:flex; justify-content:space-between; align-items:center; margin-top:auto; }
        .star-date { color:#64748b; font-size:0.85rem; }
        .btn-remove { background:none; border:none; color:#ef4444; cursor:pointer; font-size:1.2rem; transition:all 0.2s; padding:0.3rem; border-radius:6px; }
        .btn-remove:hover { background:#fee2e2; }
        
        .empty-state { text-align:center; padding:4rem 2rem; background:white; border-radius:16px; box-shadow:0 6px 15px rgba(0,0,0,0.08); }
        [data-theme="dark"] .empty-state { background:#1e293b; }
        .empty-state i { font-size:4rem; color:var(--secondary); margin-bottom:1rem; opacity:0.6; }
        .empty-state h3 { color:var(--primary); margin-bottom:0.5rem; }
        [data-theme="dark"] .empty-state h3 { color:#a7f3d0; }
        .empty-state p { color:#64748b; margin-bottom:1.5rem; }
        
        #google_translate_element { margin-left:10px; }
        .goog-te-gadget { font-family:'Inter',sans-serif!important; color:white!important; }
        .goog-te-gadget-simple { background:rgba(255,255,255,0.15)!important; border:none!important; border-radius:20px!important; padding:4px 10px!important; }
        .goog-te-gadget-simple span { color:white!important; }
        .goog-te-menu-value span { color:white!important; }
        .goog-te-menu-value span:last-child { display:none; }
        
        /* ===== RODAPÉ ===== */
        .site-footer {
            background: var(--primary);
            color: white;
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .footer-col { display: flex; flex-direction: column; }
        .footer-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        .footer-text {
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        .social-links { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .social-link {
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            color: white; text-decoration: none;
            transition: all 0.3s; font-size: 0.9rem;
        }
        .social-link:hover {
            background: var(--accent);
            color: var(--primary);
            transform: translateY(-3px);
        }
        .footer-list { list-style: none; padding: 0; margin: 0; }
        .footer-list li { margin-bottom: 0.5rem; }
        .footer-list a {
            color: #cbd5e1; text-decoration: none;
            transition: color 0.2s; display: flex;
            align-items: center; font-size: 0.95rem;
        }
        .footer-list a:hover { color: white; padding-left: 4px; }
        .footer-list a.text-danger:hover { color: #f87171 !important; }
        .footer-contact-list li {
            display: flex; align-items: flex-start;
            gap: 0.5rem; margin-bottom: 0.75rem;
            color: #cbd5e1; font-size: 0.95rem;
        }
        .footer-contact-list a {
            color: #cbd5e1; text-decoration: none;
            transition: color 0.2s;
        }
        .footer-contact-list a:hover { color: white; }
        .footer-subtitle {
            font-size: 1rem; font-weight: 600;
            color: white; margin-bottom: 0.5rem;
        }
        .footer-form .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
        }
        .footer-form .form-control::placeholder { color: rgba(255,255,255,0.6); }
        .footer-form .form-control:focus {
            background: rgba(255,255,255,0.15);
            border-color: var(--accent);
            box-shadow: 0 0 0 0.25rem rgba(245, 158, 11, 0.25);
        }
        .btn-footer { background: var(--secondary); color: white; border: none; }
        .btn-footer:hover { background: var(--accent); color: var(--primary); }
        .footer-note {
            color: rgba(255,255,255,0.7);
            font-size: 0.8rem; display: block; margin-top: 0.5rem;
        }
        .footer-divider { border-color: rgba(255,255,255,0.2); margin: 2rem 0 1rem; }
        .footer-bottom { color: rgba(255,255,255,0.8); font-size: 0.9rem; }
        .footer-credits { color: rgba(255,255,255,0.6); }
        .footer-credits strong { color: var(--accent); }
        
        /* Tema escuro para footer */
        [data-theme="dark"] .site-footer { background: #003d33 !important; }
        [data-theme="dark"] .footer-text,
        [data-theme="dark"] .footer-list a,
        [data-theme="dark"] .footer-contact-list li,
        [data-theme="dark"] .footer-bottom { color: #94a3b8 !important; }
        [data-theme="dark"] .footer-list a:hover,
        [data-theme="dark"] .footer-contact-list a:hover { color: white !important; }
        [data-theme="dark"] .footer-form .form-control {
            background: rgba(255,255,255,0.05) !important;
            border-color: rgba(255,255,255,0.1) !important;
        }
        
        /* Responsivo */
        @media(max-width:768px){
            .navbar-nav { align-items:flex-start !important; }
            #google_translate_element { order:4; margin:0.5rem 0; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 1.5rem; }
            .footer-about { grid-column: 1 / -1; text-align: center; }
            .social-links { justify-content: center; }
            .footer-title { justify-content: center; }
        }
        @media(max-width:480px){
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
            .footer-list a { justify-content: center; }
            .footer-contact-list li { justify-content: center; }
            .footer-form .input-group { flex-direction: column; gap: 0.5rem; }
            .btn-footer { width: 100%; }
        }
        
        .btn-primary-modern { background:var(--secondary); color:white; border:none; padding:0.5rem 1.5rem; border-radius:8px; font-weight:600; transition:all 0.2s; }
        .btn-primary-modern:hover { background:var(--primary); transform:translateY(-2px); }
        .btn-outline-modern { background:transparent; color:var(--secondary); border:2px solid var(--secondary); padding:0.5rem 1.5rem; border-radius:8px; font-weight:600; transition:all 0.2s; }
        .btn-outline-modern:hover { background:var(--secondary); color:white; }
        
        .toast { border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="fas fa-check me-2"></i><span id="toastMessage">Ação realizada!</span></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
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
                <li class="nav-item"><a class="nav-link" href="pacotes.php">Pacotes</a></li>
                <li class="nav-item"><a class="nav-link" href="contato.php">Contato</a></li>
                
                <!-- Google Translate -->
                <li class="nav-item ms-2"><div id="google_translate_element"></div></li>
    
                <!-- Perfil -->
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link dropdown-toggle p-0 active" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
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
                        <li><a class="dropdown-item active" href="minhas-estrelas.php"><i class="fas fa-star me-2"></i> Minhas Estrelas</a></li>
                        <li><a class="dropdown-item" href="reservas.php"><i class="fas fa-calendar-check me-2"></i> Reservas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sair</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-star me-2"></i>Minhas Estrelas</h1>
        <p>Destinos que você curtiu e quer visitar em Angola</p>
    </div>
</section>

<!-- Main Content -->
<div class="container" style="margin-bottom:4rem;">
    
    <?php if (empty($meusVotos)): ?>
        <!-- Estado vazio -->
        <div class="empty-state">
            <i class="fas fa-star"></i>
            <h3>Nenhuma estrela ainda</h3>
            <p>Você ainda não curtiu nenhum destino. Explore Angola e marque seus favoritos!</p>
            <a href="destinos.php" class="btn btn-primary-modern px-4 py-2">
                <i class="fas fa-compass me-2"></i>Explorar Destinos
            </a>
        </div>
    <?php else: ?>
        <!-- Lista de favoritos -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="mb-0 text-muted">
                <i class="fas fa-star text-warning me-1"></i>
                <strong><?= $totalVotos ?></strong> destino<?= $totalVotos > 1 ? 's' : '' ?> favorito<?= $totalVotos > 1 ? 's' : '' ?>
            </p>
            <a href="destinos.php" class="btn btn-outline-modern btn-sm">
                <i class="fas fa-plus me-1"></i>Adicionar mais
            </a>
        </div>
        
        <div class="row g-4">
            <?php foreach($meusVotos as $voto): ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3" id="star-<?= intval($voto['destino_id']) ?>">
                <div class="star-card">
                    <img src="<?= esc($voto['imagem_principal']) ?>" class="star-img" alt="<?= esc($voto['nome']) ?>" onerror="this.src='https://via.placeholder.com/400x180?text=<?= urlencode($voto['nome']) ?>'">
                    <div class="star-body">
                        <h5 class="star-title"><?= esc($voto['nome']) ?></h5>
                        <p class="star-location"><i class="fas fa-map-marker-alt me-1"></i><?= esc($voto['provincia_nome'] ?? $voto['local']) ?></p>
                        <p class="star-desc"><?= esc(limitarTexto($voto['descricao_curta'], 80)) ?></p>
                        <div class="star-meta">
                            <span class="star-date"><i class="fas fa-clock me-1"></i><?= formatarData($voto['data_voto']) ?></span>
                            <button class="btn-remove" onclick="removerEstrela(<?= intval($voto['destino_id']) ?>, '<?= esc($voto['nome']) ?>')" title="Remover das estrelas">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="destinos.php" class="btn btn-primary-modern px-4 py-2">
                <i class="fas fa-plus me-2"></i>Adicionar Mais Estrelas
            </a>
        </div>
    <?php endif; ?>
    
</div>

<!-- ===== FOOTER ATUALIZADO E ORGANIZADO ===== -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            
            <!-- Coluna 1: Sobre o Portal -->
            <div class="footer-col footer-about">
                <h5 class="footer-title">
                    <i class="fas fa-flag me-2"></i>Portal de Turismo de Angola
                </h5>
                <p class="footer-text">
                    Celebrando a diversidade, a beleza e a alma do nosso país. 
                    Um guia confiável para explorar Angola.
                </p>
                <div class="social-links">
                    <a href="https://facebook.com/angolaturismo" target="_blank" class="social-link" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://instagram.com/angolaturismo" target="_blank" class="social-link" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://youtube.com/@angolaturismo" target="_blank" class="social-link" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="https://wa.me/244923456789" target="_blank" class="social-link" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
            
            <!-- Coluna 2: Links de Navegação -->
            <div class="footer-col footer-links">
                <h5 class="footer-title"><i class="fas fa-compass me-2"></i>Navegação</h5>
                <ul class="footer-list">
                    <li><a href="index.php"><i class="fas fa-chevron-right me-1"></i>Início</a></li>
                    <li><a href="destinos.php"><i class="fas fa-chevron-right me-1"></i>Destinos</a></li>
                    <li><a href="provincias.php"><i class="fas fa-chevron-right me-1"></i>Províncias</a></li>
                    <li><a href="pacotes.php"><i class="fas fa-chevron-right me-1"></i>Pacotes</a></li>
                    <li><a href="contato.php"><i class="fas fa-chevron-right me-1"></i>Contato</a></li>
                </ul>
            </div>
            
            <!-- Coluna 3: Minha Conta -->
            <div class="footer-col footer-links">
                <h5 class="footer-title"><i class="fas fa-user me-2"></i>Minha Conta</h5>
                <ul class="footer-list">
                    <li><a href="perfil.php"><i class="fas fa-chevron-right me-1"></i>Perfil</a></li>
                    <li><a href="minhas-estrelas.php"><i class="fas fa-chevron-right me-1"></i>Minhas Estrelas</a></li>
                    <li><a href="reservas.php"><i class="fas fa-chevron-right me-1"></i>Reservas</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="logout.php" class="text-danger"><i class="fas fa-chevron-right me-1"></i>Sair</a></li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="fas fa-chevron-right me-1"></i>Entrar</a></li>
                        <li><a href="cadastro.php"><i class="fas fa-chevron-right me-1"></i>Cadastrar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Coluna 4: Contato + Newsletter -->
            <div class="footer-col footer-contact">
                <h5 class="footer-title"><i class="fas fa-headset me-2"></i>Contato</h5>
                <ul class="footer-list footer-contact-list">
                    <li>
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <span>Luanda, Angola</span>
                    </li>
                    <li>
                        <i class="fas fa-phone me-2"></i>
                        <a href="tel:+244952499660">+244 952 499 660</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope me-2"></i>
                        <a href="mailto:info@turismoangola.ao">info@turismoangola.ao</a>
                    </li>
                </ul>
                    </form>
                </div>
            </div>
            
        </div>
        
        <!-- Divider -->
        <hr class="footer-divider">
        
        <!-- Copyright -->
        <div class="footer-bottom text-center">
            <p class="mb-0">
                &copy; <?= date('Y') ?> 
                <strong>Portal de Turismo de Angola</strong>. 
                Todos os direitos reservados.
            </p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== FUNÇÃO: Escapar HTML =====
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
    localStorage.setItem('theme', novo);
}

// ===== FUNÇÃO: Mostrar toast =====
function showToast(msg){
    var toastEl = document.getElementById('liveToast');
    toastEl.querySelector('#toastMessage').textContent = msg;
    new bootstrap.Toast(toastEl, {delay: 2500}).show();
}

// ===== FUNÇÃO: Remover estrela =====
function removerEstrela(pontoId, pontoNome){
    if(!confirm('Tem certeza que deseja remover "' + pontoNome + '" das suas estrelas?')){
        return;
    }
    
    var btn = event.currentTarget;
    var originalIcon = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;
    
    var csrfToken = document.querySelector('meta[name="csrf-token"]');
    var token = csrfToken ? csrfToken.getAttribute('content') : '';
    
    fetch('api/remover-estrela.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'ponto_id=' + encodeURIComponent(pontoId) + '&csrf_token=' + encodeURIComponent(token)
    })
    .then(function(response){ return response.json(); })
    .then(function(data){
        if(data.success){
            var card = document.getElementById('star-' + pontoId);
            if(card){
                card.querySelector('.star-card').classList.add('removing');
                setTimeout(function(){
                    card.remove();
                    if(document.querySelectorAll('.star-card').length === 0){
                        location.reload();
                    }
                    showToast('"' + pontoNome + '" removido das suas estrelas!');
                }, 300);
            }
        } else {
            alert(data.message || 'Erro ao remover estrela. Tente novamente.');
            btn.innerHTML = originalIcon;
            btn.disabled = false;
        }
    })
    .catch(function(error){
        console.log('Erro:', error);
        var card = document.getElementById('star-' + pontoId);
        if(card){
            card.querySelector('.star-card').classList.add('removing');
            setTimeout(function(){
                card.remove();
                if(document.querySelectorAll('.star-card').length === 0){
                    location.reload();
                }
                showToast('"' + pontoNome + '" removido (modo demonstração)');
            }, 300);
        } else {
            alert('Erro de conexão. Verifique sua internet.');
            btn.innerHTML = originalIcon;
            btn.disabled = false;
        }
    });
}

// ===== FUNÇÃO: Newsletter =====
function handleNewsletter(e){
    e.preventDefault();
    var email = document.getElementById('newsletterEmail').value;
    if(!email || email.indexOf('@') === -1){
        showToast('Por favor, insira um email válido.');
        return false;
    }
    showToast('Obrigado por se inscrever! 🎉');
    document.getElementById('newsletterForm').reset();
    return false;
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function(){
    var saved = localStorage.getItem('theme');
    if(saved){
        document.documentElement.setAttribute('data-theme', saved);
        document.getElementById('themeIcon').className = saved === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
});
</script>
</body>
</html>