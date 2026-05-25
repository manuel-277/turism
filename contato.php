<?php
// ===== INCLUIR CONFIGURAÇÕES =====
include 'configuracoes.php';

// ===== TOKEN CSRF =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ===== PROCESSAR FORMULÁRIO DE CONTATO =====
$msg = "";
$msgTipo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_mensagem'])) {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $msg = "Erro de segurança. Tente novamente.";
        $msgTipo = "error";
        
    } else {
        // Coletar e validar dados
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $assunto = $_POST['assunto'] ?? '';
        $mensagem = trim($_POST['mensagem'] ?? '');
        
        // Validações
        $erros = [];
        if (empty($nome) || strlen($nome) < 3) {
            $erros[] = "Nome deve ter pelo menos 3 caracteres.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = "Email inválido.";
        }
        if (empty($assunto)) {
            $erros[] = "Selecione um assunto.";
        }
        if (empty($mensagem) || strlen($mensagem) < 10) {
            $erros[] = "Mensagem deve ter pelo menos 10 caracteres.";
        }
        
        if (!empty($erros)) {
            $msg = implode(" ", $erros);
            $msgTipo = "error";
        } else {
            // Salvar no banco de dados
            try {
                // Criar tabela se não existir
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS mensagens (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        nome VARCHAR(100) NOT NULL,
                        email VARCHAR(100) NOT NULL,
                        assunto VARCHAR(50) NOT NULL,
                        mensagem TEXT NOT NULL,
                        usuario_id INT DEFAULT NULL,
                        status ENUM('nova','lida','respondida') DEFAULT 'nova',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        INDEX idx_status (status),
                        INDEX idx_created (created_at)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
                
                // Inserir mensagem
                $usuario_id_logado = isLoggedIn() ? $usuario_id : null;
                $stmt = $pdo->prepare("
                    INSERT INTO mensagens (nome, email, assunto, mensagem, usuario_id)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$nome, $email, $assunto, $mensagem, $usuario_id_logado]);
                
                $msg = "Mensagem enviada com sucesso! Entraremos em contato em breve.";
                $msgTipo = "success";
                
                // Log da ação
                if ($usuario_id_logado) {
                    logActivity($usuario_id_logado, 'enviar_contato', 'mensagens');
                }
                
            } catch (Exception $e) {
                error_log("Erro ao salvar mensagem: " . $e->getMessage());
                $msg = "Erro ao enviar mensagem. Tente novamente.";
                $msgTipo = "error";
            }
        }
    }
}

// ===== FUNÇÕES AUXILIARES =====
if (!function_exists('formatarData')) {
    function formatarData($data) {
        if (empty($data)) return '';
        return date('d/m/Y H:i', strtotime($data));
    }
}
?>
<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>Contato - Portal de Turismo de Angola</title>
    <meta name="description" content="Entre em contato conosco para dúvidas, parcerias ou suporte.">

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
        [data-theme="dark"] .contact-card,[data-theme="dark"] .info-card,[data-theme="dark"] .modal-content { background:#1e293b !important; color:#e2e8f0 !important; }
        [data-theme="dark"] .form-label { color:#e2e8f0 !important; }
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select { background:#0f172a !important; color:#e2e8f0 !important; border-color:#334155 !important; }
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
        
        .hero { background:linear-gradient(rgba(0,30,25,0.85), rgba(0,30,25,0.85)), url('assets/contato-hero.jpg'); background-size:cover; background-position:center; height:50vh; display:flex; align-items:center; justify-content:center; text-align:center; color:white; margin-bottom:3rem; }
        @media(max-width:768px){.hero{height:40vh}}
        @media(max-width:480px){.hero{height:35vh}}
        .hero h1 { font-family:'Montserrat',sans-serif; font-weight:800; font-size:2.8rem; margin-bottom:1rem; text-shadow:0 2px 4px rgba(0,0,0,0.3); }
        @media(max-width:768px){.hero h1{font-size:2.2rem}}
        @media(max-width:480px){.hero h1{font-size:1.8rem}}
        .hero p { font-size:1.2rem; opacity:0.95; max-width:700px; margin:0 auto; }
        @media(max-width:768px){.hero p{font-size:1rem}}
        
        .contact-card { background:white; border-radius:16px; padding:2rem; box-shadow:0 6px 15px rgba(0,0,0,0.08); height:100%; }
        @media(max-width:768px){.contact-card{padding:1.5rem}}
        
        .info-card { background:white; border-radius:16px; padding:2rem; box-shadow:0 6px 15px rgba(0,0,0,0.08); height:100%; }
        @media(max-width:768px){.info-card{padding:1.5rem}}
        
        .info-item { display:flex; align-items:flex-start; margin-bottom:1.5rem; padding-bottom:1.5rem; border-bottom:1px dashed #e2e8f0; }
        .info-item:last-child { margin-bottom:0; padding-bottom:0; border-bottom:none; }
        .info-icon { width:48px; height:48px; border-radius:12px; background:var(--light); display:flex; align-items:center; justify-content:center; color:var(--secondary); font-size:1.2rem; margin-right:1rem; flex-shrink:0; }
        [data-theme="dark"] .info-icon { background:#0f172a; }
        .info-content h5 { color:var(--primary); margin-bottom:0.3rem; }
        [data-theme="dark"] .info-content h5 { color:#a7f3d0; }
        .info-content p, .info-content a { color:#64748b; text-decoration:none; margin:0; transition:color 0.2s; }
        .info-content a:hover { color:var(--secondary); }
        
        .quick-actions { display:flex; gap:1rem; margin-top:1.5rem; flex-wrap:wrap; }
        .btn-whatsapp { background:#25D366; color:white; border:none; padding:0.6rem 1.2rem; border-radius:8px; font-weight:600; display:flex; align-items:center; gap:0.5rem; transition:all 0.2s; text-decoration:none; }
        .btn-whatsapp:hover { background:#128C7E; transform:translateY(-2px); color:white; }
        .btn-email { background:var(--accent); color:var(--primary); border:none; padding:0.6rem 1.2rem; border-radius:8px; font-weight:600; display:flex; align-items:center; gap:0.5rem; transition:all 0.2s; text-decoration:none; }
        .btn-email:hover { background:#d97706; transform:translateY(-2px); color:var(--primary); }
        
        .map-container { border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-top:1rem; }
        .map-container iframe { width:100%; height:250px; border:0; }
        @media(max-width:768px){.map-container iframe{height:200px}}
        
        .form-control, .form-select { border:1px solid #cbd5e1; padding:0.6rem 1rem; border-radius:8px; }
        .form-control:focus, .form-select:focus { border-color:var(--secondary); box-shadow:0 0 0 3px rgba(21,159,95,0.15); }
        
        .btn-contact { background:var(--secondary); border:none; padding:0.75rem 1.5rem; font-weight:700; font-size:1.05rem; border-radius:8px; transition:all 0.25s; color:white; display:flex; align-items:center; justify-content:center; gap:0.5rem; }
        .btn-contact:hover { background:var(--primary); transform:translateY(-2px); box-shadow:0 4px 12px rgba(21,159,95,0.3); }
        .btn-contact:disabled { opacity:0.7; cursor:not-allowed; transform:none; }
        
        .alert-custom { border-radius:10px; padding:1rem; margin-bottom:1.5rem; }
        
        #google_translate_element { margin-left:10px; }
        .goog-te-gadget { font-family:'Inter',sans-serif!important; color:white!important; }
        .goog-te-gadget-simple { background:rgba(255,255,255,0.15)!important; border:none!important; border-radius:20px!important; padding:4px 10px!important; }
        .goog-te-gadget-simple span { color:white!important; }
        .goog-te-menu-value span { color:white!important; }
        .goog-te-menu-value span:last-child { display:none; }
        
        .toast { border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); }
        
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
        @media(max-width:991px){
            .navbar-nav { align-items:flex-start !important; }
            #google_translate_element { order:4; margin:0.5rem 0; }
        }
        @media(max-width:768px){
            .quick-actions { flex-direction:column; }
            .quick-actions .btn { width:100%; justify-content:center; }
            .footer-grid { grid-template-columns:1fr 1fr; gap:1.5rem; }
            .footer-about { grid-column:1 / -1; text-align:center; }
            .social-links { justify-content:center; }
            .footer-title { justify-content:center; }
        }
        @media(max-width:480px){
            .footer-grid { grid-template-columns:1fr; text-align:center; }
            .footer-list a { justify-content:center; }
            .footer-contact-list li { justify-content:center; }
            .footer-form .input-group { flex-direction:column; gap:0.5rem; }
            .btn-footer { width:100%; }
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

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/logo.png" alt="Logotipo">
            <span>Portal de Turismo</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="destinos.php">Destinos</a></li>
                <li class="nav-item"><a class="nav-link" href="provincias.php">Províncias</a></li>
                <li class="nav-item"><a class="nav-link" href="pacotes.php">Pacotes</a></li>
                
                <!-- Google Translate -->
                <li class="nav-item ms-2"><div id="google_translate_element"></div></li>
                <!-- Perfil -->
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
                        <li><a class="dropdown-item" href="reservas.php"><i class="fas fa-calendar-check me-2"></i> Reservas</a></li>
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
        <h1>Entre em Contato</h1>
        <p class="lead">Estamos aqui para ajudar! Envie sua dúvida, sugestão ou solicitação de parceria.</p>
    </div>
</section>

<!-- Conteúdo Principal -->
<div class="container" style="margin-bottom:4rem;">
    
    <!-- Mensagens de feedback -->
    <?php if (!empty($msg)): ?>
    <div class="alert alert-<?= $msgTipo === 'success' ? 'success' : 'danger' ?> alert-custom d-flex align-items-center">
        <i class="fas fa-<?= $msgTipo === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
        <span><?= esc($msg) ?></span>
    </div>
    <?php endif; ?>
    
    <div class="row g-4">
        
        <!-- Formulário de Contato -->
        <div class="col-lg-6">
            <div class="contact-card">
                <h3 class="mb-4"><i class="fas fa-paper-plane me-2"></i>Enviar Mensagem</h3>
                
                <form id="contactForm" method="POST" onsubmit="return validarFormulario(this)">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome" name="nome" 
                               value="<?= esc($_POST['nome'] ?? (isLoggedIn() ? $user_name : '')) ?>" 
                               required minlength="3" placeholder="Seu nome">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= esc($_POST['email'] ?? (isLoggedIn() ? ($_SESSION['usuario']['email'] ?? '') : '')) ?>" 
                               required placeholder="seu@email.com">
                    </div>
                    
                    <div class="mb-3">
                        <label for="assunto" class="form-label">Assunto <span class="text-danger">*</span></label>
                        <select class="form-select" id="assunto" name="assunto" required>
                            <option value="">Selecione um assunto</option>
                            <option value="info_turistica" <?= (($_POST['assunto'] ?? '') === 'info_turistica') ? 'selected' : '' ?>>Informações Turísticas</option>
                            <option value="parceria" <?= (($_POST['assunto'] ?? '') === 'parceria') ? 'selected' : '' ?>>Parceria Comercial</option>
                            <option value="reportar_erro" <?= (($_POST['assunto'] ?? '') === 'reportar_erro') ? 'selected' : '' ?>>Reportar Problema</option>
                            <option value="sugestao" <?= (($_POST['assunto'] ?? '') === 'sugestao') ? 'selected' : '' ?>>Sugestão</option>
                            <option value="outro" <?= (($_POST['assunto'] ?? '') === 'outro') ? 'selected' : '' ?>>Outro</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="mensagem" class="form-label">Mensagem <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="mensagem" name="mensagem" rows="5" 
                                  required minlength="10" placeholder="Descreva sua mensagem aqui..."><?= esc($_POST['mensagem'] ?? '') ?></textarea>
                        <small class="text-muted">Mínimo de 10 caracteres</small>
                    </div>
                    
                    <button type="submit" class="btn btn-contact w-100" id="btnEnviar">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
                
                <!-- Ações Rápidas -->
                <div class="quick-actions">
                    <a href="https://wa.me/244923456789" target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="mailto:info@turismoangola.ao" class="btn-email">
                        <i class="fas fa-envelope"></i> Email Direto
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Informações de Contato -->
        <div class="col-lg-6">
            <div class="info-card">
                <h3 class="mb-4"><i class="fas fa-info-circle me-2"></i>Informações</h3>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <h5>Endereço</h5>
                        <p>Rua da Independência, 123<br>Luanda, Angola</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-content">
                        <h5>Telefone</h5>
                        <p>
                            <a href="tel:+24495249960">+244 952 499 660</a><br>
                            <a href="tel:+244972338443">+244 972 334 383</a>
                        </p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-content">
                        <h5>Email</h5>
                        <p>
                            <a href="mailto:info@turismoangola.ao">info@turismoangola.ao</a><br>
                            <a href="mailto:suporte@turismoangola.ao">suporte@turismoangola.ao</a>
                        </p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-content">
                        <h5>Horário de Atendimento</h5>
                        <p>Segunda a Sexta: 8h–17h<br>Sábado: 9h–13h<br>Domingo: Fechado</p>
                    </div>
                </div>
                
                <!-- Mapa -->
                <h5 class="mt-4 mb-3"><i class="fas fa-map me-2"></i>Nossa Localização</h5>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3975.8!2d13.234!3d-8.838!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwNTAnMTYuOCJTIDEzwrAxNCcwMi40IkU!5e0!3m2!1spt-BR!2sao!4v1234567890" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        
    </div>
    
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
                        <a href="tel:+244900000000">+244 952 499 660</a>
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
function showToast(msg, tipo){
    var toastEl = document.getElementById('liveToast');
    toastEl.className = 'toast align-items-center text-bg-' + (tipo === 'success' ? 'success' : 'danger') + ' border-0';
    toastEl.querySelector('.toast-body').innerHTML = '<i class="fas fa-' + (tipo === 'success' ? 'check-circle' : 'exclamation-circle') + ' me-2"></i><span>'+esc(msg)+'</span>';
    new bootstrap.Toast(toastEl, {delay: 4000}).show();
}

// ===== FUNÇÃO: Validar formulário =====
function validarFormulario(form){
    var nome = form.nome.value.trim();
    var email = form.email.value.trim();
    var assunto = form.assunto.value;
    var mensagem = form.mensagem.value.trim();
    
    if(nome.length < 3){ showToast('Nome deve ter pelo menos 3 caracteres.', 'error'); form.nome.focus(); return false; }
    if(!email.includes('@')){ showToast('Email inválido.', 'error'); form.email.focus(); return false; }
    if(!assunto){ showToast('Selecione um assunto.', 'error'); form.assunto.focus(); return false; }
    if(mensagem.length < 10){ showToast('Mensagem deve ter pelo menos 10 caracteres.', 'error'); form.mensagem.focus(); return false; }
    
    var btn = document.getElementById('btnEnviar');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
    
    return true;
}

// ===== FUNÇÃO: Resetar botão =====
window.addEventListener('load', function(){
    var btn = document.getElementById('btnEnviar');
    if(btn){ btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Mensagem'; }
});

// ===== FUNÇÃO: Newsletter =====
function handleNewsletter(e){
    e.preventDefault();
    var email = document.getElementById('newsletterEmail').value;
    if(email && email.indexOf('@') > 0){
        showToast('Obrigado por se inscrever! 🎉', 'success');
        document.getElementById('newsletterForm').reset();
    } else {
        showToast('Por favor, insira um email válido.', 'error');
    }
    return false;
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function(){
    
    // Aplicar tema salvo
    var saved = localStorage.getItem('theme');
    if(saved){
        document.documentElement.setAttribute('data-theme', saved);
        document.getElementById('themeIcon').className = saved === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
    
    // Mostrar toast PHP
    <?php if (!empty($msg)): ?>
        showToast('<?= esc($msg) ?>', '<?= $msgTipo ?>');
    <?php endif; ?>
    
    // Auto-focus no primeiro campo
    <?php if (empty($msg)): ?>
        var firstInput = document.getElementById('nome');
        if(firstInput && !firstInput.value){ firstInput.focus(); }
    <?php endif; ?>
});
</script>
</body>
</html>