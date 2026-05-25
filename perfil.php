<?php

// ===== INCLUIR CONFIGURAÇÕES =====
include 'configuracoes.php';

// ===== EXIGIR LOGIN =====
requireLogin();

// ===== TOKEN CSRF =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ===== BUSCAR DADOS DO USUÁRIO =====
$usuario = null;

try {
    $stmt = $pdo->prepare("SELECT id, nome, email, created_at FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Erro ao buscar usuário: " . $e->getMessage());
    $stmt = $pdo->prepare("SELECT id, nome, email, created_at FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Usuário não encontrado → logout
if (!$usuario) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// ===== ESTATÍSTICAS DO USUÁRIO =====
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM votos WHERE usuario_id = ?");
    $stmt->execute([$usuario_id]);
    $totalFavoritos = (int) $stmt->fetchColumn();
} catch (Exception $e) {
    $totalFavoritos = 0;
}

// Reservas (ajuste conforme sua tabela)
$totalReservas = 0;

// ===== PROCESSAR FORMULÁRIOS =====
$msg = "";
$msgTipo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $msg = "Erro de segurança. Tente novamente.";
        $msgTipo = "error";
        
    } else {
        
        // ←←← ATUALIZAR DADOS DO PERFIL ←→→
        if (isset($_POST['acao']) && $_POST['acao'] === 'atualizar_perfil') {
            $novoNome = trim($_POST['nome'] ?? '');
            $novoEmail = trim($_POST['email'] ?? '');
            
            if (empty($novoNome) || strlen($novoNome) < 3) {
                $msg = "Nome deve ter pelo menos 3 caracteres.";
                $msgTipo = "error";
            } elseif (!filter_var($novoEmail, FILTER_VALIDATE_EMAIL)) {
                $msg = "Email inválido.";
                $msgTipo = "error";
            } else {
                // Verificar email duplicado
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
                $stmt->execute([$novoEmail, $usuario_id]);
                
                if ($stmt->fetch()) {
                    $msg = "Este email já está em uso.";
                    $msgTipo = "error";
                } else {
                    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
                    if ($stmt->execute([$novoNome, $novoEmail, $usuario_id])) {
                        $msg = "Perfil atualizado com sucesso!";
                        $msgTipo = "success";
                        $_SESSION['usuario']['nome'] = $novoNome;
                        $_SESSION['usuario']['email'] = $novoEmail;
                        $usuario['nome'] = $novoNome;
                        $usuario['email'] = $novoEmail;
                    } else {
                        $msg = "Erro ao atualizar perfil.";
                        $msgTipo = "error";
                    }
                }
            }
        }
        
        // ←←← ALTERAR SENHA ←→→
        elseif (isset($_POST['acao']) && $_POST['acao'] === 'alterar_senha') {
            $senhaAtual = $_POST['senha_atual'] ?? '';
            $novaSenha = $_POST['nova_senha'] ?? '';
            $confirmarSenha = $_POST['confirmar_senha'] ?? '';
            
            if (empty($senhaAtual) || empty($novaSenha) || empty($confirmarSenha)) {
                $msg = "Preencha todos os campos de senha.";
                $msgTipo = "error";
            } elseif ($novaSenha !== $confirmarSenha) {
                $msg = "As novas senhas não coincidem.";
                $msgTipo = "error";
            } elseif (strlen($novaSenha) < 6) {
                $msg = "A nova senha deve ter pelo menos 6 caracteres.";
                $msgTipo = "error";
            } else {
                $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = ?");
                $stmt->execute([$usuario_id]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($senhaAtual, $user['senha'])) {
                    $novaSenhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
                    if ($stmt->execute([$novaSenhaHash, $usuario_id])) {
                        $msg = "Senha alterada com sucesso!";
                        $msgTipo = "success";
                    } else {
                        $msg = "Erro ao alterar senha.";
                        $msgTipo = "error";
                    }
                } else {
                    $msg = "Senha atual incorreta.";
                    $msgTipo = "error";
                }
            }
        }
    }
}

// ===== FUNÇÕES AUXILIARES =====
if (!function_exists('formatarData')) {
    function formatarData($data) {
        if (empty($data)) return '';
        return date('d/m/Y', strtotime($data));
    }
}
?>
<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>Meu Perfil - Portal de Turismo de Angola</title>
    <meta name="description" content="Gerencie seu perfil, senha e preferências.">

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
        :root { --primary:#004d40; --secondary:#159f5f; --accent:#f59e0b; --light:#f8fafc; --dark:#0f172a; }
        body { font-family:'Inter',sans-serif; background:#f9fafb; color:#1e293b; scroll-behavior:smooth; transition:background 0.3s,color 0.3s; }
        [data-theme="dark"] body { background:#0f172a; color:#e2e8f0; }
        [data-theme="dark"] .profile-card,[data-theme="dark"] .stats-card,[data-theme="dark"] .form-section { background:#1e293b !important; color:#e2e8f0 !important; }
        [data-theme="dark"] .form-label { color:#e2e8f0 !important; }
        [data-theme="dark"] .form-control { background:#0f172a !important; color:#e2e8f0 !important; border-color:#334155 !important; }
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
        
        .profile-card { border:none; border-radius:16px; padding:2.5rem; box-shadow:0 6px 15px rgba(0,0,0,0.08); background:white; }
        @media(max-width:768px){.profile-card{padding:1.5rem}}
        
        /* Avatar Display */
        .avatar-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 1.5rem;
        }
        .avatar-large {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: bold;
            overflow: hidden;
            border: 4px solid white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .form-section { background:white; border-radius:12px; padding:1.5rem; margin-bottom:1.5rem; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
        [data-theme="dark"] .form-section { background:#1e293b; }
        .form-section h5 { color:var(--primary); margin-bottom:1rem; padding-bottom:0.5rem; border-bottom:2px solid var(--accent); }
        [data-theme="dark"] .form-section h5 { color:#a7f3d0; }
        
        .stats-card { background:white; border-radius:12px; padding:1.5rem; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
        .stats-card .icon { font-size:2rem; color:var(--secondary); margin-bottom:0.5rem; }
        .stats-card .number { font-size:1.8rem; font-weight:700; color:var(--primary); }
        .stats-card .label { color:#64748b; font-size:0.9rem; }
        
        .btn-primary-modern { background:var(--secondary); color:white; border:none; padding:0.5rem 1.5rem; border-radius:8px; font-weight:600; transition:all 0.2s; }
        .btn-primary-modern:hover { background:var(--primary); transform:translateY(-2px); }
        .btn-outline-modern { background:transparent; color:var(--secondary); border:2px solid var(--secondary); padding:0.5rem 1.5rem; border-radius:8px; font-weight:600; transition:all 0.2s; }
        .btn-outline-modern:hover { background:var(--secondary); color:white; }
        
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
        @media(max-width:768px){
            .navbar-nav { align-items:flex-start !important; }
            #google_translate_element { order:4; margin:0.5rem 0; }
            .stats-grid { grid-template-columns:1fr 1fr !important; }
            .avatar-container { width: 120px; height: 120px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 1.5rem; }
            .footer-about { grid-column: 1 / -1; text-align: center; }
            .social-links { justify-content: center; }
            .footer-title { justify-content: center; }
        }
        @media(max-width:480px){
            .stats-grid { grid-template-columns:1fr !important; }
            .profile-card { padding:1.2rem; }
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
            .footer-list a { justify-content: center; }
            .footer-contact-list li { justify-content: center; }
            .footer-form .input-group { flex-direction: column; gap: 0.5rem; }
            .btn-footer { width: 100%; }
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
                <li class="nav-item"><a class="nav-link" href="provincias.php">Províncias</a></li>
                <li class="nav-item"><a class="nav-link" href="pacotes.php">Pacotes</a></li>
                
                <!-- Google Translate -->
                <li class="nav-item ms-2"><div id="google_translate_element"></div></li>
                
                <!-- Theme Toggle -->
                <li class="nav-item ms-1">
                    <button class="theme-toggle" onclick="toggleTheme()" title="Alternar tema">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                </li>
                
                <!-- Perfil -->
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link dropdown-toggle p-0 active" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            <?= strtoupper(substr($usuario['nome'] ?? 'U', 0, 1)) ?>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-header"><?= esc($usuario['nome']) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item active" href="perfil.php"><i class="fas fa-user me-2"></i> Perfil</a></li>
                        <li><a class="dropdown-item" href="minhas-estrelas.php"><i class="fas fa-star me-2"></i> Minhas Estrelas</a></li>
                        <li><a class="dropdown-item" href="reservas.php"><i class="fas fa-calendar-check me-2"></i> Reservas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sair</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Conteúdo Principal -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Card de Perfil -->
                <div class="profile-card">
                    
                    <!-- Avatar Display (somente visualização) -->
                    <div class="text-center mb-4">
                        <div class="avatar-container">
                            <div class="avatar-large">
                                <span id="avatarInitials"><?= strtoupper(substr($usuario['nome'] ?? 'U', 0, 1)) ?></span>
                            </div>
                        </div>
                        <h4 class="mb-1"><?= esc($usuario['nome']) ?></h4>
                        <p class="text-muted mb-0"><?= esc($usuario['email']) ?></p>
                        <small class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i>Membro desde <?= formatarData($usuario['created_at']) ?>
                        </small>
                    </div>
                    
                    <!-- Estatísticas -->
                    <div class="row g-3 mb-4 stats-grid">
                        <div class="col-6 col-md-3">
                            <div class="stats-card">
                                <div class="icon"><i class="fas fa-star"></i></div>
                                <div class="number"><?= $totalFavoritos ?></div>
                                <div class="label">Favoritos</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stats-card">
                                <div class="icon"><i class="fas fa-calendar-check"></i></div>
                                <div class="number"><?= $totalReservas ?></div>
                                <div class="label">Reservas</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stats-card">
                                <div class="icon"><i class="fas fa-clock"></i></div>
                                <div class="number"><?= date('Y') ?></div>
                                <div class="label">Desde</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stats-card">
                                <div class="icon"><i class="fas fa-shield-alt"></i></div>
                                <div class="number">✓</div>
                                <div class="label">Verificado</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dados Pessoais -->
                    <div class="form-section">
                        <h5><i class="fas fa-user me-2"></i>Dados Pessoais</h5>
                        <form method="POST" onsubmit="return validarPerfil(this)">
                            <input type="hidden" name="acao" value="atualizar_perfil">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Nome Completo <span class="text-danger">*</span></label>
                                <input type="text" name="nome" class="form-control" value="<?= esc($usuario['nome']) ?>" required minlength="3" placeholder="Seu nome completo">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?= esc($usuario['email']) ?>" required placeholder="seu@email.com">
                            </div>
                            
                            <button type="submit" class="btn btn-primary-modern">
                                <i class="fas fa-save me-1"></i> Salvar Alterações
                            </button>
                        </form>
                    </div>
                    
                    <!-- Alterar Senha -->
                    <div class="form-section">
                        <h5><i class="fas fa-lock me-2"></i>Segurança</h5>
                        <form method="POST" onsubmit="return validarSenha(this)">
                            <input type="hidden" name="acao" value="alterar_senha">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Senha Atual <span class="text-danger">*</span></label>
                                <input type="password" name="senha_atual" class="form-control" required placeholder="••••••">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nova Senha <span class="text-danger">*</span></label>
                                <input type="password" name="nova_senha" class="form-control" required minlength="6" placeholder="Mínimo 6 caracteres">
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Mínimo de 6 caracteres</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Confirmar Nova Senha <span class="text-danger">*</span></label>
                                <input type="password" name="confirmar_senha" class="form-control" required placeholder="Repita a nova senha">
                            </div>
                            
                            <button type="submit" class="btn btn-outline-modern">
                                <i class="fas fa-key me-1"></i> Alterar Senha
                            </button>
                        </form>
                    </div>
                    
                    <!-- Botões de Ação -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="minhas-estrelas.php" class="btn btn-primary-modern">
                            <i class="fas fa-star me-2"></i>Ver Meus Favoritos
                        </a>
                        <a href="index.php" class="btn btn-outline-modern">
                            <i class="fas fa-home me-2"></i>Voltar para o Início
                        </a>
                        <a href="logout.php" class="btn btn-outline-danger mt-2">
                            <i class="fas fa-sign-out-alt me-2"></i>Sair da Conta
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>
</section>

<!-- Footer Atualizado -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            
            <!-- Coluna 1: Sobre -->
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
            
            <!-- Coluna 2: Navegação -->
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
                        <a href="tel:+244900000000">+244 900 000 000</a>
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
    new bootstrap.Toast(toastEl, {delay: 3000}).show();
}

// ===== FUNÇÃO: Validar perfil =====
function validarPerfil(form){
    var nome = form.nome.value.trim();
    var email = form.email.value.trim();
    if(nome.length < 3){ 
        showToast('Nome deve ter pelo menos 3 caracteres.', 'error'); 
        form.nome.focus();
        return false; 
    }
    if(!email.includes('@')){ 
        showToast('Email inválido.', 'error'); 
        form.email.focus();
        return false; 
    }
    return true;
}

// ===== FUNÇÃO: Validar senha =====
function validarSenha(form){
    var nova = form.nova_senha.value;
    var confirmar = form.confirmar_senha.value;
    if(nova.length < 6){ 
        showToast('Senha deve ter pelo menos 6 caracteres.', 'error'); 
        form.nova_senha.focus();
        return false; 
    }
    if(nova !== confirmar){ 
        showToast('As senhas não coincidem.', 'error'); 
        form.confirmar_senha.focus();
        return false; 
    }
    return true;
}

// ===== FUNÇÃO: Newsletter =====
function handleNewsletter(e){
    e.preventDefault();
    var email = document.getElementById('newsletterEmail').value;
    if(!email || email.indexOf('@') === -1){
        showToast('Por favor, insira um email válido.', 'error');
        return false;
    }
    showToast('Obrigado por se inscrever! 🎉', 'success');
    document.getElementById('newsletterForm').reset();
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
});
</script>
</body>
</html>