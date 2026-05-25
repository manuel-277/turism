<?php
// recuperar-senha.php
// Recuperação de senha por email

include 'configuracoes.php';
requireGuest(); // Só acessível se NÃO estiver logado

$mensagem = "";
$sucesso = false;
$email_enviado = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $token = $_POST['token'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    $acao = $_POST['acao'] ?? 'solicitar';

    if ($acao === 'solicitar') {
        // Solicitar recuperação
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mensagem = "Por favor, insira um email válido.";
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, nome FROM usuarios WHERE email = ? AND ativo = 1");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user) {
                    // Gera token único
                    $token = bin2hex(random_bytes(32));
                    $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    
                    // Salva token no banco
                    $stmt = $pdo->prepare("INSERT INTO recuperacao_senha (usuario_id, token, expira_em, usado) VALUES (?, ?, ?, 0)");
                    $stmt->execute([$user['id'], $token, $expira]);
                    
                    // ENVIO DE EMAIL (simulado - configurar SMTP real em produção)
                    $link = url("recuperar-senha.php?token=$token&email=" . urlencode($email));
                    $assunto = "Recuperação de Senha - Portal de Turismo de Angola";
                    $corpo = "Olá {$user['nome']},\n\n";
                    $corpo .= "Recebemos uma solicitação para recuperar sua senha.\n";
                    $corpo .= "Clique no link abaixo para criar uma nova senha:\n\n";
                    $corpo .= "$link\n\n";
                    $corpo .= "Este link expira em 1 hora.\n";
                    $corpo .= "Se você não solicitou esta recuperação, ignore este email.\n\n";
                    $corpo .= "Atenciosamente,\nEquipe Portal de Turismo de Angola";
                    
                    // mail($email, $assunto, $corpo); // ← Descomente em produção com SMTP configurado
                    
                    $email_enviado = $email;
                    $mensagem = "Se este email estiver cadastrado, você receberá instruções para recuperar sua senha.";
                    $sucesso = true;
                } else {
                    // Mensagem genérica por segurança
                    $mensagem = "Se este email estiver cadastrado, você receberá instruções para recuperar sua senha.";
                    $sucesso = true;
                }
            } catch (Exception $e) {
                error_log("Erro na recuperação: " . $e->getMessage());
                $mensagem = "Erro ao processar solicitação. Tente novamente.";
            }
        }
    } elseif ($acao === 'redefinir' && !empty($token) && !empty($email)) {
        // Redefinir senha
        if (empty($nova_senha) || empty($confirmar_senha)) {
            $mensagem = "Preencha todos os campos de senha.";
        } elseif (strlen($nova_senha) < 6) {
            $mensagem = "A nova senha deve ter pelo menos 6 caracteres.";
        } elseif ($nova_senha !== $confirmar_senha) {
            $mensagem = "As senhas não coincidem.";
        } else {
            try {
                // Verifica token
                $stmt = $pdo->prepare("
                    SELECT r.usuario_id 
                    FROM recuperacao_senha r
                    INNER JOIN usuarios u ON r.usuario_id = u.id
                    WHERE r.token = ? AND u.email = ? AND r.usado = 0 AND r.expira_em > NOW()
                ");
                $stmt->execute([$token, $email]);
                $valido = $stmt->fetch();

                if ($valido) {
                    // Atualiza senha
                    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
                    $stmt->execute([$senha_hash, $valido['usuario_id']]);
                    
                    // Marca token como usado
                    $stmt = $pdo->prepare("UPDATE recuperacao_senha SET usado = 1, usado_em = NOW() WHERE token = ?");
                    $stmt->execute([$token]);
                    
                    $mensagem = "Senha alterada com sucesso! Faça login com sua nova senha.";
                    $sucesso = true;
                } else {
                    $mensagem = "Link inválido ou expirado. Solicite uma nova recuperação.";
                }
            } catch (Exception $e) {
                error_log("Erro ao redefinir senha: " . $e->getMessage());
                $mensagem = "Erro ao processar alteração. Tente novamente.";
            }
        }
    }
}

// Verifica se está no modo de redefinição (via link do email)
$modo_redefinir = false;
$token_get = $_GET['token'] ?? '';
$email_get = $_GET['email'] ?? '';

if (!empty($token_get) && !empty($email_get)) {
    try {
        $stmt = $pdo->prepare("
            SELECT r.id, u.nome 
            FROM recuperacao_senha r
            INNER JOIN usuarios u ON r.usuario_id = u.id
            WHERE r.token = ? AND u.email = ? AND r.usado = 0 AND r.expira_em > NOW()
        ");
        $stmt->execute([$token_get, $email_get]);
        if ($stmt->fetch()) {
            $modo_redefinir = true;
        } else {
            $mensagem = "Link inválido ou expirado. Solicite uma nova recuperação.";
        }
    } catch (Exception $e) {
        $mensagem = "Erro ao validar link.";
    }
}

$pageTitle = "Recuperar Senha - Portal de Turismo de Angola";
$pageDesc = "Recupere o acesso à sua conta.";
include 'includes/header.php';
?>

<!-- Google Translate Element -->
<div id="google_translate_element" style="display:none;"></div>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'pt',
            includedLanguages: 'pt,en,fr,es,de,it',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
    :root { --primary:#004d40; --secondary:#159f5f; --accent:#f59e0b; }
    body {
        background: linear-gradient(135deg, #f0fdf4, #e0f2fe);
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 20px 0;
        font-family: 'Inter', sans-serif;
    }
    .recover-card {
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
        border: none;
        overflow: hidden;
    }
    .card-header {
        background: var(--primary);
        color: white;
        padding: 2rem 1.5rem;
        text-align: center;
    }
    .card-header img {
        height: 60px;
        margin-bottom: 1rem;
        border-radius: 10px;
        border: 2px solid rgba(255,255,255,0.3);
    }
    .card-header h2 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: 1.8rem;
        margin: 0;
    }
    .card-body { padding: 2.2rem; background: white; }
    .form-label { font-weight: 600; color: #1e293b; margin-bottom: 0.5rem; }
    .form-control {
        border: 1px solid #cbd5e1;
        padding: 0.6rem 1rem;
        border-radius: 10px;
        font-size: 1rem;
    }
    .form-control:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(21, 159, 95, 0.15);
        outline: none;
    }
    .input-group-text {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-right: none;
        border-radius: 10px 0 0 10px;
    }
    .input-group .form-control {
        border-radius: 0 10px 10px 0;
        border-left: none;
    }
    .btn-recover {
        background: var(--secondary);
        border: none;
        padding: 0.75rem;
        font-weight: 700;
        font-size: 1.05rem;
        border-radius: 10px;
        transition: all 0.25s;
        color: white;
        width: 100%;
    }
    .btn-recover:hover {
        background: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(21, 159, 95, 0.3);
        color: white;
    }
    .text-accent { color: var(--accent) !important; font-weight: 600; text-decoration: none; }
    .text-accent:hover { text-decoration: underline; }
    .alert-custom {
        border-radius: 10px;
        padding: 0.8rem 1.2rem;
        margin-bottom: 1.5rem;
        border: none;
        display: flex;
        align-items: center;
    }
    .alert-success { background: #dcfce7; color: #166534; }
    .alert-danger { background: #fee2e2; color: #991b1b; }
    .alert-info { background: #dbeafe; color: #1e40af; }
    @media (max-width: 576px) {
        .card-body { padding: 1.8rem 1.2rem; }
        .card-header { padding: 1.5rem 1rem; }
        .card-header h2 { font-size: 1.4rem; }
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card recover-card">
                <div class="card-header">
                    <img src="assets/logo.png" alt="Logotipo" onerror="this.style.display='none'">
                    <h2>Portal de Turismo de Angola</h2>
                </div>
                <div class="card-body">
                    <h3 class="text-center mb-4 fw-bold" style="color: var(--primary);">
                        <?= $modo_redefinir ? 'Redefinir Senha' : 'Recuperar Senha' ?>
                    </h3>
                    <p class="text-center mb-4">
                        <?= $modo_redefinir ? 'Crie uma nova senha para sua conta.' : 'Informe seu email para receber instruções de recuperação.' ?>
                    </p>
                    
                    <?php if ($mensagem): ?>
                        <div class="alert <?= $sucesso ? 'alert-success' : 'alert-danger' ?> alert-custom">
                            <i class="fas fa-<?= $sucesso ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                            <?= htmlspecialchars($mensagem) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($sucesso && !$modo_redefinir && !empty($email_enviado)): ?>
                        <div class="alert alert-info alert-custom">
                            <i class="fas fa-info-circle me-2"></i>
                            Verifique sua caixa de entrada (e spam) para o email: <strong><?= esc($email_enviado) ?></strong>
                        </div>
                        <div class="text-center mt-4">
                            <a href="login.php" class="btn btn-recover" style="max-width: 200px;">
                                <i class="fas fa-sign-in-alt me-2"></i>Ir para Login
                            </a>
                        </div>
                    <?php elseif ($modo_redefinir): ?>
                        <form action="recuperar-senha.php" method="POST">
                            <input type="hidden" name="token" value="<?= esc($token_get) ?>">
                            <input type="hidden" name="email" value="<?= esc($email_get) ?>">
                            <input type="hidden" name="acao" value="redefinir">
                            
                            <div class="mb-3">
                                <label class="form-label">Nova Senha</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock" style="color:#64748b;"></i></span>
                                    <input type="password" class="form-control" name="nova_senha" 
                                           placeholder="Mínimo 6 caracteres" minlength="6" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Confirmar Nova Senha</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock" style="color:#64748b;"></i></span>
                                    <input type="password" class="form-control" name="confirmar_senha" 
                                           placeholder="Repita a senha" minlength="6" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-recover mb-3">
                                <i class="fas fa-key me-2"></i>Alterar Senha
                            </button>
                        </form>
                    <?php else: ?>
                        <form action="recuperar-senha.php" method="POST">
                            <input type="hidden" name="acao" value="solicitar">
                            
                            <div class="mb-4">
                                <label for="email" class="form-label">Email Cadastrado</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope" style="color:#64748b;"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="exemplo@angola.ao" required>
                                </div>
                                <small class="text-muted" style="font-size:0.85rem;">
                                    Enviaremos um link seguro para redefinir sua senha.
                                </small>
                            </div>
                            
                            <button type="submit" class="btn btn-recover mb-3">
                                <i class="fas fa-paper-plane me-2"></i>Enviar Instruções
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="text-center mt-3">
                        <a href="login.php" class="text-accent">
                            <i class="fas fa-arrow-left me-1"></i> Voltar para Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>