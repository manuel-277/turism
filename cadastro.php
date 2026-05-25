<?php
require_once 'configuracoes.php'; 
requireGuest();

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $conf  = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        $msg = "Preencha todos os campos.";
    } elseif ($senha !== $conf) {
        $msg = "Senhas não coincidem.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM usuarios WHERE email=?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $msg = "Email já existe.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO usuarios(nome,email,senha) VALUES(?,?,?)");
            if ($ins->execute([$nome, $email, $hash])) {
                setFlashMessage("Cadastro feito com sucesso!");
                header("Location: login.php");
                exit();
            } else {
                $msg = "Erro ao cadastrar.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Cadastro - Portal de Turismo de Angola</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
:root{--primary:#004d40;--secondary:#159f5f;--accent:#f59e0b;}
body{background:linear-gradient(135deg,#f0fdf4,#e0f2fe);font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;padding:20px 0;}
.register-card{border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.12);border:none;overflow:hidden;}
.card-header{background:var(--primary);color:#fff;padding:2rem 1.5rem;text-align:center;}
.card-header img{height:60px;margin-bottom:1rem;border-radius:10px;border:2px solid rgba(255,255,255,0.3);}
.card-header h2{font-family:'Montserrat',sans-serif;font-weight:800;}
.card-body{padding:2.2rem;}
.form-control{border-radius:10px;}
.form-control:focus{border-color:var(--secondary);box-shadow:0 0 0 3px rgba(21,159,95,0.15);}
.btn-register{background:var(--secondary);border:none;padding:0.75rem;font-weight:700;border-radius:10px;color:#fff;}
.btn-register:hover{background:var(--primary);transform:translateY(-2px);}
.text-accent{color:var(--accent);font-weight:600;text-decoration:none;}
.alert-custom{border-radius:10px;}
.google-translate-container{position:fixed;top:10px;right:10px;}
.goog-logo-link{display:none!important;}.goog-te-gadget{color:transparent!important;}
@media(max-width:576px){.card-body{padding:1.5rem;}.google-translate-container{top:auto;bottom:10px;right:50%;transform:translateX(50%);}}
</style>
</head>
<body>
<div class="google-translate-container"><div id="google_translate_element"></div></div>
<div class="container"><div class="row justify-content-center"><div class="col-md-8 col-lg-6">
<div class="card register-card">
<div class="card-header"><img src="assets/logo.png"><h2>Portal de Turismo de Angola</h2></div>
<div class="card-body">
<h3 class="text-center mb-4 fw-bold" style="color:var(--primary)">Crie sua conta</h3>
<?php if($msg): ?><div class="alert alert-danger alert-custom text-center"><i class="fas fa-exclamation-circle me-2"></i><?= esc($msg) ?></div><?php endif; ?>
<form method="POST">
<div class="mb-3"><label>Nome:</label><input type="text" name="nome" class="form-control" required></div>
<div class="mb-3"><label>Email:</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-3"><label>Senha:</label><input type="password" name="senha" class="form-control" required></div>
<div class="mb-4"><label>Confirmar Senha:</label><input type="password" name="confirmar_senha" class="form-control" required></div>
<button class="btn btn-register w-100 mb-3">Cadastrar</button>
</form>
<div class="text-center"><p>Já tem conta? <a href="login.php" class="text-accent">Fazer login</a></p></div>
</div></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>