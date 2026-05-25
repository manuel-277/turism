<?php
// Iniciar sessão se ainda não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir configurações do sistema (ajuste o caminho conforme necessário)
if (file_exists('configuracoes.php')) {
    include 'configuracoes.php';
} else {
    // Configurações mínimas para teste local
    $pdo = null;
    $usuario_id = $_SESSION['user_id'] ?? null;
    $user_name = $_SESSION['user_name'] ?? null;
    $user_avatar = $_SESSION['user_avatar'] ?? null;
    $user_lang = $_SESSION['user_lang'] ?? 'pt';
    
    function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}

// ←←← FUNÇÕES DE VOTO ←→→
if (!function_exists('verificarVoto')) {
    function verificarVoto($pontoId, $usuarioId, $pdo = null) {
        if (!$usuarioId || !$pdo) return false;
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM votos WHERE usuario_id = ? AND ponto_turistico_id = ? LIMIT 1");
            $stmt->execute([$usuarioId, $pontoId]);
            return $stmt->fetch() !== false;
        } catch (Exception $e) {
            error_log("Erro verificarVoto: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('getTotalCurtidas')) {
    function getTotalCurtidas($pontoId, $pdo = null) {
        if (!$pdo) return rand(12, 156); // Valor simulado para demo
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM votos WHERE ponto_turistico_id = ?");
            $stmt->execute([$pontoId]);
            return (int) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Erro getTotalCurtidas: " . $e->getMessage());
            return rand(12, 156);
        }
    }
}

if (!function_exists('formatarPreco')) {
    function formatarPreco($valor) {
        return 'AOA ' . number_format((float)$valor, 0, ',', '.');
    }
}

if (!function_exists('esc')) {
    function esc($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// ←←← DADOS DOS DESTINOS ←→→
$destinos = array(
    1 => array('nome'=>'Quedas de Kalandula','local'=>'Malanje','tipo'=>'Natureza • Aventura','preco'=>'Grátis','img'=>'assets/Queda.jpg','descricao_curta'=>'Uma das maiores cataratas da África.','descricao_longa'=>'<p>As Quedas de Kalandula têm 410m de largura e 105m de altura, oferecendo um espetáculo natural inesquecível.</p>'),
    2 => array('nome'=>'Miradouro da Lua','local'=>'Luanda','tipo'=>'Natureza • Fotografia','preco'=>'Grátis','img'=>'assets/Miradouro_lua.jpg','descricao_curta'=>'Formações geológicas que lembram paisagens lunares.','descricao_longa'=>'<p>Cenário surreal criado pela erosão ao longo de milhões de anos, perfeito para fotografias.</p>'),
    3 => array('nome'=>'Tundavala','local'=>'Huíla','tipo'=>'Natureza • Aventura','preco'=>'Grátis','img'=>'assets/Tundavala.jpg','descricao_curta'=>'Desfiladeiro imponente próximo ao Lubango.','descricao_longa'=>'<p>Vistas espetaculares do planalto com quedas de mais de 500 metros de altura.</p>'),
    4 => array('nome'=>'Baía Azul','local'=>'Benguela','tipo'=>'Praia • Relax','preco'=>'Grátis','img'=>'assets/baia_azul.jpg','descricao_curta'=>'Praia famosa de Benguela, águas calmas.','descricao_longa'=>'<p>Ideal para famílias e relaxamento, com infraestrutura turística completa.</p>'),
    5 => array('nome'=>'Deserto do Namibe','local'=>'Namibe','tipo'=>'Deserto • Aventura','preco'=>'Grátis','img'=>'assets/namibe.jpg','descricao_curta'=>'O único deserto costeiro da África.','descricao_longa'=>'<p>Falésias dramáticas, dunas e fauna única adaptada ao ambiente árido.</p>'),
    6 => array('nome'=>'Parque Nacional da Kissama','local'=>'Luanda','tipo'=>'Safári • Vida Selvagem','preco'=>'Grátis','img'=>'assets/kissama.jpg','descricao_curta'=>'Refúgio de elefantes, girafas e antílopes.','descricao_longa'=>'<p>Projeto "Operation Noah" de reintrodução de espécies, safári guiado disponível.</p>')
);

// ←←← GALERIA DE IMAGENS ←→→
$galeriaImagens = array(
    1 => array('assets/Queda.jpg', 'assets/img/galeria/kalandula_2.jpg', 'assets/img/galeria/kalandula_3.jpg'),
    2 => array('assets/Miradouro_lua.jpg', 'assets/img/galeria/lua_2.jpg'),
    3 => array('assets/Tundavala.jpg', 'assets/img/galeria/tundavala-2.jpg', 'assets/img/galeria/tundavala-3.jpg'),
    4 => array('assets/baia_azul.jpg', 'assets/img/galeria/baia_2.jpg'),
    5 => array('assets/namibe.jpg', 'assets/img/galeria/namibe-2.jpg'),
    6 => array('assets/kissama.jpg', 'assets/img/galeria/kissama-2.jpg')
);

// ←←← PACOTES DE VIAGEM ←→→
$pacotes = array(
    array('id'=>'classico','nome'=>'Angola Clássica','descricao'=>'Luanda, Malanje, Huíla e Benguela em 7 dias.','imagem'=>'assets/pacotes/angola-classica.jpg','preco'=>1200000,'duracao'=>7,'destinos'=>array('Luanda','Malanje','Huíla','Benguela')),
    array('id'=>'safari','nome'=>'Safári na Natureza','descricao'=>'Explore o Parque da Kissama com guia especializado.','imagem'=>'assets/pacotes/safari-natureza.jpg','preco'=>950000,'duracao'=>5,'destinos'=>array('Luanda','Kissama','Cuando Cubango')),
    array('id'=>'praia','nome'=>'Praias e Relaxamento','descricao'=>'7 dias nas praias de Benguela e Namibe.','imagem'=>'assets/pacotes/praias-relax.jpg','preco'=>750000,'duracao'=>7,'destinos'=>array('Benguela','Namibe','Baía Azul'))
);

// ←←← GASTRONOMIA ←→→
$gastronomia = array(
    array('nome'=>'Mufete','descricao'=>'Peixe grelhado servido com banana-pão, batata-doce e molho de piri-piri.','imagem'=>'assets/gastronomia/mufete.jpg','origem'=>'Litoral'),
    array('nome'=>'Calulu','descricao'=>'Ensopado de peixe seco ou carne com quiabo, tomate e folhas de mandioca.','imagem'=>'assets/gastronomia/calulu.jpg','origem'=>'Nacional'),
    array('nome'=>'Funge com Muamba','descricao'=>'Pasta de farinha de mandioca ou milho acompanhada de muamba de galinha ou peixe.','imagem'=>'assets/gastronomia/funge.jpg','origem'=>'Nacional'),
    array('nome'=>'Moamba de Ginguba','descricao'=>'Caranguejo ou peixe cozido em molho de amendoim.','imagem'=>'assets/gastronomia/moamba.jpg','origem'=>'Luanda')
);

// ←←← MÚSICA E DANÇA ←→→
$musicaDanca = array(
    array('nome'=>'Kizomba','descricao'=>'Dança romântica e sensual, ritmo suave.','imagem'=>'assets/cultura/kizomba.jpg','tipo'=>'Dança'),
    array('nome'=>'Semba','descricao'=>'Ritmo tradicional angolano, raiz do samba brasileiro.','imagem'=>'assets/cultura/semba.jpg','tipo'=>'Música e Dança'),
    array('nome'=>'Kuduro','descricao'=>'Ritmo eletrônico acelerado, nascido em Luanda nos anos 90.','imagem'=>'assets/cultura/kuduro.jpg','tipo'=>'Música'),
    array('nome'=>'Rebita','descricao'=>'Dança de salão tradicional, com trajes elegantes.','imagem'=>'assets/cultura/rebita.jpg','tipo'=>'Dança Tradicional')
);

// ←←← ARTESANATO ←→→
$artesanato = array(
    array('nome'=>'Máscaras Chokwe','descricao'=>'Esculturas em madeira com significados espirituais.','imagem'=>'assets/artesanato/mascaras.jpg','material'=>'Madeira'),
    array('nome'=>'Cestos de Vime','descricao'=>'Trançados artesanais usados para armazenamento e decoração.','imagem'=>'assets/artesanato/cestos.jpg','material'=>'Vime'),
    array('nome'=>'Joias de Sementes','descricao'=>'Colares e pulseiras feitas com sementes nativas.','imagem'=>'assets/artesanato/joias.jpg','material'=>'Sementes e Contas'),
    array('nome'=>'Pinturas em Panos','descricao'=>'Tecidos pintados à mão com motivos tradicionais.','imagem'=>'assets/artesanato/panos.jpg','material'=>'Tecido e Tintas Naturais')
);

// ←←← EVENTOS ←→→
$eventos = array(
    array('nome'=>'Festival de Kizomba','descricao'=>'Maior evento de kizomba do mundo, realizado em Luanda.','data'=>'Agosto','local'=>'Luanda'),
    array('nome'=>'Festa de Nossa Senhora da Conceição','descricao'=>'Festa religiosa e cultural em Cabinda.','data'=>'8 de Dezembro','local'=>'Cabinda'),
    array('nome'=>'Carnaval de Luanda','descricao'=>'Desfiles coloridos, música ao vivo e dança nas ruas.','data'=>'Fevereiro/Março','local'=>'Luanda'),
    array('nome'=>'Feira Internacional de Luanda (FILDA)','descricao'=>'Maior feira de negócios da África Austral.','data'=>'Agosto/Setembro','local'=>'Luanda')
);

// ←←← DICAS DE VIAGEM ←→→
$dicasViagem = array(
    array('titulo'=>'Melhor Época para Visitar','conteudo'=>'Maio a Setembro (estação seca): clima ameno, estradas transitáveis e menos chuva.'),
    array('titulo'=>'Documentação Necessária','conteudo'=>'Passaporte válido + Visto de turismo. Vacina de febre amarela é obrigatória.'),
    array('titulo'=>'Moeda e Pagamentos','conteudo'=>'Moeda local: Kwanza (AOA). Leve dólares ou euros para câmbio em casas autorizadas.'),
    array('titulo'=>'Transporte Interno','conteudo'=>'Voos domésticos (TAAG) para cidades distantes. Para destinos rurais: carro com motorista local recomendado.'),
    array('titulo'=>'Segurança e Saúde','conteudo'=>'Evite andar à noite em áreas desconhecidas. Use repelente, protetor solar e beba água engarrafada.'),
    array('titulo'=>'Respeito Cultural','conteudo'=>'Peça permissão antes de fotografar pessoas. Aprenda cumprimentos básicos em português ou línguas locais.')
);

// Preparar dados para busca unificada
$dadosBusca = array();
foreach($destinos as $id => $d) {
    $dadosBusca[] = array('tipo'=>'destino', 'id'=>$id, 'titulo'=>$d['nome'], 'descricao'=>$d['local'].' • '.$d['tipo'], 'url'=>'destinos.php?detalhe='.$id, 'icon'=>'fa-map-marker-alt', 'cor'=>'#159f5f', 'texto_busca'=>strtolower($d['nome'].' '.$d['local'].' '.$d['tipo'].' '.$d['descricao_curta']));
}
foreach($gastronomia as $i => $g) {
    $dadosBusca[] = array('tipo'=>'gastronomia', 'id'=>'g-'.$i, 'titulo'=>$g['nome'], 'descricao'=>$g['origem'].' • Prato típico', 'url'=>'#gastronomia', 'icon'=>'fa-utensils', 'cor'=>'#f59e0b', 'texto_busca'=>strtolower($g['nome'].' '.$g['descricao'].' '.$g['origem']));
}
foreach($musicaDanca as $i => $m) {
    $dadosBusca[] = array('tipo'=>'cultura', 'id'=>'m-'.$i, 'titulo'=>$m['nome'], 'descricao'=>$m['tipo'].' • Ritmo angolano', 'url'=>'#cultura', 'icon'=>'fa-music', 'cor'=>'#8b5cf6', 'texto_busca'=>strtolower($m['nome'].' '.$m['descricao'].' '.$m['tipo']));
}
foreach($pacotes as $i => $p) {
    $dadosBusca[] = array('tipo'=>'pacote', 'id'=>'p-'.$i, 'titulo'=>$p['nome'], 'descricao'=>$p['duracao'].' dias • '.formatarPreco($p['preco']), 'url'=>'reservas.php?pacote='.$p['id'], 'icon'=>'fa-suitcase', 'cor'=>'#06b6d4', 'texto_busca'=>strtolower($p['nome'].' '.$p['descricao'].' '.implode(' ',$p['destinos'])));
}
foreach($eventos as $i => $e) {
    $dadosBusca[] = array('tipo'=>'evento', 'id'=>'e-'.$i, 'titulo'=>$e['nome'], 'descricao'=>$e['data'].' • '.$e['local'], 'url'=>'#eventos', 'icon'=>'fa-calendar-alt', 'cor'=>'#ef4444', 'texto_busca'=>strtolower($e['nome'].' '.$e['descricao'].' '.$e['local'].' '.$e['data']));
}

// Gerar token CSRF se não existir
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="<?= esc($user_lang ?? 'pt') ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>Portal de Turismo de Angola - Descubra a Beleza de Angola</title>
    <meta name="description" content="Descubra a riqueza natural, cultural e histórica de Angola. Destinos, pacotes, gastronomia e muito mais.">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    
<style>
    :root { --primary:#004d40; --secondary:#159f5f; --accent:#f59e0b; --light:#f8fafc; --dark:#0f172a; }
    body { font-family:'Inter',sans-serif; background:#f9fafb; color:#1e293b; scroll-behavior:smooth; overflow-x:hidden; }
    [data-theme="dark"] body { background:#0f172a; color:#e2e8f0; }
    [data-theme="dark"] .info-card, [data-theme="dark"] .destination-card, [data-theme="dark"] .package-card, [data-theme="dark"] .culture-card, [data-theme="dark"] .tips-card, [data-theme="dark"] .quote-section { background:#1e293b !important; color:#e2e8f0 !important; }
    [data-theme="dark"] .card-title, [data-theme="dark"] h4, [data-theme="dark"] .section-title { color:#a7f3d0 !important; }
    [data-theme="dark"] .badge-custom { background:#0c4a35 !important; color:#6ee7b7 !important; }
    [data-theme="dark"] .navbar { background:#003d33 !important; }
    [data-theme="dark"] .search-input { background:rgba(255,255,255,0.1) !important; color:white !important; border-color:#334155 !important; }
    [data-theme="dark"] .search-results { background:#1e293b; border-color:#334155; }
    [data-theme="dark"] .search-item { border-color:#334155; }
    [data-theme="dark"] .search-item:hover { background:#334155; }
    [data-theme="dark"] .search-item-title { color:#a7f3d0; }
    [data-theme="dark"] .search-item-desc { color:#94a3b8; }
    [data-theme="dark"] .tips-card { background:#1e293b; }
    [data-theme="dark"] .tips-card h5 { color:#a7f3d0; }
    [data-theme="dark"] .tips-card p { color:#cbd5e1; }
    [data-theme="dark"] .search-clear { background:#334155 !important; color:#e2e8f0 !important; }
    [data-theme="dark"] .search-clear:hover { background:#475569 !important; }
    
    .navbar { background:var(--primary); box-shadow:0 2px 15px rgba(0,0,0,0.1); padding:0.8rem 0; position:sticky; top:0; z-index:1030; }
    .navbar-brand { font-family:'Montserrat',sans-serif; font-weight:800; font-size:1.4rem; color:white!important; display:flex; align-items:center; gap:12px; }
    .navbar-brand img { height:42px; border-radius:8px; object-fit:cover; border:2px solid rgba(255,255,255,0.2); }
    .nav-link { color:rgba(255,255,255,0.9)!important; font-weight:600; margin:0 8px; padding:0.4rem 0.6rem; border-radius:6px; transition:all 0.25s; }
    .nav-link:hover,.nav-link.active { background:rgba(21,159,95,0.3); color:white!important; }
    .user-avatar { width:36px; height:36px; border-radius:50%; object-fit:cover; border:2px solid white; background:var(--secondary); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:0.9rem; }
    .dropdown-menu { border:none; box-shadow:0 6px 20px rgba(0,0,0,0.15); border-radius:12px; padding:0.5rem 0; }
    .dropdown-item:hover { background:var(--secondary); color:white; }
    
    .video-section { width:100%; height:500px; position:relative; overflow:hidden; margin-bottom:3rem; }
    @media(max-width:768px){.video-section{height:350px}}
    @media(max-width:480px){.video-section{height:280px}}
    .video-bg { position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:1; }
    .video-overlay { position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,30,25,0.65); display:flex; align-items:center; justify-content:center; z-index:2; color:white; padding:1.5rem; }
    .video-content { text-align:center; max-width:800px; }
    .video-content h2 { font-family:'Montserrat',sans-serif; font-size:2.8rem; font-weight:800; margin-bottom:1rem; text-shadow:0 2px 4px rgba(0,0,0,0.4); }
    @media(max-width:768px){.video-content h2{font-size:1.8rem}}
    
    /* ===== BARRA DE PESQUISA AVANÇADA ===== */
    .search-container { position:relative; max-width:450px; margin:0 auto; }
    @media(max-width:991px){.search-container{margin:0.5rem auto 0; max-width:100%; width:100%;}}
    .search-wrapper { position:relative; display:flex; align-items:center; }
    .search-input { width:100%; padding:0.5rem 2.5rem 0.5rem 2.5rem; border:1px solid rgba(255,255,255,0.3); border-radius:20px; background:rgba(255,255,255,0.15); color:white; font-size:0.95rem; transition:all 0.3s; }
    .search-input::placeholder { color:rgba(255,255,255,0.7); }
    .search-input:focus { background:rgba(255,255,255,0.25); outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(245,158,11,0.3); }
    .search-icon { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.8); pointer-events:none; }
    .search-clear { position:absolute; right:12px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.2); border:none; border-radius:50%; width:24px; height:24px; display:flex; align-items:center; justify-content:center; color:white; cursor:pointer; opacity:0; transition:opacity 0.2s; padding:0; font-size:0.7rem; }
    .search-clear.visible { opacity:1; }
    .search-clear:hover { background:rgba(255,255,255,0.3); }
    
    .search-results { position:absolute; top:100%; left:0; right:0; background:white; border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 10px 40px rgba(0,0,0,0.15); max-height:400px; overflow-y:auto; z-index:1040; display:none; margin-top:5px; }
    .search-results.show { display:block; animation:slideDown 0.2s ease; }
    @keyframes slideDown { from{opacity:0; transform:translateY(-10px)} to{opacity:1; transform:translateY(0)} }
    .search-item { padding:0.8rem 1.2rem; border-bottom:1px solid #f1f5f9; cursor:pointer; transition:background 0.2s; display:flex; align-items:center; gap:10px; }
    .search-item:hover, .search-item.active { background:var(--light); }
    .search-item-icon { width:32px; height:32px; border-radius:8px; color:white; display:flex; align-items:center; justify-content:center; font-size:0.9rem; flex-shrink:0; }
    .search-item-content { flex:1; min-width:0; }
    .search-item-title { font-weight:600; color:var(--primary); margin-bottom:0.2rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .search-item-title mark { background:rgba(245,158,11,0.3); padding:0 2px; border-radius:2px; }
    .search-item-desc { font-size:0.85rem; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .search-item-category { font-size:0.75rem; background:var(--accent); color:var(--primary); padding:2px 8px; border-radius:10px; font-weight:600; flex-shrink:0; }
    .search-no-results { padding:1rem; text-align:center; color:#64748b; }
    .search-footer { padding:0.6rem 1.2rem; border-top:1px solid #e2e8f0; background:#f8fafc; font-size:0.8rem; color:#64748b; display:flex; justify-content:space-between; align-items:center; }
    .search-keyboard-hint { display:flex; gap:4px; }
    .search-key { background:#e2e8f0; padding:2px 6px; border-radius:4px; font-family:monospace; font-size:0.75rem; }
    
    .destination-card { border:none; border-radius:16px; overflow:hidden; box-shadow:0 6px 15px rgba(0,0,0,0.08); transition:transform 0.3s,box-shadow 0.3s; height:100%; display:flex; flex-direction:column; background:white; }
    .destination-card:hover { transform:translateY(-10px); box-shadow:0 15px 30px rgba(0,0,0,0.2); }
    .card-img-wrapper { position:relative; overflow:hidden; }
    .card-img-top { height:200px; object-fit:cover; transition:transform 0.5s; width:100%; }
    @media(max-width:576px){.card-img-top{height:160px}}
    .destination-card:hover .card-img-top { transform:scale(1.05); }
    .gallery-thumb { position:absolute; top:10px; right:10px; background:rgba(255,255,255,0.95); padding:5px 10px; border-radius:20px; font-size:0.85rem; font-weight:600; color:var(--primary); cursor:pointer; z-index:10; transition:all 0.3s; display:flex; align-items:center; gap:4px; }
    .gallery-thumb:hover { background:var(--accent); color:white; }
    .card-body { padding:1.5rem; flex-grow:1; }
    @media(max-width:576px){.card-body{padding:1rem}}
    .card-title { color:var(--primary); margin-bottom:0.8rem; font-size:1.35rem; font-weight:700; }
    .badge-custom { background:#ecfdf5; color:var(--secondary); font-weight:600; padding:0.25rem 0.7rem; border-radius:50px; font-size:0.85rem; display:inline-block; margin:0.2rem 0.3rem 0.2rem 0; }
    .price { font-weight:700; color:var(--primary); }
    .card-actions { margin-top:auto; display:flex; justify-content:space-between; align-items:center; gap:10px; }
    .like-btn { background:none; border:none; font-size:1.5rem; cursor:pointer; color:#cbd5e1; transition:all 0.25s; padding:0.3rem; border-radius:8px; }
    .like-btn:hover:not(.liked) { background:#f1f5f9; color:#94a3b8; }
    .like-btn.liked { color:var(--accent); transform:scale(1.1); animation:pulse 0.3s ease; }
    @keyframes pulse { 0%{transform:scale(1)} 50%{transform:scale(1.3)} 100%{transform:scale(1.1)} }
    .likes-count { background:#f0fdf4; color:var(--secondary); padding:0.25rem 0.6rem; border-radius:20px; font-weight:700; font-size:0.9rem; display:flex; align-items:center; gap:4px; }
    
    .section-title { font-family:'Montserrat',sans-serif; color:var(--primary); position:relative; padding-bottom:0.8rem; margin:3rem 0 2rem; text-align:center; }
    .section-title:after { content:''; position:absolute; bottom:0; left:50%; transform:translateX(-50%); width:70px; height:4px; background:var(--accent); border-radius:2px; }
    .section-subtitle { text-align:center; max-width:700px; margin:0 auto 2.5rem; color:#475569; font-size:1.1rem; }
    @media(max-width:768px){.section-subtitle{font-size:1rem}}
    
    .info-card { background:white; border-radius:16px; padding:1.8rem; box-shadow:0 4px 12px rgba(0,0,0,0.05); height:100%; display:flex; flex-direction:column; text-align:center; }
    .info-card h4 { color:var(--primary); margin-bottom:1rem; font-family:'Montserrat',sans-serif; }
    
    .package-card { background:white; border-radius:16px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.15); height:100%; display:flex; flex-direction:column; position:relative; }
    .package-card:hover { transform:translateY(-5px); transition:transform 0.3s; }
    .badge-exclusive { position:absolute; top:15px; right:15px; background:var(--accent); color:var(--primary); font-weight:700; padding:0.3rem 0.8rem; border-radius:20px; font-size:0.85rem; z-index:10; }
    .package-desc { color:#475569; margin-bottom:1rem; flex-grow:1; }
    .package-meta { color:#64748b; font-size:0.9rem; margin-bottom:1rem; }
    .package-price { font-size:1.5rem; font-weight:800; color:var(--accent); margin-bottom:1rem; }
    .btn-book { background:var(--secondary); color:white; font-weight:600; border-radius:8px; padding:0.5rem 1.5rem; transition:all 0.25s; border:none; }
    .btn-book:hover { background:var(--primary); transform:translateY(-2px); }
    
    .why-image { width:90px; height:90px; border-radius:50%; overflow:hidden; margin:0 auto 1.5rem; box-shadow:0 4px 12px rgba(0,0,0,0.1); border:3px solid white; }
    @media(max-width:576px){.why-image{width:70px; height:70px}}
    .why-image img { width:100%; height:100%; object-fit:cover; display:block; }
    .culture-card { background:white; border-radius:16px; overflow:hidden; box-shadow:0 6px 15px rgba(0,0,0,0.08); transition:transform 0.3s; height:100%; }
    .culture-card:hover { transform:translateY(-5px); }
    .culture-img { height:180px; object-fit:cover; width:100%; }
    @media(max-width:576px){.culture-img{height:140px}}
    .culture-badge { background:var(--accent); color:var(--primary); font-size:0.8rem; padding:4px 10px; border-radius:20px; font-weight:600; }
    
    .tips-card { background:var(--light); border-left:4px solid var(--secondary); padding:1.2rem; border-radius:0 10px 10px 0; margin-bottom:1rem; }
    .tips-card h5 { color:var(--primary); margin-bottom:0.5rem; }
    .tips-card p { color:#475569; margin:0; font-size:0.95rem; }
    
    .quote-section { background:linear-gradient(to right,var(--primary),#003d33); color:white; padding:4rem 0; margin:3rem 0; border-radius:16px; text-align:center; }
    .quote { font-family:'Montserrat',sans-serif; font-size:1.8rem; font-style:italic; max-width:900px; margin:0 auto 1.5rem; line-height:1.4; }
    @media(max-width:768px){.quote{font-size:1.4rem}}
    .quote-author { font-size:1.2rem; opacity:0.9; }
    
    footer { background:var(--primary); color:white; padding:3rem 0 2rem; margin-top:4rem; }
    footer h5 { font-family:'Montserrat',sans-serif; margin-bottom:1.2rem; color:var(--accent); }
    footer a { color:#cbd5e1; text-decoration:none; transition:color 0.2s; display:block; margin-bottom:0.6rem; }
    footer a:hover { color:white; }
    .social-icons a { display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; background:rgba(255,255,255,0.15); border-radius:50%; margin:0 6px; color:white; font-size:1.1rem; transition:all 0.3s; }
    .social-icons a:hover { background:var(--accent); transform:translateY(-3px); }
    
    .toast { border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); }
    .lightbox-modal { display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.95); }
    .lightbox-content { margin:auto; display:block; max-width:90%; max-height:85%; margin-top:3%; border-radius:8px; }
    .lightbox-close { position:absolute; top:20px; right:35px; color:#f1f1f1; font-size:40px; font-weight:bold; cursor:pointer; }
    .lightbox-close:hover { color:var(--accent); }
    .lightbox-prev,.lightbox-next { cursor:pointer; position:absolute; top:50%; width:auto; padding:16px; margin-top:-50px; color:white; font-weight:bold; font-size:30px; transition:0.3s ease; user-select:none; background:rgba(0,0,0,0.3); border-radius:8px; z-index:10000; }
    .lightbox-next { right:20px; }
    .lightbox-prev { left:20px; }
    .lightbox-prev:hover,.lightbox-next:hover { background:var(--secondary); }
    .lightbox-caption { position:absolute; bottom:20px; left:50%; transform:translateX(-50%); color:#ccc; font-size:1rem; text-align:center; background:rgba(0,0,0,0.6); padding:8px 16px; border-radius:20px; }
    @media(max-width:576px){.lightbox-prev,.lightbox-next{font-size:24px; padding:12px} .lightbox-close{font-size:32px; top:15px; right:25px}}
    
    /* ===== GOOGLE TRANSLATE (REDUZIDO E MODERNO) ===== */
    #google_translate_element { margin-left:8px; }
    .goog-te-gadget { font-family:'Inter',sans-serif!important; font-size:11px !important; color:white !important; }
    .goog-te-gadget-simple { background:rgba(255,255,255,0.12)!important; border:none!important; border-radius:10px!important; padding:2px 6px!important; font-size:11px!important; height:28px; display:flex!important; align-items:center; cursor:pointer; transition:background 0.2s; }
    .goog-te-gadget-simple:hover { background:rgba(255,255,255,0.2)!important; }
    .goog-te-gadget-simple span, .goog-te-menu-value span { color:white!important; font-size:11px!important; line-height:1; }
    .goog-te-gadget-simple span:last-child { display:none !important; }
    .goog-te-gadget-icon { display:none !important; }
    .goog-te-banner-frame, .skiptranslate, .goog-te-spinner-pos, .goog-te-spinner { display:none !important; }
    body { top:0 !important; position:static !important; }
    iframe.goog-te-menu-frame { top:40px !important; box-shadow:0 4px 20px rgba(0,0,0,0.2); border-radius:8px; }
    [data-theme="dark"] .goog-te-menu-frame { background:#1e293b !important; }
    [data-theme="dark"] .goog-te-menu-frame .goog-te-menu-value { background:#1e293b !important; color:#e2e8f0 !important; }
    
    .btn-outline-modern { color:var(--secondary); border-color:var(--secondary); padding:0.4rem 1rem; font-weight:600; border-radius:8px; }
    .btn-outline-modern:hover { background:var(--secondary); color:white; }
    .btn-primary-modern { background:var(--secondary); border-color:var(--secondary); padding:0.4rem 1rem; font-weight:600; border-radius:8px; }
    .btn-primary-modern:hover { background:var(--primary); border-color:var(--primary); }
    
    .theme-toggle { background:none; border:none; color:white; font-size:1.2rem; cursor:pointer; padding:0.5rem; border-radius:50%; transition:background 0.2s; }
    .theme-toggle:hover { background:rgba(255,255,255,0.1); }
    
    img,video { max-width:100%; height:auto; }
    
    @media(max-width:991px){
        .navbar-nav { align-items:flex-start !important; }
        .search-container { order:3; width:100%; margin-top:1rem; }
        #google_translate_element { order:4; margin:0.5rem 0; }
    }
    @media(max-width:576px){
        .search-container { max-width:100%; }
        .search-input { font-size:0.9rem; padding:0.4rem 2.2rem 0.4rem 2.2rem; }
        .goog-te-gadget-simple { padding:2px 5px !important; height:26px; }
        .goog-te-gadget-simple span { font-size:10px !important; }
    }
</style>
</head>
<body>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="fas fa-star me-2"></i>Adicionado às suas estrelas!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
        </div>
    </div>
</div>

<!-- Modal Detalhes -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">...</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Galeria -->
<div id="lightbox" class="lightbox-modal">
    <span class="lightbox-close" aria-label="Fechar">&times;</span>
    <img class="lightbox-content" id="lightbox-img" alt="Imagem ampliada">
    <div class="lightbox-caption" id="lightbox-caption"></div>
    <a class="lightbox-prev" aria-label="Imagem anterior">&#10094;</a>
    <a class="lightbox-next" aria-label="Próxima imagem">&#10095;</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/logo.png" alt="Logotipo Portal de Turismo" onerror="this.style.display='none'">
            <span>Portal de Turismo de Angola</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link active" href="index.php">Início</a></li>
                <li class="nav-item my-2 my-lg-0 ms-lg-3">
                    <div class="search-container">
                        <div class="search-wrapper">
                            <i class="fas fa-search search-icon" aria-hidden="true"></i>
                            <input type="text" class="search-input" id="globalSearch" placeholder="Buscar destinos, cultura, pacotes..." autocomplete="off" aria-label="Buscar no site">
                            <button type="button" class="search-clear" id="searchClear" aria-label="Limpar busca"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="search-results" id="searchResults" role="listbox" aria-live="polite"></div>
                    </div>
                </li>
                
                <!-- Google Translate -->
                <li class="nav-item ms-2"><div id="google_translate_element" aria-label="Traduzir site"></div></li>
                
                <!-- Theme Toggle -->
                <li class="nav-item">
                    <button class="theme-toggle" id="themeToggle" aria-label="Alternar tema">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                </li>
                
                <!-- Perfil Usuário -->
                <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link dropdown-toggle p-0" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu do usuário">
                        <div class="user-avatar">
                            <?php if (!empty($user_avatar)): ?>
                                <img src="<?= esc($user_avatar) ?>" alt="Foto de perfil" onerror="this.parentElement.innerHTML='<?= strtoupper(substr($user_name ?? 'U', 0, 1)) ?>'">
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
                <li class="nav-item"><a class="nav-link ms-2" href="cadastro.php" style="color:var(--accent);">Cadastrar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Vídeo Hero -->
<section class="video-section">
    <video autoplay muted loop playsinline poster="assets/img/turismo-video-thumb.jpg" class="video-bg" aria-label="Vídeo de apresentação de Angola">
        <source src="video/angola.mp4" type="video/mp4">
        Seu navegador não suporta vídeos HTML5.
    </video>
    <div class="video-overlay">
        <div class="container">
            <div class="video-content">
                <h2>Descubra a Beleza de Angola</h2>
                <p>Do deserto do Namibe às cataratas de Kalandula — uma jornada inesquecível.</p>
                <a href="destinos.php" class="btn btn-light btn-lg px-4 py-2">Explore Agora</a>
            </div>
        </div>
    </div>
</section>

<!-- Estatísticas -->
<section class="container py-5">
    <h2 class="section-title">Angola em Números</h2>
    <p class="section-subtitle">Dados que revelam a riqueza geográfica, cultural e natural do nosso país.</p>
    <div class="row g-4">
        <div class="col-6 col-md-3">
            <div class="info-card">
                <div class="icon mb-3"><i class="fas fa-map-marked-alt" style="font-size:2.4rem;color:var(--secondary);" aria-hidden="true"></i></div>
                <div class="stat-number" style="font-size:2rem;font-weight:800;color:var(--primary);">18</div>
                <div class="stat-label">Províncias</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="info-card">
                <div class="icon mb-3"><i class="fas fa-water" style="font-size:2.4rem;color:var(--secondary);" aria-hidden="true"></i></div>
                <div class="stat-number" style="font-size:2rem;font-weight:800;color:var(--primary);">1.246</div>
                <div class="stat-label">km de Costa</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="info-card">
                <div class="icon mb-3"><i class="fas fa-tree" style="font-size:2.4rem;color:var(--secondary);" aria-hidden="true"></i></div>
                <div class="stat-number" style="font-size:2rem;font-weight:800;color:var(--primary);">24</div>
                <div class="stat-label">Parques Nacionais</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="info-card">
                <div class="icon mb-3"><i class="fas fa-users" style="font-size:2.4rem;color:var(--secondary);" aria-hidden="true"></i></div>
                <div class="stat-number" style="font-size:2rem;font-weight:800;color:var(--primary);">40+</div>
                <div class="stat-label">Etnias</div>
            </div>
        </div>
    </div>
</section>

<!-- Destinos -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Destinos Imperdíveis em Angola</h2>
        <p class="section-subtitle">Explore os tesouros naturais e culturais que fazem de Angola um destino único no mundo.</p>
        <div class="row g-4">
            <?php foreach($destinos as $ponto_id => $d): 
                $ja_votou = function_exists('verificarVoto') ? verificarVoto($ponto_id, $usuario_id, $pdo) : false;
                $total = function_exists('getTotalCurtidas') ? getTotalCurtidas($ponto_id, $pdo) : rand(12, 156);
                $totalImagens = isset($galeriaImagens[$ponto_id]) ? count($galeriaImagens[$ponto_id]) : 1;
            ?>
            <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3">
                <article class="destination-card">
                    <div class="card-img-wrapper">
                        <img src="<?=esc($d['img'])?>" class="card-img-top" alt="<?=esc($d['nome'])?>" onerror="this.src='https://via.placeholder.com/400x200?text=<?=urlencode($d['nome'])?>'">
                        <?php if($totalImagens>1):?><div class="gallery-thumb" onclick="openLightbox(<?=intval($ponto_id)?>,0)" role="button" tabindex="0"><i class="fas fa-images me-1" aria-hidden="true"></i><?=$totalImagens?></div><?php endif;?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?=esc($d['nome'])?></h5>
                        <div class="mb-2"><span class="badge-custom"><?=esc($d['local'])?></span><span class="badge-custom"><?=esc($d['tipo'])?></span></div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="rating" aria-label="Avaliação 5 estrelas"><?php for($i=0;$i<5;$i++):?><i class="fas fa-star text-warning" style="font-size:0.9rem;" aria-hidden="true"></i><?php endfor;?></div>
                            <span class="price"><?=esc($d['preco'])?></span>
                        </div>
                        <p class="card-text flex-grow-1"><?=esc($d['descricao_curta'])?></p>
                        <div class="card-actions">
                            <button class="btn btn-outline-modern btn-sm" onclick="showDetails(<?=intval($ponto_id)?>)"><i class="fas fa-info-circle me-1" aria-hidden="true"></i> Detalhes</button>
                            <div class="d-flex align-items-center gap-2">
                                <?php if(function_exists('isLoggedIn') && isLoggedIn()):?>
                                    <button class="like-btn <?=$ja_votou?'liked':''?>" data-id="<?=intval($ponto_id)?>" onclick="likePoint(this)" <?=$ja_votou?'disabled':''?> aria-label="Adicionar aos favoritos"><i class="fas fa-star" aria-hidden="true"></i></button>
                                    <span class="likes-count"><i class="fas fa-star" aria-hidden="true"></i><span class="vote-count"><?=$total?></span></span>
                                <?php else:?>
                                    <button class="btn btn-primary-modern btn-sm" onclick="showLoginAlert()"><i class="fas fa-star me-1" aria-hidden="true"></i> Estrela</button>
                                <?php endif;?>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            <?php endforeach;?>
        </div>
        <div class="text-center mt-5"><a href="destinos.php" class="btn btn-primary-modern px-4 py-2">Ver Todos os Destinos <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a></div>
    </div>
</section>

<!-- Por que visitar -->
<section class="container py-5">
    <h2 class="section-title">Por que Visitar Angola?</h2>
    <div class="row g-4 text-center">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="info-card">
                <div class="why-image"><img src="assets/img/why/biodiversidade.jpg" alt="Biodiversidade de Angola" onerror="this.src='https://via.placeholder.com/90?text=Natureza'"></div>
                <h4>Biodiversidade</h4>
                <p>Palanca negra, elefantes e aves endémicas.</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="info-card">
                <div class="why-image"><img src="assets/img/why/cultura.jpg" alt="Cultura angolana" onerror="this.src='https://via.placeholder.com/90?text=Cultura'"></div>
                <h4>Cultura Viva</h4>
                <p>Semba, kizomba, artesanato e festivais.</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="info-card">
                <div class="why-image"><img src="assets/img/why/gastronomia.jpg" alt="Gastronomia angolana" onerror="this.src='https://via.placeholder.com/90?text=Comida'"></div>
                <h4>Gastronomia</h4>
                <p>Funge com muamba, calulu e mufete.</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="info-card">
                <div class="why-image"><img src="assets/img/why/clima.jpg" alt="Clima de Angola" onerror="this.src='https://via.placeholder.com/90?text=Sol'"></div>
                <h4>Clima Ideal</h4>
                <p>Maio a Setembro: estação seca perfeita.</p>
            </div>
        </div>
    </div>
</section>

<!-- Dicas de Viagem -->
<section class="container mt-5">
    <h2 class="section-title">Viaje com Segurança e Conforto</h2>
    <p class="section-subtitle text-center mb-4">Tudo o que você precisa saber antes de embarcar na sua aventura angolana.</p>
    <div class="row g-4">
        <?php foreach($dicasViagem as $dica): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <article class="tips-card">
                <h5><i class="fas fa-shield-alt me-2 text-info" aria-hidden="true"></i><?=esc($dica['titulo'])?></h5>
                <p><?=esc($dica['conteudo'])?></p>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Gastronomia -->
<section class="py-5" style="background:#f8fafc;" id="gastronomia">
    <div class="container">
        <h2 class="section-title">Sabores de Angola</h2>
        <p class="section-subtitle">Descubra a culinária angolana: pratos tradicionais cheios de história e sabor.</p>
        <div class="row g-4">
            <?php foreach($gastronomia as $prato): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="culture-card">
                    <img src="<?=esc($prato['imagem'])?>" class="culture-img" alt="<?=esc($prato['nome'])?>" onerror="this.src='https://via.placeholder.com/300x180?text=<?=urlencode($prato['nome'])?>'">
                    <div class="card-body">
                        <h5 class="card-title"><?=esc($prato['nome'])?></h5>
                        <span class="badge-custom mb-2"><?=esc($prato['origem'])?></span>
                        <p class="card-text"><?=esc($prato['descricao'])?></p>
                        <button class="btn btn-outline-modern btn-sm w-100" onclick="alert('Experimente <?=esc($prato['nome'])?> em restaurantes locais!')"><i class="fas fa-utensils me-1" aria-hidden="true"></i> Onde Encontrar</button>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Música e Dança -->
<section class="py-5" id="cultura">
    <div class="container">
        <h2 class="section-title">Ritmos de Angola</h2>
        <p class="section-subtitle">Conheça os sons e passos que fazem Angola dançar.</p>
        <div class="row g-4">
            <?php foreach($musicaDanca as $ritmo): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="culture-card">
                    <img src="<?=esc($ritmo['imagem'])?>" class="culture-img" alt="<?=esc($ritmo['nome'])?>" onerror="this.src='https://via.placeholder.com/300x180?text=<?=urlencode($ritmo['nome'])?>'">
                    <div class="card-body">
                        <h5 class="card-title"><?=esc($ritmo['nome'])?></h5>
                        <span class="culture-badge mb-2"><?=esc($ritmo['tipo'])?></span>
                        <p class="card-text"><?=esc($ritmo['descricao'])?></p>
                        <button class="btn btn-outline-modern btn-sm w-100" onclick="alert('Ouça <?=esc($ritmo['nome'])?> em rádios locais e festivais!')"><i class="fas fa-music me-1" aria-hidden="true"></i> Ouvir Agora</button>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Artesanato -->
<section class="py-5" style="background:#f8fafc;">
    <div class="container">
        <h2 class="section-title">Artesanato Angolano</h2>
        <p class="section-subtitle">Peças únicas feitas à mão, carregadas de tradição e significado.</p>
        <div class="row g-4">
            <?php foreach($artesanato as $peca): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="culture-card">
                    <img src="<?=esc($peca['imagem'])?>" class="culture-img" alt="<?=esc($peca['nome'])?>" onerror="this.src='https://via.placeholder.com/300x180?text=<?=urlencode($peca['nome'])?>'">
                    <div class="card-body">
                        <h5 class="card-title"><?=esc($peca['nome'])?></h5>
                        <span class="badge-custom mb-2"><?=esc($peca['material'])?></span>
                        <p class="card-text"><?=esc($peca['descricao'])?></p>
                        <button class="btn btn-outline-modern btn-sm w-100" onclick="alert('Encontre artesanato autêntico em mercados locais e feiras de arte!')"><i class="fas fa-shopping-bag me-1" aria-hidden="true"></i> Comprar</button>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Eventos -->
<section class="py-5" id="eventos">
    <div class="container">
        <h2 class="section-title">Eventos Culturais</h2>
        <p class="section-subtitle">Não perca as celebrações que celebram a alma angolana.</p>
        <div class="row g-4">
            <?php foreach($eventos as $evento): ?>
            <div class="col-12 col-md-6">
                <article class="culture-card d-flex">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h5 class="card-title"><?=esc($evento['nome'])?></h5>
                        <div class="mb-2">
                            <span class="badge-custom"><i class="fas fa-calendar me-1" aria-hidden="true"></i><?=esc($evento['data'])?></span>
                            <span class="badge-custom"><i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i><?=esc($evento['local'])?></span>
                        </div>
                        <p class="card-text flex-grow-1"><?=esc($evento['descricao'])?></p>
                        <button class="btn btn-outline-modern btn-sm mt-2" onclick="alert('Planeje sua viagem para participar do <?=esc($evento['nome'])?>!')"><i class="fas fa-ticket-alt me-1" aria-hidden="true"></i> Planejar Visita</button>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Pacotes de Viagem -->
<section class="py-5" id="pacotes">
    <div class="container">
        <h2 class="section-title">Pacotes de Viagem</h2>
        <p class="section-subtitle">Escolha o pacote ideal para a sua aventura angolana.</p>
        <div class="row g-4">
            <?php foreach($pacotes as $pacote):?>
            <div class="col-md-6 col-lg-4">
                <article class="package-card">
                    <span class="badge-exclusive"><i class="fas fa-crown me-1" aria-hidden="true"></i>Exclusivo</span>
                    <img src="<?=esc($pacote['imagem'])?>" class="card-img-top" alt="<?=esc($pacote['nome'])?>" onerror="this.src='https://via.placeholder.com/400x200?text=<?=urlencode($pacote['nome'])?>'">
                    <div class="card-body">
                        <h5 class="card-title"><?=esc($pacote['nome'])?></h5>
                        <p class="package-desc"><?=esc($pacote['descricao'])?></p>
                        <div class="package-meta"><i class="fas fa-clock me-1" aria-hidden="true"></i> <?=$pacote['duracao']?> dias • <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i> <?=implode(', ',$pacote['destinos'])?></div>
                        <div class="package-price"><?=formatarPreco($pacote['preco'])?></div>
                        <a href="reservas.php?pacote=<?=$pacote['id']?>" class="btn btn-book w-100"><i class="fas fa-ticket-alt me-2" aria-hidden="true"></i>Reservar Agora</a>
                    </div>
                </article>
            </div>
            <?php endforeach;?>
        </div>
        <div class="text-center mt-5"><a href="pacotes.php" class="btn btn-primary-modern px-4 py-2">Ver Todos os Pacotes <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a></div>
    </div>
</section>

<!-- Frase Inspiradora -->
<section class="container">
    <div class="quote-section">
        <blockquote class="quote">"Angola não é só um país no mapa. É um sentimento que nasce na alma de quem a conhece."</blockquote>
        <footer class="quote-author">— Provérbio Angolano</footer>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                <h5>Portal de Turismo de Angola</h5>
                <p>Celebrando a diversidade, a beleza e a alma do nosso país. Um guia confiável para explorar Angola.</p>
                <div class="social-icons mt-3">
                    <a href="https://facebook.com/angolaturismo" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/angolaturismo" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com/@angolaturismo" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/244923456789" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
                <h5>Navegação</h5>
                <a href="index.php">Início</a>
                <a href="destinos.php">Destinos</a>
                <a href="provincias.php">Províncias</a>
                <a href="pacotes.php">Pacotes</a>
                <a href="contato.php">Contato</a>
            </div>
            <div class="col-md-6 col-lg-2 mb-4 mb-lg-0">
                <h5>Recursos</h5>
                <a href="gastronomia.php">Gastronomia</a>
                <a href="cultura.php">Cultura</a>
                <a href="galeria.php">Galeria</a>
                <a href="login.php">Login</a>
            </div>
            <div class="col-md-6 col-lg-4">
                <h5>Faz o seu Cadastro e Recebe as Melhores Ofertas</h5>
                <p>Receba novidades e ofertas exclusivas, vídeos, curtidas, imagens e muito mais.</p>
            </div>
        </div>
        <hr class="my-4" style="border-color:rgba(255,255,255,0.2);">
        <div class="text-center">&copy; <?=date('Y')?> Portal de Turismo de Angola. Todos os direitos reservados.</div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== DADOS PARA BUSCA =====
var searchDatabase = <?=json_encode($dadosBusca, JSON_HEX_TAG|JSON_HEX_AMP)?>;
var destinosData = <?=json_encode($destinos, JSON_HEX_TAG|JSON_HEX_AMP)?>;
var galeriaImagens = <?=json_encode($galeriaImagens, JSON_HEX_TAG|JSON_HEX_AMP)?>;
var currentLightboxIndex = 0;
var currentLightboxGallery = [];
var searchActiveIndex = -1;
var searchResultsCache = [];

// ===== FUNÇÕES UTILITÁRIAS =====
function esc(str){ var div = document.createElement('div'); div.textContent = str; return div.innerHTML; }
function formatarPreco(valor){ return 'AOA ' + valor.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
function highlightMatch(text, query){ if(!query) return esc(text); var regex = new RegExp('('+query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')+')', 'gi'); return esc(text).replace(regex, '<mark>$1</mark>'); }

// ===== TEMA =====
function toggleTheme(){ 
    var current = document.documentElement.getAttribute('data-theme'); 
    var novo = current === 'dark' ? 'light' : 'dark'; 
    document.documentElement.setAttribute('data-theme', novo); 
    var icon = document.getElementById('themeIcon');
    if(icon) icon.className = novo === 'dark' ? 'fas fa-sun' : 'fas fa-moon'; 
    localStorage.setItem('theme', novo); 
}

// ===== TOAST =====
function showToast(msg){ 
    var toastEl = document.getElementById('liveToast'); 
    if(!toastEl) return;
    toastEl.querySelector('.toast-body').innerHTML = '<i class="fas fa-star me-2"></i>'+esc(msg); 
    var toast = new bootstrap.Toast(toastEl, {delay: 2500}); 
    toast.show(); 
}

// ===== LIGHTBOX =====
function openLightbox(pontoId, index){ 
    if(typeof galeriaImagens === 'undefined' || !galeriaImagens[pontoId]) return; 
    currentLightboxGallery = galeriaImagens[pontoId]; 
    currentLightboxIndex = index || 0; 
    document.getElementById('lightbox').style.display = 'block'; 
    document.body.style.overflow = 'hidden'; 
    showLightboxImage(); 
}
function showLightboxImage(){ 
    var img = document.getElementById('lightbox-img');
    var caption = document.getElementById('lightbox-caption');
    if(img) img.src = currentLightboxGallery[currentLightboxIndex];
    if(caption) caption.textContent = 'Imagem ' + (currentLightboxIndex+1) + ' de ' + currentLightboxGallery.length;
}
function closeLightbox(){ 
    document.getElementById('lightbox').style.display = 'none'; 
    document.body.style.overflow = 'auto'; 
}
function nextImage(){ 
    currentLightboxIndex = (currentLightboxIndex + 1) % currentLightboxGallery.length; 
    showLightboxImage(); 
}
function prevImage(){ 
    currentLightboxIndex = (currentLightboxIndex - 1 + currentLightboxGallery.length) % currentLightboxGallery.length; 
    showLightboxImage(); 
}
var lbClose = document.querySelector('.lightbox-close');
var lbNext = document.querySelector('.lightbox-next');
var lbPrev = document.querySelector('.lightbox-prev');
if(lbClose) lbClose.onclick = closeLightbox;
if(lbNext) lbNext.onclick = nextImage;
if(lbPrev) lbPrev.onclick = prevImage;
var lbModal = document.getElementById('lightbox');
if(lbModal) lbModal.onclick = function(e){ if(e.target === this) closeLightbox(); };
document.onkeydown = function(e){ 
    if(lbModal && lbModal.style.display === 'block'){ 
        if(e.key === 'Escape') closeLightbox(); 
        if(e.key === 'ArrowRight') nextImage(); 
        if(e.key === 'ArrowLeft') prevImage(); 
    }
    // Navegação na busca
    var sr = document.getElementById('searchResults');
    if(sr && sr.classList.contains('show')){
        if(e.key === 'ArrowDown'){ e.preventDefault(); navigateSearchResults(1); }
        if(e.key === 'ArrowUp'){ e.preventDefault(); navigateSearchResults(-1); }
        if(e.key === 'Enter' && searchActiveIndex >= 0){ e.preventDefault(); selectSearchResult(searchActiveIndex); }
        if(e.key === 'Escape'){ sr.classList.remove('show'); searchActiveIndex = -1; }
    }
};

// ===== MODAL =====
function showDetails(pontoId){ 
    var d = destinosData[pontoId]; 
    if(!d) return; 
    document.getElementById('modalTitle').textContent = d.nome; 
    document.getElementById('modalBody').innerHTML = '<img src="'+d.img+'" class="img-fluid rounded mb-3" alt="'+d.nome+'" onerror="this.src=\'https://via.placeholder.com/600x400?text='+encodeURIComponent(d.nome)+'\'"><p><strong><i class="fas fa-map-marker-alt me-2"></i>Local:</strong> '+d.local+'</p><p><strong><i class="fas fa-tag me-2"></i>Tipo:</strong> '+d.tipo+'</p><p><strong><i class="fas fa-money-bill me-2"></i>Preço:</strong> '+d.preco+'</p>'+d.descricao_longa; 
    new bootstrap.Modal(document.getElementById('detailModal')).show(); 
}

// ===== CURTIR =====
function likePoint(btn){ 
    var pontoId = btn.getAttribute('data-id'); 
    var countEl = btn.nextElementSibling?.querySelector('.vote-count'); 
    var csrfToken = document.querySelector('meta[name="csrf-token"]'); 
    var tokenValue = csrfToken ? csrfToken.getAttribute('content') : ''; 
    fetch('api/curtir.php', { 
        method: 'POST', 
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, 
        body: 'ponto_id=' + encodeURIComponent(pontoId) + '&csrf_token=' + encodeURIComponent(tokenValue) 
    }).then(function(response) { return response.json(); })
    .then(function(data) { 
        if(data.success){ 
            btn.classList.add('liked'); 
            btn.disabled = true; 
            if(countEl) countEl.textContent = data.total; 
            showToast('Adicionado às suas estrelas!'); 
        } else { 
            if(data.total !== undefined && countEl){ countEl.textContent = data.total; } 
            if(data.message){ alert(data.message); } 
        }
    }).catch(function(error) { 
        console.log('Erro:', error); 
        alert('Erro de conexão. Verifique se api/curtir.php existe.'); 
    }); 
}
function showLoginAlert(){ alert('Faça login para adicionar este destino às suas estrelas!'); }

// ===== GOOGLE TRANSLATE - VERSÃO RESILIENTE =====
function googleTranslateElementInit(){
    try {
        // Aguarda o elemento existir
        if(!document.getElementById('google_translate_element')){
            setTimeout(googleTranslateElementInit, 100);
            return;
        }
        // Verifica se a API do Google está disponível
        if(typeof google === 'undefined' || !google.translate){
            console.warn('Google Translate API ainda não carregou, tentando novamente...');
            setTimeout(googleTranslateElementInit, 200);
            return;
        }
        new google.translate.TranslateElement({
            pageLanguage: 'pt',
            includedLanguages: 'pt,en,fr,es,de,it',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false,
            multilanguagePage: true
        }, 'google_translate_element');
    } catch(e) {
        console.warn('Google Translate inicialização falhou:', e);
        // Fallback visual discreto
        var el = document.getElementById('google_translate_element');
        if(el && !el.querySelector('select')) {
            el.innerHTML = '<small class="text-muted"><i class="fas fa-globe me-1"></i>Tradução</small>';
        }
    }
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function(){
    // Tema salvo
    var savedTheme = localStorage.getItem('theme');
    if(savedTheme){ 
        document.documentElement.setAttribute('data-theme', savedTheme); 
        var icon = document.getElementById('themeIcon');
        if(icon) icon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon'; 
    }
    
    // Toggle tema
    var themeToggle = document.getElementById('themeToggle');
    if(themeToggle) themeToggle.addEventListener('click', toggleTheme);
    
    // ===== BUSCA =====
    var searchInput = document.getElementById('globalSearch');
    var searchResults = document.getElementById('searchResults');
    var searchClear = document.getElementById('searchClear');
    
    if(searchInput){
        searchInput.addEventListener('input', function(e){
            var query = e.target.value.trim();
            if(query.length > 0){
                if(searchClear) searchClear.classList.add('visible');
            } else {
                if(searchClear) searchClear.classList.remove('visible');
                if(searchResults) { searchResults.classList.remove('show'); searchResults.innerHTML = ''; }
                searchActiveIndex = -1;
                return;
            }
            if(query.length < 2){ if(searchResults) searchResults.classList.remove('show'); return; }
            var results = performSearch(query);
            renderSearchResults(results, query);
        });
        if(searchClear){
            searchClear.addEventListener('click', function(){
                searchInput.value = '';
                searchClear.classList.remove('visible');
                if(searchResults) { searchResults.classList.remove('show'); searchResults.innerHTML = ''; }
                searchInput.focus();
            });
        }
        document.addEventListener('click', function(e){ 
            if(searchInput && searchResults && !searchInput.contains(e.target) && !searchResults.contains(e.target)){ 
                searchResults.classList.remove('show');
                searchActiveIndex = -1;
            }
        });
        searchInput.addEventListener('focus', function(){
            if(this.value.trim().length >= 2){
                var results = performSearch(this.value.trim());
                renderSearchResults(results, this.value.trim());
            }
        });
    }
    
    // Carregar script do Google Translate de forma assíncrona e resiliente
    if(!document.querySelector('script[src*="translate.google.com"]')){
        var gtScript = document.createElement('script');
        gtScript.type = 'text/javascript';
        gtScript.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        gtScript.async = true;
        gtScript.defer = true;
        gtScript.onerror = function(){
            console.warn('Não foi possível carregar o Google Translate');
            var el = document.getElementById('google_translate_element');
            if(el) el.innerHTML = '<small class="text-muted"><i class="fas fa-globe me-1"></i>PT</small>';
        };
        document.body.appendChild(gtScript);
    }
});

// ===== FUNÇÕES DE BUSCA =====
function performSearch(query){
    query = query.trim().toLowerCase();
    if(query.length < 2) return [];
    var results = [];
    for(var i=0; i<searchDatabase.length; i++){
        var item = searchDatabase[i];
        if(item.texto_busca.indexOf(query) >= 0){
            results.push(item);
        }
    }
    return results;
}

function renderSearchResults(results, query){
    var container = document.getElementById('searchResults');
    if(!container) return;
    if(results.length === 0){
        container.innerHTML = '<div class="search-no-results"><i class="fas fa-search me-2"></i>Nenhum resultado para "'+esc(query)+'"</div>';
        container.classList.add('show');
        searchResultsCache = [];
        searchActiveIndex = -1;
        return;
    }
    var html = '';
    var limit = Math.min(results.length, 8);
    for(var r=0; r<limit; r++){ 
        var item = results[r]; 
        html += '<div class="search-item" role="option" data-index="'+r+'" data-url="'+item.url+'" onclick="selectSearchResult('+r+')">'+
            '<div class="search-item-icon" style="background:'+item.cor+'"><i class="fas '+item.icon+'"></i></div>'+
            '<div class="search-item-content">'+
                '<div class="search-item-title">'+highlightMatch(item.titulo, query)+'</div>'+
                '<div class="search-item-desc">'+highlightMatch(item.descricao, query)+'</div>'+
            '</div>'+
            '<span class="search-item-category">'+item.tipo.toUpperCase()+'</span>'+
        '</div>'; 
    }
    html += '<div class="search-footer">'+
        '<span>'+results.length+' resultado'+(results.length>1?'s':'')+' encontrado'+(results.length>1?'s':'')+'</span>'+
        '<div class="search-keyboard-hint"><span class="search-key">↑</span><span class="search-key">↓</span> navegar • <span class="search-key">Enter</span> selecionar</div>'+
    '</div>';
    container.innerHTML = html;
    container.classList.add('show');
    searchResultsCache = results.slice(0, limit);
    searchActiveIndex = -1;
}

function navigateSearchResults(direction){
    if(searchResultsCache.length === 0) return;
    var items = document.querySelectorAll('.search-item');
    if(searchActiveIndex >= 0 && items[searchActiveIndex]){
        items[searchActiveIndex].classList.remove('active');
    }
    searchActiveIndex += direction;
    if(searchActiveIndex < 0) searchActiveIndex = searchResultsCache.length - 1;
    if(searchActiveIndex >= searchResultsCache.length) searchActiveIndex = 0;
    if(items[searchActiveIndex]){
        items[searchActiveIndex].classList.add('active');
        items[searchActiveIndex].scrollIntoView({block:'nearest'});
    }
}

function selectSearchResult(index){
    if(searchResultsCache[index] && searchResultsCache[index].url){
        window.location.href = searchResultsCache[index].url;
    }
}
</script>
</body>
</html>