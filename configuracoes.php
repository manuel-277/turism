<?php
/**
 * =====================================================
 * ARQUIVO: configuracoes.php
 * AUTOR: Manuel Luciano
 * PROJETO: TCC - Portal de Turismo de Angola
 * VERSÃO: 2.1.0 - Completa e Funcional
 * DATA: 2026
 * =====================================================
 * 
 * ESTE ARQUIVO CONTÉM:
 * ✓ Inicialização de sessão segura
 * ✓ Conexão PDO com MySQL (com tratamento de erros)
 * ✓ Funções de segurança (esc, CSRF, sanitização)
 * ✓ Funções de autenticação (login, logout, admin)
 * ✓ Funções utilitárias (datas, preços, textos)
 * ✓ Configurações globais do sistema
 * ✓ Funções específicas do portal (votos, curtidas, etc.)
 * 
 * IMPORTANTE: Este arquivo é incluído em TODAS as páginas
 * =====================================================
 */

// ===== 1. INICIAR SESSÃO COM SEGURANÇA =====
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,      // Previne acesso via JavaScript
        'cookie_secure' => false,        // Mudar para true em produção com HTTPS
        'cookie_samesite' => 'Lax',      // Proteção contra CSRF
        'use_strict_mode' => true,       // Previne session fixation
        'gc_maxlifetime' => 7200         // Sessão expira em 2 horas
    ]);
}

// ===== 2. CONFIGURAÇÕES GLOBAIS DO SISTEMA =====
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Portal de Turismo de Angola');
}
if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://localhost/tcc/'); // Alterar para URL real em produção
}
if (!defined('SITE_EMAIL')) {
    define('SITE_EMAIL', 'info@turismoangola.ao');
}
if (!defined('SITE_PHONE')) {
    define('SITE_PHONE', '+244 900 000 000');
}
if (!defined('VERSION')) {
    define('VERSION', '2.1.0');
}
if (!defined('DEBUG')) {
    define('DEBUG', true); // Mudar para false em produção
}

// ===== 3. CONEXÃO COM BANCO DE DADOS (PDO) =====
$pdo = null;

try {
    // Configurações do banco de dados
    $db_config = [
        'host' => 'localhost',
        'name' => 'portal_turismo_angola',
        'user' => 'root',
        'pass' => '', // No XAMPP geralmente é vazio
        'charset' => 'utf8mb4'
    ];
    
    // Criar conexão PDO
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['name']};charset={$db_config['charset']}";
    
    $pdo = new PDO(
        $dsn,
        $db_config['user'],
        $db_config['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,           // Lançar exceções em erros
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      // Retornar arrays associativos
            PDO::ATTR_EMULATE_PREPARES => false,                   // Usar prepared statements nativos
            PDO::ATTR_PERSISTENT => false,                         // Não usar conexão persistente
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"    // Garantir encoding UTF-8
        ]
    );
    
} catch (PDOException $e) {
    // Log do erro (em produção, não mostrar detalhes ao usuário)
    error_log("Erro de conexão com banco de dados: " . $e->getMessage());
    
    // Em produção, mostrar mensagem genérica
    if (DEBUG === true) {
        die("Erro de conexão: " . $e->getMessage());
    } else {
        die("Erro ao conectar ao banco de dados. Tente novamente mais tarde.");
    }
}

// ===== 4. FUNÇÕES DE SEGURANÇA =====

/**
 * Escapar HTML para prevenir ataques XSS
 * @param string|null $str Texto a ser escapado
 * @return string Texto seguro para exibição no HTML
 */
if (!function_exists('esc')) {
    function esc($str) {
        if ($str === null) {
            return '';
        }
        return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Gerar token CSRF para proteção de formulários
 * @return string Token CSRF hexadecimal
 */
if (!function_exists('generateCSRFToken')) {
    function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

/**
 * Verificar token CSRF enviado pelo formulário
 * @param string $token Token enviado pelo usuário
 * @return bool Verdadeiro se o token for válido
 */
if (!function_exists('verifyCSRFToken')) {
    function verifyCSRFToken($token) {
        if (!isset($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], (string) $token);
    }
}

/**
 * Regenerar token CSRF (após uso ou por segurança periódica)
 * @return string Novo token CSRF
 */
if (!function_exists('regenerateCSRFToken')) {
    function regenerateCSRFToken() {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
}

/**
 * Sanitizar input do usuário (remover caracteres perigosos)
 * @param string|null $data Dado a ser sanitizado
 * @return string Dado limpo e seguro
 */
if (!function_exists('sanitize')) {
    function sanitize($data) {
        if ($data === null) {
            return '';
        }
        $data = trim((string) $data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}

/**
 * Validar formato de email
 * @param string $email Email a validar
 * @return bool Verdadeiro se o email for válido
 */
if (!function_exists('isValidEmail')) {
    function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

/**
 * Validar URL
 * @param string $url URL a validar
 * @return bool Verdadeiro se a URL for válida
 */
if (!function_exists('isValidUrl')) {
    function isValidUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}

/**
 * Validar número inteiro
 * @param mixed $value Valor a validar
 * @return bool Verdadeiro se for inteiro
 */
if (!function_exists('isInteger')) {
    function isInteger($value) {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }
}

// ===== 5. FUNÇÕES DE AUTENTICAÇÃO =====

/**
 * Verificar se usuário está logado
 * @return bool Verdadeiro se o usuário estiver autenticado
 */
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['usuario']) && !empty($_SESSION['usuario']['id']);
    }
}

/**
 * Verificar se usuário é administrador
 * @return bool Verdadeiro se o usuário for administrador
 */
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isLoggedIn() && 
               isset($_SESSION['usuario']['is_admin']) && 
               $_SESSION['usuario']['is_admin'] === true;
    }
}

/**
 * Exigir login - redireciona para login se não estiver autenticado
 * @param string|null $redirect URL para redirecionar após login
 */
if (!function_exists('requireLogin')) {
    function requireLogin($redirect = null) {
        if (!isLoggedIn()) {
            $_SESSION['redirect_after_login'] = $redirect ?? $_SERVER['REQUEST_URI'];
            header("Location: login.php?erro=login_required");
            exit();
        }
    }
}

/**
 * Exigir que usuário NÃO esteja logado (para páginas de login/cadastro)
 */
if (!function_exists('requireGuest')) {
    function requireGuest() {
        if (isLoggedIn()) {
            header("Location: index.php");
            exit();
        }
    }
}

/**
 * Exigir que seja administrador - redireciona se não for
 */
if (!function_exists('requireAdmin')) {
    function requireAdmin() {
        requireLogin();
        if (!isAdmin()) {
            if (isset($_SESSION['usuario']['id'])) {
                logActivity($_SESSION['usuario']['id'], 'tentativa_acesso_admin', 'acesso');
            }
            header("Location: index.php?erro=admin_required");
            exit();
        }
    }
}

/**
 * Fazer login do usuário e configurar sessão
 * @param array $user Dados do usuário vindos do banco
 * @return bool Verdadeiro se login foi bem-sucedido
 */
if (!function_exists('loginUser')) {
    function loginUser($user) {
        if (isset($user['ativo']) && $user['ativo'] != 1) {
            return false;
        }
        
        $_SESSION['usuario'] = [
            'id' => (int) $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email'],
            'foto_perfil' => $user['foto_perfil'] ?? null,
            'is_admin' => isset($user['is_admin']) && $user['is_admin'] === 1,
            'ativo' => $user['ativo'] ?? 1,
            'logged_in_at' => date('Y-m-d H:i:s'),
            'ip' => getUserIP()
        ];
        
        session_regenerate_id(true);
        logActivity($user['id'], 'login_sucesso', 'usuarios', $user['id']);
        
        return true;
    }
}

/**
 * Fazer logout do usuário e limpar sessão
 */
if (!function_exists('logoutUser')) {
    function logoutUser() {
        if (isLoggedIn() && isset($_SESSION['usuario']['id'])) {
            logActivity($_SESSION['usuario']['id'], 'logout', 'usuarios', $_SESSION['usuario']['id']);
        }
        
        $_SESSION = array();
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }
        
        session_destroy();
        header("Location: login.php?logout=success");
        exit();
    }
}

// ===== 6. FUNÇÕES DE MENSAGENS FLASH =====

/**
 * Definir mensagem flash para exibir na próxima requisição
 * @param string $msg Mensagem a exibir
 * @param string $tipo Tipo: success, error, warning, info
 */
if (!function_exists('setFlashMessage')) {
    function setFlashMessage($msg, $tipo = 'success') {
        $_SESSION['flash'] = [
            'mensagem' => $msg,
            'tipo' => $tipo,
            'timestamp' => time()
        ];
    }
}

/**
 * Obter e limpar mensagem flash
 * @return array|null Array com mensagem e tipo, ou null
 */
if (!function_exists('getFlashMessage')) {
    function getFlashMessage() {
        if (isset($_SESSION['flash']) && is_array($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}

/**
 * Verificar se existe mensagem flash disponível
 * @return bool Verdadeiro se houver mensagem flash
 */
if (!function_exists('hasFlashMessage')) {
    function hasFlashMessage() {
        return isset($_SESSION['flash']) && is_array($_SESSION['flash']);
    }
}

// ===== 7. FUNÇÕES UTILITÁRIAS =====

/**
 * Formatar data para exibição
 * @param string|null $data Data no formato MySQL
 * @param string $formato Formato de saída
 * @return string Data formatada ou '-' se vazia
 */
if (!function_exists('formatarData')) {
    function formatarData($data, $formato = 'd/m/Y') {
        if (empty($data) || $data === '0000-00-00 00:00:00' || $data === '0000-00-00') {
            return '-';
        }
        $timestamp = strtotime($data);
        if ($timestamp === false) {
            return '-';
        }
        return date($formato, $timestamp);
    }
}

/**
 * Formatar data e hora para exibição
 * @param string|null $data Data no formato MySQL
 * @return string Data e hora formatadas ou '-' se vazia
 */
if (!function_exists('formatarDataHora')) {
    function formatarDataHora($data) {
        if (empty($data) || $data === '0000-00-00 00:00:00') {
            return '-';
        }
        $timestamp = strtotime($data);
        if ($timestamp === false) {
            return '-';
        }
        return date('d/m/Y H:i', $timestamp);
    }
}

/**
 * Formatar preço em Kwanza (AOA)
 * @param float|int|string|null $valor Valor a formatar
 * @param bool $simbolo Incluir símbolo "AOA"
 * @return string Preço formatado
 */
if (!function_exists('formatarPreco')) {
    function formatarPreco($valor, $simbolo = true) {
        if ($valor === null || $valor === '' || !is_numeric($valor)) {
            return '-';
        }
        $formatado = number_format(floatval($valor), 0, ',', '.');
        return $simbolo ? 'AOA ' . $formatado : $formatado;
    }
}

/**
 * Formatar número grande para exibição compacta
 * @param int|float $numero Número a formatar
 * @return string Número com sufixo k ou M
 */
if (!function_exists('formatarNumeroGrande')) {
    function formatarNumeroGrande($numero) {
        $numero = floatval($numero);
        if ($numero >= 1000000) {
            return round($numero / 1000000, 1) . 'M';
        } elseif ($numero >= 1000) {
            return round($numero / 1000, 1) . 'k';
        }
        return number_format($numero, 0, ',', '.');
    }
}

/**
 * Limitar texto com reticências
 * @param string|null $texto Texto original
 * @param int $limite Número máximo de caracteres
 * @return string Texto limitado
 */
if (!function_exists('limitarTexto')) {
    function limitarTexto($texto, $limite = 50) {
        if (empty($texto)) {
            return '';
        }
        $texto = (string) $texto;
        if (mb_strlen($texto, 'UTF-8') <= $limite) {
            return $texto;
        }
        return mb_substr($texto, 0, $limite, 'UTF-8') . '...';
    }
}

/**
 * Calcular tempo decorrido de forma amigável
 * @param string|null $data Data no formato MySQL
 * @return string Descrição do tempo decorrido
 */
if (!function_exists('tempoDecorrido')) {
    function tempoDecorrido($data) {
        if (empty($data)) {
            return '';
        }
        $timestamp = strtotime($data);
        if ($timestamp === false) {
            return formatarData($data);
        }
        
        $diferenca = time() - $timestamp;
        
        if ($diferenca < 60) return 'agora mesmo';
        elseif ($diferenca < 3600) {
            $minutos = floor($diferenca / 60);
            return 'há ' . $minutos . ' minuto' . ($minutos > 1 ? 's' : '');
        }
        elseif ($diferenca < 86400) {
            $horas = floor($diferenca / 3600);
            return 'há ' . $horas . ' hora' . ($horas > 1 ? 's' : '');
        }
        elseif ($diferenca < 604800) {
            $dias = floor($diferenca / 86400);
            return 'há ' . $dias . ' dia' . ($dias > 1 ? 's' : '');
        }
        elseif ($diferenca < 2592000) {
            $semanas = floor($diferenca / 604800);
            return 'há ' . $semanas . ' semana' . ($semanas > 1 ? 's' : '');
        }
        else {
            return formatarData($data);
        }
    }
}

/**
 * Gerar slug para URLs amigáveis
 * @param string $texto Texto original
 * @return string Slug formatado
 */
if (!function_exists('gerarSlug')) {
    function gerarSlug($texto) {
        $texto = mb_strtolower(trim($texto), 'UTF-8');
        $texto = preg_replace('/[àáâãäå]/u', 'a', $texto);
        $texto = preg_replace('/[èéêë]/u', 'e', $texto);
        $texto = preg_replace('/[ìíîï]/u', 'i', $texto);
        $texto = preg_replace('/[òóôõö]/u', 'o', $texto);
        $texto = preg_replace('/[ùúûü]/u', 'u', $texto);
        $texto = preg_replace('/[ç]/u', 'c', $texto);
        $texto = preg_replace('/[ñ]/u', 'n', $texto);
        $texto = preg_replace('/[^a-z0-9\s-]/u', '', $texto);
        $texto = preg_replace('/[\s_]+/', '-', $texto);
        $texto = preg_replace('/-+/', '-', $texto);
        return trim($texto, '-');
    }
}

/**
 * Obter URL completa da página atual
 * @return string URL completa
 */
if (!function_exists('getCurrentURL')) {
    function getCurrentURL() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        return $protocol . '://' . $host . $uri;
    }
}

/**
 * Redirecionar para outra página com segurança
 * @param string $url URL de destino
 */
if (!function_exists('redirect')) {
    function redirect($url) {
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $parsed = parse_url($url);
            $siteHost = parse_url(SITE_URL, PHP_URL_HOST);
            if (isset($parsed['host']) && $parsed['host'] !== $siteHost) {
                $url = SITE_URL;
            }
        }
        header("Location: " . $url);
        exit();
    }
}

/**
 * Obter parâmetro GET com sanitização
 * @param string $key Nome do parâmetro
 * @param string $default Valor padrão
 * @return string Valor sanitizado
 */
if (!function_exists('getParam')) {
    function getParam($key, $default = '') {
        return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
    }
}

/**
 * Obter parâmetro POST com sanitização
 * @param string $key Nome do parâmetro
 * @param string $default Valor padrão
 * @return string Valor sanitizado
 */
if (!function_exists('postParam')) {
    function postParam($key, $default = '') {
        return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
    }
}

// ===== 8. FUNÇÕES DE LOG DE ATIVIDADES =====

/**
 * Registrar atividade do usuário no sistema de logs
 * @param int $usuario_id ID do usuário
 * @param string $acao Descrição da ação
 * @param string|null $tabela Tabela afetada
 * @param int|null $registro_id ID do registro afetado
 * @return bool Sucesso do registro
 */
if (!function_exists('logActivity')) {
    function logActivity($usuario_id, $acao, $tabela = null, $registro_id = null) {
        global $pdo;
        if (!$pdo) return false;
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO logs_sistema (usuario_id, acao, tabela_afetada, registro_id, ip_address, user_agent, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $usuario_id,
                $acao,
                $tabela,
                $registro_id,
                getUserIP(),
                $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            return true;
        } catch (Exception $e) {
            error_log("Erro ao registrar log: " . $e->getMessage());
            return false;
        }
    }
}

/**
 * Obter IP do usuário (considerando proxies)
 * @return string Endereço IP
 */
if (!function_exists('getUserIP')) {
    function getUserIP() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return '0.0.0.0';
    }
}

// ===== 9. FUNÇÕES DE UPLOAD DE ARQUIVOS =====

/**
 * Fazer upload de arquivo com validações
 * @param array $file Array $_FILES['campo']
 * @param string $pasta Pasta de destino
 * @param array $extensoes Extensões permitidas
 * @param int $maxSize Tamanho máximo em bytes
 * @return array Resultado do upload
 */
if (!function_exists('uploadFile')) {
    function uploadFile($file, $pasta = 'uploads', $extensoes = ['jpg', 'jpeg', 'png', 'gif', 'webp'], $maxSize = 2097152) {
        $resultado = ['success' => false, 'message' => '', 'path' => '', 'error_code' => 0];
        
        if (!isset($file['error']) || !is_numeric($file['error'])) {
            $resultado['message'] = 'Parâmetros inválidos.';
            $resultado['error_code'] = 1;
            return $resultado;
        }
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $erros = [
                UPLOAD_ERR_INI_SIZE => 'Arquivo excede limite do php.ini',
                UPLOAD_ERR_FORM_SIZE => 'Arquivo excede limite do formulário',
                UPLOAD_ERR_PARTIAL => 'Upload parcial',
                UPLOAD_ERR_NO_FILE => 'Nenhum arquivo enviado',
                UPLOAD_ERR_NO_TMP_DIR => 'Pasta temporária não encontrada',
                UPLOAD_ERR_CANT_WRITE => 'Erro ao escrever no disco',
                UPLOAD_ERR_EXTENSION => 'Upload bloqueado'
            ];
            $resultado['message'] = $erros[$file['error']] ?? 'Erro desconhecido.';
            $resultado['error_code'] = $file['error'];
            return $resultado;
        }
        
        if (!is_uploaded_file($file['tmp_name'])) {
            $resultado['message'] = 'Arquivo não é um upload válido.';
            $resultado['error_code'] = 2;
            return $resultado;
        }
        
        $extensao = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extensao, $extensoes)) {
            $resultado['message'] = 'Extensão não permitida: .' . $extensao;
            $resultado['error_code'] = 3;
            return $resultado;
        }
        
        if ($file['size'] > $maxSize) {
            $resultado['message'] = 'Arquivo muito grande. Máximo: ' . ($maxSize / 1024 / 1024) . 'MB';
            $resultado['error_code'] = 4;
            return $resultado;
        }
        
        $tiposImagem = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($extensao, $tiposImagem)) {
            $imageInfo = getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                $resultado['message'] = 'O arquivo não é uma imagem válida.';
                $resultado['error_code'] = 5;
                return $resultado;
            }
        }
        
        if (!is_dir($pasta)) {
            if (!mkdir($pasta, 0755, true)) {
                $resultado['message'] = 'Erro ao criar pasta.';
                $resultado['error_code'] = 6;
                return $resultado;
            }
        }
        
        $novoNome = 'file_' . uniqid() . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extensao;
        $caminho = rtrim($pasta, '/') . '/' . $novoNome;
        
        if (!move_uploaded_file($file['tmp_name'], $caminho)) {
            $resultado['message'] = 'Erro ao salvar arquivo.';
            $resultado['error_code'] = 7;
            return $resultado;
        }
        
        $resultado['success'] = true;
        $resultado['message'] = 'Upload realizado com sucesso';
        $resultado['path'] = $caminho;
        return $resultado;
    }
}

/**
 * Deletar arquivo do servidor
 * @param string $caminho Caminho do arquivo
 * @param bool $verificarExistencia Verificar existência antes
 * @return bool Sucesso da operação
 */
if (!function_exists('deleteFile')) {
    function deleteFile($caminho, $verificarExistencia = true) {
        if ($verificarExistencia && !file_exists($caminho)) {
            return true;
        }
        if (!is_file($caminho) || !is_writable($caminho)) {
            return false;
        }
        return unlink($caminho);
    }
}

/**
 * Obter URL pública de um arquivo
 * @param string $caminhoRelativo Caminho relativo
 * @return string URL completa
 */
if (!function_exists('getFileURL')) {
    function getFileURL($caminhoRelativo) {
        if (empty($caminhoRelativo)) return '';
        $caminhoRelativo = str_replace(['../', '..\\'], '', $caminhoRelativo);
        return SITE_URL . $caminhoRelativo;
    }
}

// ===== 10. FUNÇÕES DE EMAIL =====

/**
 * Enviar email (placeholder para produção)
 * @param string $para Email de destino
 * @param string $assunto Assunto
 * @param string $mensagem Corpo HTML
 * @param string|null $de Email de origem
 * @param string|null $nomeDe Nome do remetente
 * @return bool Sucesso do envio
 */
if (!function_exists('enviarEmail')) {
    function enviarEmail($para, $assunto, $mensagem, $de = null, $nomeDe = null) {
        $de = $de ?? SITE_EMAIL;
        $nomeDe = $nomeDe ?? SITE_NAME;
        $headers = "From: {$nomeDe} <{$de}>\r\n";
        $headers .= "Reply-To: {$de}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        $sucesso = @mail($para, $assunto, $mensagem, $headers);
        if (DEBUG && !$sucesso) {
            error_log("Falha ao enviar email para: {$para}");
        }
        return $sucesso;
    }
}

// ===== 11. VARIÁVEIS GLOBAIS DE SESSÃO =====

$usuario_id = null;
$user_name = null;
$user_email = null;
$user_avatar = null;
$user_lang = $_SESSION['lang'] ?? 'pt';
$user_theme = $_SESSION['theme'] ?? 'light';

if (isLoggedIn() && isset($_SESSION['usuario'])) {
    $usuario_id = $_SESSION['usuario']['id'] ?? null;
    $user_name = $_SESSION['usuario']['nome'] ?? 'Usuário';
    $user_email = $_SESSION['usuario']['email'] ?? '';
    $user_avatar = $_SESSION['usuario']['foto_perfil'] ?? null;
    $user_lang = $_SESSION['usuario']['lang'] ?? 'pt';
    $user_theme = $_SESSION['usuario']['theme'] ?? 'light';
}

// Gerar token CSRF se não existir
generateCSRFToken();

// ===== 12. FUNÇÕES ESPECÍFICAS DO PORTAL =====

/**
 * Verificar se usuário já curtiu um destino
 * @param int|string $pontoId ID do ponto
 * @param int $usuarioId ID do usuário
 * @param PDO $pdo Conexão PDO
 * @return bool Já curtiu?
 */
if (!function_exists('verificarVoto')) {
    function verificarVoto($pontoId, $usuarioId, $pdo) {
        if (!$usuarioId || !$pontoId || !$pdo) return false;
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM votos WHERE usuario_id = ? AND ponto_turistico_id = ? LIMIT 1");
            $stmt->execute([(int) $usuarioId, $pontoId]);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("Erro ao verificar voto: " . $e->getMessage());
            return false;
        }
    }
}

/**
 * Obter total de curtidas de um destino
 * @param int|string $pontoId ID do ponto
 * @param PDO $pdo Conexão PDO
 * @return int Total de curtidas
 */
if (!function_exists('getTotalCurtidas')) {
    function getTotalCurtidas($pontoId, $pdo) {
        if (!$pontoId || !$pdo) return 0;
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM votos WHERE ponto_turistico_id = ?");
            $stmt->execute([$pontoId]);
            return (int) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Erro ao contar curtidas: " . $e->getMessage());
            return 0;
        }
    }
}

/**
 * Obter dados de usuário pelo ID
 * @param int $usuarioId ID do usuário
 * @param PDO $pdo Conexão PDO
 * @return array|null Dados do usuário
 */
if (!function_exists('getUsuarioById')) {
    function getUsuarioById($usuarioId, $pdo) {
        if (!$usuarioId || !$pdo) return null;
        try {
            $stmt = $pdo->prepare("SELECT id, nome, email, foto_perfil, created_at FROM usuarios WHERE id = ? AND ativo = 1");
            $stmt->execute([(int) $usuarioId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao buscar usuário: " . $e->getMessage());
            return null;
        }
    }
}

/**
 * Obter dados de ponto turístico pelo ID
 * @param int $pontoId ID do ponto
 * @param PDO $pdo Conexão PDO
 * @return array|null Dados do ponto
 */
if (!function_exists('getPontoTuristicoById')) {
    function getPontoTuristicoById($pontoId, $pdo) {
        if (!$pontoId || !$pdo) return null;
        try {
            $stmt = $pdo->prepare("
                SELECT p.*, pr.nome as provincia_nome 
                FROM pontos_turisticos p
                LEFT JOIN provincias pr ON p.provincia_id = pr.id
                WHERE p.id = ? AND p.ativo = 1
            ");
            $stmt->execute([(int) $pontoId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao buscar ponto: " . $e->getMessage());
            return null;
        }
    }
}

/**
 * Obter lista de destinos com filtros
 * @param PDO $pdo Conexão PDO
 * @param array $filtros Filtros opcionais
 * @param int $limite Limite de resultados
 * @return array Lista de destinos
 */
if (!function_exists('getDestinos')) {
    function getDestinos($pdo, $filtros = [], $limite = 20) {
        if (!$pdo) return [];
        try {
            $sql = "SELECT p.*, pr.nome as provincia_nome 
                    FROM pontos_turisticos p
                    LEFT JOIN provincias pr ON p.provincia_id = pr.id
                    WHERE p.ativo = 1";
            $params = [];
            
            if (!empty($filtros['categoria'])) {
                $sql .= " AND p.tipo = ?";
                $params[] = $filtros['categoria'];
            }
            if (!empty($filtros['provincia_id'])) {
                $sql .= " AND p.provincia_id = ?";
                $params[] = (int) $filtros['provincia_id'];
            }
            if (!empty($filtros['busca'])) {
                $sql .= " AND (p.nome LIKE ? OR p.descricao_curta LIKE ?)";
                $busca = "%{$filtros['busca']}%";
                $params[] = $busca;
                $params[] = $busca;
            }
            
            $sql .= " ORDER BY p.created_at DESC LIMIT ?";
            $params[] = (int) $limite;
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao buscar destinos: " . $e->getMessage());
            return [];
        }
    }
}

// ===== 13. FUNÇÃO DE SEGURANÇA DE SESSÃO =====

/**
 * Limpar sessão antiga e regenerar tokens
 */
if (!function_exists('refreshSessionSecurity')) {
    function refreshSessionSecurity() {
        regenerateCSRFToken();
        $timeout = 1800;
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
            session_unset();
            session_destroy();
            header("Location: login.php?timeout=1");
            exit();
        }
        $_SESSION['last_activity'] = time();
    }
}

// Opcional: chamar em todas as páginas
// refreshSessionSecurity();

// ===== FIM DO ARQUIVO =====
// Este arquivo não deve ter saída direta de conteúdo
?>