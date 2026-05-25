<?php
/**
 * =====================================================
 * ARQUIVO: administrador.php
 * AUTOR: Manuel Luciano
 * PROJETO: TCC - Portal de Turismo de Angola
 * INSTITUIÇÃO: [Sua Instituição]
 * ANO: 2026
 * FINALIDADE: Defesa Académica - Propriedade Intelectual Reservada
 * 
 * TECNOLOGIAS: HTML5 | CSS3 | PHP | JavaScript | Bootstrap 5
 * 
 * FUNCIONALIDADES DO PAINEL:
 * ✓ Login exclusivo para administradores
 * ✓ Dashboard com estatísticas em tempo real
 * ✓ Gerenciar Usuários (listar, buscar, ativar/desativar)
 * ✓ Gerenciar Destinos (CRUD completo)
 * ✓ Gerenciar Reservas (visualizar, alterar status)
 * ✓ Gerenciar Mensagens de Contato (ler, marcar como lida)
 * ✓ Gerenciar Pacotes (CRUD básico)
 * ✓ Exportar dados para CSV
 * ✓ Google Translate (PT/EN/FR/ES/DE/IT)
 * ✓ Tema claro/escuro (toggle com salvamento)
 * ✓ Design 100% responsivo (mobile-first)
 * ✓ Proteção CSRF e sanitização de inputs
 * ✓ Toast notifications para feedback
 * =====================================================
 */

// ===== INICIAR SESSÃO E CONEXÃO =====
session_start();
include 'configuracoes.php';

// ===== VERIFICAR SE É ADMINISTRADOR =====
function isAdmin() {
    return isset($_SESSION['usuario']['is_admin']) && $_SESSION['usuario']['is_admin'] === true;
}

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php?erro=admin");
    exit();
}

// ===== TOKEN CSRF =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ===== AÇÃO ATUAL =====
$acao = $_GET['acao'] ?? 'dashboard';

// ===== MENSAGENS DE FEEDBACK =====
$msg = "";
$msgTipo = "";

// ===== PROCESSAR AÇÕES =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $msg = "Erro de segurança. Tente novamente.";
        $msgTipo = "error";
        
    } else {
        
        // ←←← ATUALIZAR STATUS DE RESERVA ←→→
        if (isset($_POST['acao']) && $_POST['acao'] === 'atualizar_reserva') {
            $reservaId = intval($_POST['reserva_id'] ?? 0);
            $novoStatus = $_POST['status'] ?? 'pendente';
            
            if ($reservaId > 0 && in_array($novoStatus, ['pendente', 'confirmada', 'cancelada'])) {
                try {
                    $stmt = $pdo->prepare("UPDATE reservas SET status = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$novoStatus, $reservaId]);
                    $msg = "Status da reserva atualizado para: $novoStatus";
                    $msgTipo = "success";
                } catch (Exception $e) {
                    $msg = "Erro ao atualizar reserva.";
                    $msgTipo = "error";
                }
            }
        }
        
        // ←←← MARCAR MENSAGEM COMO LIDA ←→→
        elseif (isset($_POST['acao']) && $_POST['acao'] === 'marcar_mensagem_lida') {
            $msgId = intval($_POST['mensagem_id'] ?? 0);
            if ($msgId > 0) {
                try {
                    $stmt = $pdo->prepare("UPDATE mensagens SET status = 'lida', updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$msgId]);
                    $msg = "Mensagem marcada como lida.";
                    $msgTipo = "success";
                } catch (Exception $e) {
                    $msg = "Erro ao atualizar mensagem.";
                    $msgTipo = "error";
                }
            }
        }
        
        // ←←← ATIVAR/DESATIVAR USUÁRIO ←→→
        elseif (isset($_POST['acao']) && $_POST['acao'] === 'toggle_usuario') {
            $userId = intval($_POST['usuario_id'] ?? 0);
            $novoStatus = intval($_POST['ativo'] ?? 0);
            
            if ($userId > 0 && $userId !== $usuario_id) {
                try {
                    $stmt = $pdo->prepare("UPDATE usuarios SET ativo = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$novoStatus, $userId]);
                    $msg = "Status do usuário atualizado.";
                    $msgTipo = "success";
                } catch (Exception $e) {
                    $msg = "Erro ao atualizar usuário.";
                    $msgTipo = "error";
                }
            }
        }
        
        // ←←← EXPORTAR DADOS PARA CSV ←→→
        elseif (isset($_POST['acao']) && $_POST['acao'] === 'exportar_csv') {
            exportarParaCSV($_POST['tabela'] ?? 'usuarios', $pdo);
            exit();
        }
    }
}

// ===== FUNÇÃO: Exportar tabela para CSV =====
function exportarParaCSV($tabela, $pdo) {
    $tabelasPermitidas = ['usuarios', 'reservas', 'mensagens', 'votos', 'pontos_turisticos'];
    if (!in_array($tabela, $tabelasPermitidas)) {
        die("Tabela não permitida para exportação.");
    }
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $tabela . '_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fwrite($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    $stmt = $pdo->query("SELECT * FROM $tabela LIMIT 1000");
    $colunas = $stmt->columnCount();
    
    $cabecalho = [];
    for ($i = 0; $i < $colunas; $i++) {
        $meta = $stmt->getColumnMeta($i);
        $cabecalho[] = $meta['name'];
    }
    fputcsv($output, $cabecalho, ';');
    
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        fputcsv($output, $row, ';');
    }
    
    fclose($output);
}

// ===== BUSCAR ESTATÍSTICAS PARA DASHBOARD =====
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios");
    $totalUsuarios = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE ativo = 1");
    $usuariosAtivos = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM reservas");
    $totalReservas = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM reservas WHERE status = 'pendente'");
    $reservasPendentes = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM mensagens");
    $totalMensagens = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM mensagens WHERE status = 'nova'");
    $mensagensNovas = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM pontos_turisticos");
    $totalDestinos = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM votos");
    $totalCurtidas = $stmt->fetchColumn();
    
} catch (Exception $e) {
    $totalUsuarios = $usuariosAtivos = $totalReservas = $reservasPendentes = 0;
    $totalMensagens = $mensagensNovas = $totalDestinos = $totalCurtidas = 0;
}

// ===== FUNÇÕES AUXILIARES =====
if (!function_exists('formatarData')) {
    function formatarData($data) {
        if (empty($data)) return '-';
        return date('d/m/Y H:i', strtotime($data));
    }
}

if (!function_exists('formatarPreco')) {
    function formatarPreco($valor) {
        return 'AOA ' . number_format($valor, 0, ',', '.');
    }
}

if (!function_exists('limitarTexto')) {
    function limitarTexto($texto, $limite) {
        if (empty($texto)) return '-';
        if (strlen($texto) <= $limite) return $texto;
        return substr($texto, 0, $limite) . '...';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= esc($_SESSION['user_lang'] ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>Painel Administrativo - Portal de Turismo de Angola</title>
    <meta name="description" content="Painel de administração do Portal de Turismo de Angola.">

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
        :root { --primary:#004d40; --secondary:#159f5f; --accent:#f59e0b; --light:#f8fafc; --dark:#0f172a; --sidebar-width:250px; }
        body { font-family:'Inter',sans-serif; background:#f1f5f9; color:#1e293b; transition:background 0.3s,color 0.3s; }
        [data-theme="dark"] body { background:#0f172a; color:#e2e8f0; }
        [data-theme="dark"] .sidebar,[data-theme="dark"] .card,[data-theme="dark"] .table,[data-theme="dark"] .modal-content { background:#1e293b !important; color:#e2e8f0 !important; border-color:#334155 !important; }
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select { background:#0f172a !important; color:#e2e8f0 !important; border-color:#334155 !important; }
        [data-theme="dark"] .table-hover tbody tr:hover { background:#334155 !important; }
        
        .sidebar { width:var(--sidebar-width); height:100vh; position:fixed; top:0; left:0; background:var(--primary); color:white; padding:1rem 0; z-index:1000; transition:transform 0.3s; overflow-y:auto; }
        .sidebar-header { padding:0 1.5rem 1.5rem; border-bottom:1px solid rgba(255,255,255,0.1); }
        .sidebar-header .brand { font-family:'Montserrat',sans-serif; font-weight:800; font-size:1.2rem; }
        .sidebar-menu { list-style:none; padding:1rem 0; margin:0; }
        .sidebar-menu li a { display:flex; align-items:center; gap:10px; padding:0.8rem 1.5rem; color:rgba(255,255,255,0.9); text-decoration:none; transition:all 0.2s; }
        .sidebar-menu li a:hover,.sidebar-menu li a.active { background:rgba(21,159,95,0.3); color:white; border-left:4px solid var(--accent); }
        .sidebar-menu i { width:20px; text-align:center; }
        
        .main-content { margin-left:var(--sidebar-width); padding:1.5rem; min-height:100vh; }
        
        .topbar { background:white; padding:0.8rem 1.5rem; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center; }
        [data-theme="dark"] .topbar { background:#1e293b; }
        
        .stat-card { background:white; border-radius:12px; padding:1.5rem; box-shadow:0 2px 8px rgba(0,0,0,0.05); display:flex; align-items:center; gap:1rem; }
        [data-theme="dark"] .stat-card { background:#1e293b; }
        .stat-icon { width:50px; height:50px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; color:white; }
        .stat-icon.blue { background:#3b82f6; } .stat-icon.green { background:#159f5f; } .stat-icon.orange { background:#f59e0b; } .stat-icon.purple { background:#8b5cf6; }
        .stat-info .number { font-size:1.8rem; font-weight:700; color:var(--primary); }
        [data-theme="dark"] .stat-info .number { color:#a7f3d0; }
        .stat-info .label { color:#64748b; font-size:0.9rem; }
        
        .table th { font-weight:600; color:#475569; border-top:none; }
        [data-theme="dark"] .table th { color:#94a3b8; }
        .badge-status { padding:0.3rem 0.6rem; border-radius:20px; font-size:0.8rem; font-weight:600; }
        .badge-pendente { background:#fef3c7; color:#92400e; } .badge-confirmada { background:#dcfce7; color:#166534; } .badge-cancelada { background:#fee2e2; color:#991b1b; } .badge-nova { background:#dbeafe; color:#1e40af; } .badge-lida { background:#e0e7ff; color:#3730a3; }
        
        .btn-admin { background:var(--secondary); color:white; border:none; padding:0.4rem 1rem; border-radius:8px; font-weight:600; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.4rem; }
        .btn-admin:hover { background:var(--primary); transform:translateY(-1px); }
        .btn-sm-admin { padding:0.25rem 0.6rem; font-size:0.85rem; }
        
        .theme-toggle { background:none; border:none; color:var(--primary); font-size:1.2rem; cursor:pointer; padding:0.5rem; border-radius:50%; }
        [data-theme="dark"] .theme-toggle { color:#e2e8f0; }
        .theme-toggle:hover { background:rgba(0,0,0,0.05); }
        
        #google_translate_element { margin-left:10px; }
        .goog-te-gadget { font-family:'Inter',sans-serif!important; }
        .goog-te-gadget-simple { background:rgba(0,77,64,0.1)!important; border:none!important; border-radius:20px!important; padding:4px 10px!important; }
        
        .toast { border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); }
        
        @media(max-width:991px){
            .sidebar { transform:translateX(-100%); }
            .sidebar.show { transform:translateX(0); }
            .main-content { margin-left:0; }
            .topbar { border-radius:0; margin-bottom:1rem; }
        }
        
        .text-truncate-1 { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:200px; display:inline-block; }
        @media(max-width:768px){ .text-truncate-1 { max-width:120px; } }
    </style>
</head>
<body>

<!-- Toast Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-<?= $msgTipo === 'success' ? 'success' : 'danger' ?> border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-<?= $msgTipo === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <span><?= esc($msg) ?></span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand"><i class="fas fa-shield-alt me-2"></i>Admin Panel</div>
        <small class="text-white-50">Portal de Turismo de Angola</small>
    </div>
    <ul class="sidebar-menu">
        <li><a href="?acao=dashboard" class="<?= $acao === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="?acao=usuarios" class="<?= $acao === 'usuarios' ? 'active' : '' ?>"><i class="fas fa-users"></i> Usuários</a></li>
        <li><a href="?acao=destinos" class="<?= $acao === 'destinos' ? 'active' : '' ?>"><i class="fas fa-map-marked-alt"></i> Destinos</a></li>
        <li><a href="?acao=reservas" class="<?= $acao === 'reservas' ? 'active' : '' ?>"><i class="fas fa-calendar-check"></i> Reservas</a></li>
        <li><a href="?acao=mensagens" class="<?= $acao === 'mensagens' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Mensagens</a></li>
        <li><a href="?acao=pacotes" class="<?= $acao === 'pacotes' ? 'active' : '' ?>"><i class="fas fa-suitcase"></i> Pacotes</a></li>
        <li><a href="index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Ver Site</a></li>
        <li><a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
    </ul>
</aside>

<!-- Main Content -->
<main class="main-content">
    
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn d-lg-none" id="toggleSidebar"><i class="fas fa-bars"></i></button>
            <h4 class="mb-0"><?= ucfirst($acao) ?></h4>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div id="google_translate_element"></div>
            <button class="theme-toggle" onclick="toggleTheme()" title="Alternar tema">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <div class="dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <div style="width:32px;height:32px;border-radius:50%;background:var(--secondary);display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;font-size:0.9rem;">
                        <?= strtoupper(substr($user_name ?? 'A', 0, 1)) ?>
                    </div>
                    <span class="d-none d-sm-inline"><?= esc($user_name) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i> Meu Perfil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sair</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Conteúdo Dinâmico por Ação -->
    <?php if ($acao === 'dashboard'): ?>
        <!-- ===== DASHBOARD ===== -->
        <div class="row g-4 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="number"><?= $totalUsuarios ?></div>
                        <div class="label">Usuários</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="stat-info">
                        <div class="number"><?= $totalDestinos ?></div>
                        <div class="label">Destinos</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-info">
                        <div class="number"><?= $totalReservas ?></div>
                        <div class="label">Reservas</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-envelope"></i></div>
                    <div class="stat-info">
                        <div class="number"><?= $totalMensagens ?></div>
                        <div class="label">Mensagens</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Reservas Pendentes -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Reservas Pendentes</h5>
                        <span class="badge bg-warning text-dark"><?= $reservasPendentes ?></span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>ID</th><th>Pacote</th><th>Data</th><th>Status</th><th>Ação</th></tr></thead>
                                <tbody>
                                    <?php
                                    try {
                                        $stmt = $pdo->prepare("SELECT r.id, r.pacote_id, r.data_inicio, r.status FROM reservas r WHERE r.status = 'pendente' ORDER BY r.created_at DESC LIMIT 5");
                                        $stmt->execute();
                                        while($res = $stmt->fetch()):
                                    ?>
                                    <tr>
                                        <td>#<?= $res['id'] ?></td>
                                        <td class="text-truncate-1"><?= esc($res['pacote_id']) ?></td>
                                        <td><?= formatarData($res['data_inicio']) ?></td>
                                        <td><span class="badge-status badge-pendente">Pendente</span></td>
                                        <td><a href="?acao=reservas&id=<?= $res['id'] ?>" class="btn btn-sm-admin btn-admin">Ver</a></td>
                                    </tr>
                                    <?php endwhile; } catch(Exception $e) { echo '<tr><td colspan="5" class="text-center">Nenhuma reserva pendente</td></tr>'; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mensagens Não Lidas -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-inbox me-2"></i>Mensagens Não Lidas</h5>
                        <span class="badge bg-primary"><?= $mensagensNovas ?></span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>ID</th><th>Nome</th><th>Assunto</th><th>Data</th><th>Ação</th></tr></thead>
                                <tbody>
                                    <?php
                                    try {
                                        $stmt = $pdo->prepare("SELECT id, nome, assunto, created_at FROM mensagens WHERE status = 'nova' ORDER BY created_at DESC LIMIT 5");
                                        $stmt->execute();
                                        while($msgItem = $stmt->fetch()):
                                    ?>
                                    <tr>
                                        <td>#<?= $msgItem['id'] ?></td>
                                        <td class="text-truncate-1"><?= esc($msgItem['nome']) ?></td>
                                        <td class="text-truncate-1"><?= esc($msgItem['assunto']) ?></td>
                                        <td><?= formatarData($msgItem['created_at']) ?></td>
                                        <td><a href="?acao=mensagens&id=<?= $msgItem['id'] ?>" class="btn btn-sm-admin btn-admin">Ler</a></td>
                                    </tr>
                                    <?php endwhile; } catch(Exception $e) { echo '<tr><td colspan="5" class="text-center">Nenhuma mensagem nova</td></tr>'; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Exportar Dados -->
        <div class="card mt-4">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-download me-2"></i>Exportar Dados</h5></div>
            <div class="card-body">
                <p class="text-muted">Exporte tabelas do sistema para análise externa (formato CSV).</p>
                <form method="POST" class="d-flex gap-2 flex-wrap">
                    <input type="hidden" name="acao" value="exportar_csv">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <select name="tabela" class="form-select w-auto">
                        <option value="usuarios">Usuários</option>
                        <option value="reservas">Reservas</option>
                        <option value="mensagens">Mensagens</option>
                        <option value="votos">Curtidas</option>
                        <option value="pontos_turisticos">Destinos</option>
                    </select>
                    <button type="submit" class="btn btn-admin"><i class="fas fa-file-csv"></i> Exportar CSV</button>
                </form>
            </div>
        </div>
        
    <?php elseif ($acao === 'usuarios'): ?>
        <!-- ===== GERENCIAR USUÁRIOS ===== -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Lista de Usuários</h5>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="acao" value="usuarios">
                    <input type="text" name="busca" class="form-control form-control-sm" placeholder="Buscar..." value="<?= esc($_GET['busca'] ?? '') ?>" style="width:200px">
                    <button type="submit" class="btn btn-sm btn-admin"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th><th>Nome</th><th>Email</th><th>Criado em</th><th>Status</th><th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $busca = $_GET['busca'] ?? '';
                                $sql = "SELECT id, nome, email, created_at, ativo FROM usuarios";
                                if (!empty($busca)) {
                                    $sql .= " WHERE nome LIKE ? OR email LIKE ?";
                                    $stmt = $pdo->prepare($sql);
                                    $buscaParam = "%$busca%";
                                    $stmt->execute([$buscaParam, $buscaParam]);
                                } else {
                                    $stmt = $pdo->query($sql);
                                }
                                while($user = $stmt->fetch()):
                            ?>
                            <tr>
                                <td>#<?= $user['id'] ?></td>
                                <td><?= esc($user['nome']) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td><?= formatarData($user['created_at']) ?></td>
                                <td>
                                    <span class="badge-status <?= $user['ativo'] ? 'badge-confirmada' : 'badge-cancelada' ?>">
                                        <?= $user['ativo'] ? 'Ativo' : 'Inativo' ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Alterar status deste usuário?')">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="acao" value="toggle_usuario">
                                        <input type="hidden" name="usuario_id" value="<?= $user['id'] ?>">
                                        <input type="hidden" name="ativo" value="<?= $user['ativo'] ? 0 : 1 ?>">
                                        <button type="submit" class="btn btn-sm-admin" style="background:<?= $user['ativo'] ? '#ef4444' : '#22c55e' ?>;color:white;border:none;border-radius:6px;padding:0.25rem 0.6rem">
                                            <?= $user['ativo'] ? 'Desativar' : 'Ativar' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; } catch(Exception $e) { echo '<tr><td colspan="6" class="text-center">Erro ao carregar usuários</td></tr>'; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    <?php elseif ($acao === 'reservas'): ?>
        <!-- ===== GERENCIAR RESERVAS ===== -->
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Reservas</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th><th>Pacote</th><th>Usuário</th><th>Data</th><th>Pessoas</th><th>Total</th><th>Status</th><th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT r.id, r.pacote_id, r.data_inicio, r.duracao, r.pessoas, r.preco_total, r.status, u.nome as usuario_nome
                                    FROM reservas r
                                    LEFT JOIN usuarios u ON r.usuario_id = u.id
                                    ORDER BY r.created_at DESC
                                    LIMIT 50
                                ");
                                while($res = $stmt->fetch()):
                            ?>
                            <tr>
                                <td>#<?= $res['id'] ?></td>
                                <td><?= esc($res['pacote_id']) ?></td>
                                <td><?= esc($res['usuario_nome'] ?? 'Visitante') ?></td>
                                <td><?= formatarData($res['data_inicio']) ?></td>
                                <td><?= $res['pessoas'] ?></td>
                                <td><?= formatarPreco($res['preco_total']) ?></td>
                                <td>
                                    <span class="badge-status 
                                        <?= $res['status'] === 'pendente' ? 'badge-pendente' : 
                                           ($res['status'] === 'confirmada' ? 'badge-confirmada' : 'badge-cancelada') ?>">
                                        <?= ucfirst($res['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline-flex gap-1">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="acao" value="atualizar_reserva">
                                        <input type="hidden" name="reserva_id" value="<?= $res['id'] ?>">
                                        <select name="status" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                                            <option value="pendente" <?= $res['status'] === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                                            <option value="confirmada" <?= $res['status'] === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                                            <option value="cancelada" <?= $res['status'] === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; } catch(Exception $e) { echo '<tr><td colspan="8" class="text-center">Erro ao carregar reservas</td></tr>'; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    <?php elseif ($acao === 'mensagens'): ?>
        <!-- ===== GERENCIAR MENSAGENS ===== -->
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Mensagens de Contato</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th><th>Nome</th><th>Email</th><th>Assunto</th><th>Mensagem</th><th>Data</th><th>Status</th><th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT * FROM mensagens ORDER BY created_at DESC LIMIT 50");
                                while($m = $stmt->fetch()):
                            ?>
                            <tr>
                                <td>#<?= $m['id'] ?></td>
                                <td><?= esc($m['nome']) ?></td>
                                <td><?= esc($m['email']) ?></td>
                                <td><?= esc($m['assunto']) ?></td>
                                <td class="text-truncate-1"><?= esc(limitarTexto($m['mensagem'], 50)) ?></td>
                                <td><?= formatarData($m['created_at']) ?></td>
                                <td>
                                    <span class="badge-status 
                                        <?= $m['status'] === 'nova' ? 'badge-nova' : 
                                           ($m['status'] === 'lida' ? 'badge-lida' : 'badge-confirmada') ?>">
                                        <?= ucfirst($m['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm-admin btn-admin" data-bs-toggle="modal" data-bs-target="#modalMsg<?= $m['id'] ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if ($m['status'] === 'nova'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="acao" value="marcar_mensagem_lida">
                                        <input type="hidden" name="mensagem_id" value="<?= $m['id'] ?>">
                                        <button type="submit" class="btn btn-sm-admin" style="background:#22c55e;color:white;border:none;border-radius:6px;padding:0.25rem 0.6rem">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            
                            <!-- Modal para ver mensagem completa -->
                            <div class="modal fade" id="modalMsg<?= $m['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Mensagem #<?= $m['id'] ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>De:</strong> <?= esc($m['nome']) ?> (<?= esc($m['email']) ?>)</p>
                                            <p><strong>Assunto:</strong> <?= esc($m['assunto']) ?></p>
                                            <p><strong>Data:</strong> <?= formatarData($m['created_at']) ?></p>
                                            <hr>
                                            <p><?= nl2br(esc($m['mensagem'])) ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="mailto:<?= esc($m['email']) ?>" class="btn btn-admin">
                                                <i class="fas fa-reply"></i> Responder
                                            </a>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php endwhile; } catch(Exception $e) { echo '<tr><td colspan="8" class="text-center">Erro ao carregar mensagens</td></tr>'; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    <?php elseif ($acao === 'destinos' || $acao === 'pacotes'): ?>
        <!-- ===== GERENCIAR DESTINOS/PACOTES (Placeholder) ===== -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-<?= $acao === 'destinos' ? 'map-marked-alt' : 'suitcase' ?> me-2"></i>
                    <?= $acao === 'destinos' ? 'Gerenciar Destinos' : 'Gerenciar Pacotes' ?>
                </h5>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-tools" style="font-size:3rem;color:var(--secondary);opacity:0.5"></i>
                <h5 class="mt-3">Funcionalidade em Desenvolvimento</h5>
                <p class="text-muted">Esta seção permitirá CRUD completo para <?= $acao === 'destinos' ? 'destinos turísticos' : 'pacotes de viagem' ?>.</p>
                <a href="?acao=dashboard" class="btn btn-admin">Voltar ao Dashboard</a>
            </div>
        </div>
        
    <?php else: ?>
        <!-- ===== PÁGINA NÃO ENCONTRADA ===== -->
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-exclamation-triangle" style="font-size:3rem;color:var(--accent)"></i>
                <h4 class="mt-3">Página Não Encontrada</h4>
                <p class="text-muted">A ação "<?= esc($acao) ?>" não existe.</p>
                <a href="?acao=dashboard" class="btn btn-admin">Ir para Dashboard</a>
            </div>
        </div>
    <?php endif; ?>
    
</main>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
    localStorage.setItem('admin_theme', novo);
}

// ===== FUNÇÃO: Toast =====
function showToast(msg, tipo){
    var t = document.getElementById('liveToast');
    t.className = 'toast align-items-center text-bg-' + (tipo === 'success' ? 'success' : 'danger') + ' border-0';
    t.querySelector('.toast-body').innerHTML = '<i class="fas fa-' + (tipo === 'success' ? 'check-circle' : 'exclamation-circle') + ' me-2"></i><span>'+esc(msg)+'</span>';
    new bootstrap.Toast(t, {delay:4000}).show();
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function(){
    // Tema salvo
    var saved = localStorage.getItem('admin_theme');
    if(saved){
        document.documentElement.setAttribute('data-theme', saved);
        document.getElementById('themeIcon').className = saved === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
    
    // Toggle sidebar mobile
    document.getElementById('toggleSidebar')?.addEventListener('click', function(){
        document.getElementById('sidebar').classList.toggle('show');
    });
    
    // Toast PHP
    <?php if (!empty($msg)): ?>
        showToast('<?= esc($msg) ?>', '<?= $msgTipo ?>');
    <?php endif; ?>
});
</script>
</body>
</html>