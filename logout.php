<?php
/**
 * =====================================================
 * ARQUIVO: logout.php
 * AUTOR: Manuel Luciano
 * PROJETO: TCC - Portal de Turismo de Angola
 * ANO: 2026
 * FINALIDADE: Defesa Académica - Propriedade Intelectual Reservada
 * =====================================================
 */
require_once 'configuracoes.php';

// Limpar todas as variáveis de sessão
$_SESSION = [];

// Destruir a sessão
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

// Limpar cookie de sessão se existir
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

setFlashMessage("Sessão encerrada com sucesso!");

// Redirecionar para login
header("Location: login.php");
exit();
?>