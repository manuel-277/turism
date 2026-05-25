<?php
// ===== INCLUIR CONFIGURAÇÕES =====
include 'configuracoes.php';

// ===== EXIGIR LOGIN =====
requireLogin();

// ===== TOKEN CSRF =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ===== DADOS DOS PACOTES DISPONÍVEIS =====
$pacote = $_GET['pacote'] ?? 'classico';
$pacotes_disponiveis = [
    'classico' => [
        'nome' => 'Angola Clássica',
        'preco_base' => 1200000,
        'duracao_padrao' => 7,
        'descricao' => 'Luanda, Malanje, Huíla e Benguela em 7 dias.'
    ],
    'safari' => [
        'nome' => 'Safári na Natureza',
        'preco_base' => 950000,
        'duracao_padrao' => 5,
        'descricao' => 'Explore o Parque da Kissama com guia especializado.'
    ],
    'praia' => [
        'nome' => 'Praias e Relaxamento',
        'preco_base' => 750000,
        'duracao_padrao' => 7,
        'descricao' => '7 dias nas praias de Benguela e Namibe.'
    ]
];

// Validar pacote selecionado
if (!isset($pacotes_disponiveis[$pacote])) {
    $pacote = 'classico';
}
$pacote_atual = $pacotes_disponiveis[$pacote];

// ===== PROCESSAR RESERVA =====
$msg = "";
$msgTipo = "";
$reservaConfirmada = false;
$reservaId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_reserva'])) {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $msg = "Erro de segurança. Tente novamente.";
        $msgTipo = "error";
        
    } else {
        // Coletar e validar dados
        $data_inicio = $_POST['data_inicio'] ?? '';
        $duracao = intval($_POST['duracao'] ?? 7);
        $pessoas = intval($_POST['pessoas'] ?? 1);
        $observacoes = trim($_POST['observacoes'] ?? '');
        
        // Validações
        $erros = [];
        if (empty($data_inicio)) {
            $erros[] = "Data de início é obrigatória.";
        } elseif (strtotime($data_inicio) < strtotime(date('Y-m-d'))) {
            $erros[] = "A data não pode ser no passado.";
        }
        if ($duracao < 1 || $duracao > 30) {
            $erros[] = "Duração deve ser entre 1 e 30 dias.";
        }
        if ($pessoas < 1 || $pessoas > 20) {
            $erros[] = "Número de pessoas deve ser entre 1 e 20.";
        }
        
        if (!empty($erros)) {
            $msg = implode(" ", $erros);
            $msgTipo = "error";
        } else {
            // Calcular preço total
            $preco_total = calcularPreco($pacote_atual['preco_base'], $duracao, $pessoas);
            
            // Salvar no banco de dados
            try {
                // Criar tabela se não existir
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS reservas (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        usuario_id INT NOT NULL,
                        pacote_id VARCHAR(50) NOT NULL,
                        data_inicio DATE NOT NULL,
                        duracao INT NOT NULL,
                        pessoas INT NOT NULL,
                        preco_total DECIMAL(10,2) NOT NULL,
                        observacoes TEXT,
                        status ENUM('pendente','confirmada','cancelada') DEFAULT 'pendente',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
                
                // Inserir reserva
                $stmt = $pdo->prepare("
                    INSERT INTO reservas (usuario_id, pacote_id, data_inicio, duracao, pessoas, preco_total, observacoes)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $usuario_id,
                    $pacote,
                    $data_inicio,
                    $duracao,
                    $pessoas,
                    $preco_total,
                    $observacoes
                ]);
                
                $reservaId = $pdo->lastInsertId();
                $reservaConfirmada = true;
                $msg = "Reserva confirmada com sucesso! ID: #" . $reservaId;
                $msgTipo = "success";
                
                // Log da ação
                logActivity($usuario_id, 'nova_reserva', 'reservas', $reservaId);
                
            } catch (Exception $e) {
                error_log("Erro ao salvar reserva: " . $e->getMessage());
                $msg = "Erro ao processar reserva. Tente novamente.";
                $msgTipo = "error";
            }
        }
    }
}

// ===== FUNÇÕES AUXILIARES =====
if (!function_exists('calcularPreco')) {
    function calcularPreco($precoBase, $duracao, $pessoas) {
        $precoPorPessoa = $precoBase / 2;
        $ajusteDuracao = $duracao / 7;
        return round($precoPorPessoa * $ajusteDuracao * $pessoas);
    }
}

if (!function_exists('formatarPreco')) {
    function formatarPreco($valor) {
        return 'AOA ' . number_format($valor, 0, ',', '.');
    }
}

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
    <title>Reservar Pacote - Portal de Turismo de Angola</title>
    <meta name="description" content="Finalize sua reserva para o pacote <?= esc($pacote_atual['nome']) ?>.">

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
        [data-theme="dark"] .reservation-card,[data-theme="dark"] .summary-card,[data-theme="dark"] .modal-content { background:#1e293b !important; color:#e2e8f0 !important; }
        [data-theme="dark"] .form-label { color:#e2e8f0 !important; }
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select { background:#0f172a !important; color:#e2e8f0 !important; border-color:#334155 !important; }
        [data-theme="dark"] .navbar { background:#003d33 !important; }
        [data-theme="dark"] .price-display { color:#a7f3d0 !important; }
        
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
        
        .reservation-card { border:none; border-radius:16px; padding:2rem; box-shadow:0 6px 15px rgba(0,0,0,0.08); background:white; }
        @media(max-width:768px){.reservation-card{padding:1.5rem}}
        
        .summary-card { background:var(--light); border-radius:12px; padding:1.5rem; margin:1.5rem 0; border-left:4px solid var(--accent); }
        [data-theme="dark"] .summary-card { background:#0f172a; }
        .summary-item { display:flex; justify-content:space-between; margin:0.5rem 0; font-size:0.95rem; }
        .summary-total { font-size:1.3rem; font-weight:700; color:var(--accent); border-top:2px dashed #cbd5e1; padding-top:1rem; margin-top:1rem; }
        [data-theme="dark"] .summary-total { border-color:#475569; }
        
        .price-display { font-size:1.8rem; font-weight:800; color:var(--accent); text-align:center; margin:1rem 0; }
        
        .btn-primary-modern { background:var(--secondary); color:white; border:none; padding:0.6rem 1.5rem; border-radius:8px; font-weight:600; transition:all 0.2s; }
        .btn-primary-modern:hover { background:var(--primary); transform:translateY(-2px); }
        .btn-outline-modern { background:transparent; color:var(--secondary); border:2px solid var(--secondary); padding:0.6rem 1.5rem; border-radius:8px; font-weight:600; transition:all 0.2s; }
        .btn-outline-modern:hover { background:var(--secondary); color:white; }
        
        #google_translate_element { margin-left:10px; }
        .goog-te-gadget { font-family:'Inter',sans-serif!important; color:white!important; }
        .goog-te-gadget-simple { background:rgba(255,255,255,0.15)!important; border:none!important; border-radius:20px!important; padding:4px 10px!important; }
        .goog-te-gadget-simple span { color:white!important; }
        .goog-te-menu-value span { color:white!important; }
        .goog-te-menu-value span:last-child { display:none; }
        
        .toast { border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); }
        
        .modal-confirm .modal-body { font-size:1.05rem; }
        .modal-confirm .detail-row { display:flex; justify-content:space-between; padding:0.4rem 0; border-bottom:1px dashed #e2e8f0; }
        [data-theme="dark"] .modal-confirm .detail-row { border-color:#334155; }
        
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
            .price-display { font-size:1.4rem; }
            .summary-item { flex-direction:column; gap:0.3rem; }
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

<!-- Modal de Confirmação -->
<div class="modal fade modal-confirm" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2 text-success"></i>Confirmar Reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Revise os dados antes de confirmar:</p>
                <div class="detail-row"><span><strong>Pacote:</strong></span><span id="confPacote">-</span></div>
                <div class="detail-row"><span><strong>Data de Início:</strong></span><span id="confData">-</span></div>
                <div class="detail-row"><span><strong>Duração:</strong></span><span id="confDuracao">-</span></div>
                <div class="detail-row"><span><strong>Pessoas:</strong></span><span id="confPessoas">-</span></div>
                <div class="detail-row summary-total"><span><strong>Total:</strong></span><span id="confTotal">-</span></div>
                <?php if (!empty($_POST['observacoes'] ?? '')): ?>
                <div class="detail-row"><span><strong>Observações:</strong></span><span id="confObs"><?= esc($_POST['observacoes']) ?></span></div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary-modern" id="btnConfirmarFinal">
                    <i class="fas fa-check me-1"></i> Confirmar Reserva
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Sucesso -->
<?php if ($reservaConfirmada && $reservaId): ?>
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body py-4">
                <i class="fas fa-check-circle text-success" style="font-size:4rem; margin-bottom:1rem;"></i>
                <h4 class="mb-3">Reserva Confirmada! 🎉</h4>
                <p class="mb-3">Seu número de reserva é: <strong>#<?= $reservaId ?></strong></p>
                <p class="text-muted mb-4">Você receberá um email com os detalhes em breve.</p>
                <div class="d-grid gap-2">
                    <a href="reservas.php" class="btn btn-primary-modern">Ver Minhas Reservas</a>
                    <a href="pacotes.php" class="btn btn-outline-modern">Explorar Mais Pacotes</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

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
                <li class="nav-item"><a class="nav-link" href="contato.php">Contato</a></li>
                
                <!-- Google Translate -->
                <li class="nav-item ms-2"><div id="google_translate_element"></div></li>
                
                <!-- Perfil -->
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
                        <li><a class="dropdown-item active" href="reservas.php"><i class="fas fa-calendar-check me-2"></i> Reservas</a></li>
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
                
                <!-- Card de Reserva -->
                <div class="reservation-card">
                    
                    <!-- Cabeçalho -->
                    <div class="text-center mb-4">
                        <h2><i class="fas fa-calendar-check me-2"></i>Finalizar Reserva</h2>
                        <p class="text-muted mb-0">Pacote: <strong><?= esc($pacote_atual['nome']) ?></strong></p>
                        <p class="text-muted"><?= esc($pacote_atual['descricao']) ?></p>
                    </div>
                    
                    <!-- Preço Base -->
                    <div class="price-display">
                        <i class="fas fa-tag me-1"></i>
                        A partir de <?= formatarPreco($pacote_atual['preco_base']) ?>
                    </div>
                    
                    <!-- Formulário -->
                    <form id="bookingForm" method="POST" onsubmit="return confirmarReserva(event)">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="pacote" value="<?= esc($pacote) ?>">
                        <input type="hidden" name="usuario_id" value="<?= esc($usuario_id) ?>">
                        
                        <!-- Dados do Usuário -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" value="<?= esc($user_name) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= esc($_SESSION['usuario']['email'] ?? '') ?>" readonly>
                            </div>
                        </div>
                        
                        <!-- Dados da Reserva -->
                        <div class="mb-3">
                            <label class="form-label">Data de Início <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="data_inicio" id="dataInicio" 
                                   min="<?= date('Y-m-d') ?>" required>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Duração (dias) <span class="text-danger">*</span></label>
                                <select class="form-select" name="duracao" id="duracao" required onchange="calcularPrecoTotal()">
                                    <option value="3">3 dias</option>
                                    <option value="5">5 dias</option>
                                    <option value="7" selected>7 dias</option>
                                    <option value="10">10 dias</option>
                                    <option value="14">14 dias</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Número de Pessoas <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="pessoas" id="pessoas" 
                                       min="1" max="20" value="2" required onchange="calcularPrecoTotal()">
                            </div>
                        </div>
                        
                        <!-- Resumo de Preço -->
                        <div class="summary-card">
                            <h6 class="mb-3"><i class="fas fa-calculator me-1"></i>Resumo do Preço</h6>
                            <div class="summary-item"><span>Preço base:</span><span id="resumoBase"><?= formatarPreco($pacote_atual['preco_base']) ?></span></div>
                            <div class="summary-item"><span>Duração:</span><span><span id="resumoDuracao">7</span> dias</span></div>
                            <div class="summary-item"><span>Pessoas:</span><span id="resumoPessoas">2</span></div>
                            <div class="summary-item summary-total"><span>Total Estimado:</span><span id="resumoTotal"><?= formatarPreco($pacote_atual['preco_base']) ?></span></div>
                            <small class="text-muted d-block mt-2"><i class="fas fa-info-circle me-1"></i>Preço final confirmado após análise da equipe.</small>
                        </div>
                        
                        <!-- Observações -->
                        <div class="mb-4">
                            <label class="form-label">Observações Especiais</label>
                            <textarea class="form-control" name="observacoes" id="observacoes" rows="3" 
                                      placeholder="Ex: Restrições alimentares, preferências de quarto, etc."></textarea>
                        </div>
                        
                        <!-- Botão de Envio -->
                        <button type="submit" class="btn btn-primary-modern w-100 py-2">
                            <i class="fas fa-arrow-right me-2"></i>Continuar para Confirmação
                        </button>
                    </form>
                    
                    <!-- Links Úteis -->
                    <div class="text-center mt-4">
                        <a href="pacotes.php" class="text-muted"><i class="fas fa-arrow-left me-1"></i>Voltar para Pacotes</a>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>
</section>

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
// ===== DADOS DO PACOTE =====
var precoBase = <?= json_encode($pacote_atual['preco_base']) ?>;
var duracaoPadrao = <?= json_encode($pacote_atual['duracao_padrao']) ?>;

// ===== FUNÇÃO: Escapar HTML =====
function esc(str){
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ===== FUNÇÃO: Formatar preço =====
function formatarPreco(valor){
    return 'AOA ' + valor.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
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

// ===== FUNÇÃO: Calcular preço total =====
function calcularPrecoTotal(){
    var duracao = parseInt(document.getElementById('duracao').value) || duracaoPadrao;
    var pessoas = parseInt(document.getElementById('pessoas').value) || 2;
    
    var precoPorPessoa = precoBase / 2;
    var ajusteDuracao = duracao / 7;
    var total = Math.round(precoPorPessoa * ajusteDuracao * pessoas);
    
    document.getElementById('resumoDuracao').textContent = duracao;
    document.getElementById('resumoPessoas').textContent = pessoas;
    document.getElementById('resumoTotal').textContent = formatarPreco(total);
    
    return total;
}

// ===== FUNÇÃO: Confirmar reserva =====
function confirmarReserva(e){
    e.preventDefault();
    
    var dataInicio = document.getElementById('dataInicio').value;
    var duracao = document.getElementById('duracao').value;
    var pessoas = document.getElementById('pessoas').value;
    var observacoes = document.getElementById('observacoes').value;
    var total = calcularPrecoTotal();
    
    var hoje = new Date().toISOString().split('T')[0];
    if(dataInicio < hoje){
        showToast('A data não pode ser no passado.', 'error');
        return false;
    }
    
    document.getElementById('confPacote').textContent = '<?= esc($pacote_atual['nome']) ?>';
    document.getElementById('confData').textContent = formatarDataBrasileira(dataInicio);
    document.getElementById('confDuracao').textContent = duracao + ' dias';
    document.getElementById('confPessoas').textContent = pessoas + ' pessoa' + (pessoas > 1 ? 's' : '');
    document.getElementById('confTotal').textContent = formatarPreco(total);
    document.getElementById('confObs').textContent = observacoes || 'Nenhuma';
    
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
    
    return false;
}

// ===== FUNÇÃO: Format data para exibição =====
function formatarDataBrasileira(dataISO){
    if(!dataISO) return '-';
    var partes = dataISO.split('-');
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

// ===== FUNÇÃO: Enviar formulário após confirmação =====
document.getElementById('btnConfirmarFinal').addEventListener('click', function(){
    var inputConfirmado = document.createElement('input');
    inputConfirmado.type = 'hidden';
    inputConfirmado.name = 'confirmar_reserva';
    inputConfirmado.value = '1';
    document.getElementById('bookingForm').appendChild(inputConfirmado);
    
    var modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
    modal.hide();
    
    document.getElementById('bookingForm').submit();
});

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
    
    // Calcular preço inicial
    calcularPrecoTotal();
    
    // Definir data mínima
    var hoje = new Date().toISOString().split('T')[0];
    document.getElementById('dataInicio').min = hoje;
    document.getElementById('dataInicio').value = hoje;
    
    // Mostrar toast PHP
    <?php if (!empty($msg)): ?>
        showToast('<?= esc($msg) ?>', '<?= $msgTipo ?>');
    <?php endif; ?>
    
    // Mostrar modal de sucesso
    <?php if ($reservaConfirmada): ?>
        new bootstrap.Modal(document.getElementById('successModal')).show();
    <?php endif; ?>
});
</script>
</body>
</html>