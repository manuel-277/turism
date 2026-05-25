-- =====================================================
-- BANCO DE DADOS: portal_turismo_angola
-- AUTOR: Manuel Luciano
-- PROJETO: TCC - Portal de Turismo de Angola
-- INSTITUIÇÃO: [Sua Instituição]
-- ANO: 2026
-- FINALIDADE: Defesa Académica - Propriedade Intelectual Reservada
-- 
-- INSTRUÇÕES DE INSTALAÇÃO:
-- 1. Acesse o phpMyAdmin: http://localhost/phpmyadmin
-- 2. Clique na aba "SQL"
-- 3. Cole todo este código e clique em "Executar"
-- 4. Configure as credenciais em configuracoes.php
-- =====================================================

-- ===== CRIAR BANCO DE DADOS =====
CREATE DATABASE IF NOT EXISTS portal_turismo_angola 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE portal_turismo_angola;

-- =====================================================
-- TABELA: usuarios (Usuários do sistema)
-- =====================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_ativo (ativo),
    INDEX idx_admin (is_admin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: provincias (Províncias de Angola)
-- =====================================================
CREATE TABLE IF NOT EXISTS provincias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) UNIQUE NOT NULL,
    capital VARCHAR(100) DEFAULT NULL,
    area_km2 INT DEFAULT NULL,
    populacao INT DEFAULT NULL,
    descricao TEXT,
    imagem VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    FULLTEXT idx_busca (nome, descricao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: pontos_turisticos (Destinos turísticos)
-- =====================================================
CREATE TABLE IF NOT EXISTS pontos_turisticos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    provincia_id INT DEFAULT NULL,
    tipo VARCHAR(50) DEFAULT NULL,
    descricao_curta TEXT,
    descricao_longa TEXT,
    imagem_principal VARCHAR(255) DEFAULT NULL,
    latitude DECIMAL(10, 8) DEFAULT NULL,
    longitude DECIMAL(11, 8) DEFAULT NULL,
    preco VARCHAR(50) DEFAULT 'Grátis',
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_ativo (ativo),
    INDEX idx_provincia (provincia_id),
    FULLTEXT idx_busca (nome, descricao_curta, descricao_longa),
    FOREIGN KEY (provincia_id) REFERENCES provincias(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: votos (Curtidas/Favoritos dos usuários)
-- =====================================================
CREATE TABLE IF NOT EXISTS votos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    ponto_turistico_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_voto (usuario_id, ponto_turistico_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_ponto (ponto_turistico_id),
    
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (ponto_turistico_id) REFERENCES pontos_turisticos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: pacotes (Pacotes de viagem)
-- =====================================================
CREATE TABLE IF NOT EXISTS pacotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    descricao TEXT,
    itinerario TEXT,
    inclusoes TEXT,
    exclusoes TEXT,
    preco_base DECIMAL(10,2) NOT NULL,
    duracao_padrao INT DEFAULT 7,
    dificuldade ENUM('facil','medio','dificil') DEFAULT 'medio',
    grupo_max INT DEFAULT 12,
    destaque TINYINT(1) DEFAULT 0,
    imagem VARCHAR(255) DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_ativo (ativo),
    INDEX idx_destaque (destaque),
    FULLTEXT idx_busca (nome, descricao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: reservas (Reservas de pacotes de viagem)
-- =====================================================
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
    
    INDEX idx_usuario (usuario_id),
    INDEX idx_status (status),
    INDEX idx_data (data_inicio),
    INDEX idx_created (created_at),
    
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: mensagens (Mensagens de contato)
-- =====================================================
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
    INDEX idx_created (created_at),
    INDEX idx_email (email),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: galeria (Galeria de fotos)
-- =====================================================
CREATE TABLE IF NOT EXISTS galeria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    categoria ENUM('natureza','cultura','gastronomia','cidades','vida-selvagem') NOT NULL,
    local VARCHAR(100) NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255) NOT NULL,
    likes INT DEFAULT 0,
    usuario_id INT DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_categoria (categoria),
    INDEX idx_local (local),
    INDEX idx_ativo (ativo),
    INDEX idx_likes (likes DESC),
    FULLTEXT idx_busca (titulo, descricao, local),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: categorias_gastronomia (Categorias de pratos)
-- =====================================================
CREATE TABLE IF NOT EXISTS categorias_gastronomia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) UNIQUE NOT NULL,
    descricao TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: gastronomia (Pratos típicos)
-- =====================================================
CREATE TABLE IF NOT EXISTS gastronomia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    categoria_id INT DEFAULT NULL,
    origem VARCHAR(100) DEFAULT 'Nacional',
    descricao TEXT,
    ingredientes TEXT,
    preparo TEXT,
    imagem VARCHAR(255) DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_categoria (categoria_id),
    INDEX idx_ativo (ativo),
    FULLTEXT idx_busca (nome, descricao, ingredientes),
    FOREIGN KEY (categoria_id) REFERENCES categorias_gastronomia(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: eventos (Eventos e festivais)
-- =====================================================
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    descricao TEXT,
    data_inicio DATE DEFAULT NULL,
    data_fim DATE DEFAULT NULL,
    local VARCHAR(100) DEFAULT NULL,
    provincia_id INT DEFAULT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    site_url VARCHAR(255) DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_data (data_inicio),
    INDEX idx_ativo (ativo),
    INDEX idx_provincia (provincia_id),
    FULLTEXT idx_busca (nome, descricao, local),
    FOREIGN KEY (provincia_id) REFERENCES provincias(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: newsletter (Inscritos da newsletter)
-- =====================================================
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_ativo (ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: logs_sistema (Logs de atividades do admin)
-- =====================================================
CREATE TABLE IF NOT EXISTS logs_sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT DEFAULT NULL,
    acao VARCHAR(100) NOT NULL,
    tabela_afetada VARCHAR(50) DEFAULT NULL,
    registro_id INT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_usuario (usuario_id),
    INDEX idx_acao (acao),
    INDEX idx_created (created_at),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- VIEWS PARA CONSULTAS FREQUENTES
-- =====================================================

-- View: Estatísticas de Reservas
CREATE OR REPLACE VIEW vw_estatisticas_reservas AS
SELECT 
    status,
    COUNT(*) as total,
    SUM(preco_total) as receita_total
FROM reservas
GROUP BY status;

-- View: Top 10 Destinos Mais Curtidos
CREATE OR REPLACE VIEW vw_top_destinos AS
SELECT 
    p.id,
    p.nome,
    p.provincia_id,
    COUNT(v.id) as total_curtidas
FROM pontos_turisticos p
LEFT JOIN votos v ON p.id = v.ponto_turistico_id
WHERE p.ativo = 1
GROUP BY p.id
ORDER BY total_curtidas DESC
LIMIT 10;

-- View: Mensagens Não Lidas
CREATE OR REPLACE VIEW vw_mensagens_nao_lidas AS
SELECT 
    id,
    nome,
    email,
    assunto,
    created_at
FROM mensagens
WHERE status = 'nova'
ORDER BY created_at DESC;

-- View: Dashboard Admin (estatísticas gerais)
CREATE OR REPLACE VIEW vw_dashboard_admin AS
SELECT 
    (SELECT COUNT(*) FROM usuarios WHERE ativo = 1) as usuarios_ativos,
    (SELECT COUNT(*) FROM pontos_turisticos WHERE ativo = 1) as destinos_ativos,
    (SELECT COUNT(*) FROM reservas WHERE status = 'pendente') as reservas_pendentes,
    (SELECT COUNT(*) FROM mensagens WHERE status = 'nova') as mensagens_novas,
    (SELECT COUNT(*) FROM votos) as total_curtidas;

-- =====================================================
-- TRIGGERS PARA AUTOMAÇÃO (Versão Corrigida)
-- =====================================================

-- Remover triggers existentes para evitar erros de recriação
DROP TRIGGER IF EXISTS trg_log_status_usuario;
DROP TRIGGER IF EXISTS trg_log_nova_reserva;

-- Configurar delimitador para triggers
DELIMITER //

-- Trigger: Registrar log quando status do usuário é alterado
CREATE TRIGGER trg_log_status_usuario
AFTER UPDATE ON usuarios
FOR EACH ROW
BEGIN
    IF OLD.ativo != NEW.ativo THEN
        INSERT INTO logs_sistema (
            usuario_id, 
            acao, 
            tabela_afetada, 
            registro_id, 
            ip_address, 
            created_at
        ) VALUES (
            NEW.id, 
            CONCAT('status_alterado: ', IF(OLD.ativo=1,'ativo','inativo'), ' -> ', IF(NEW.ativo=1,'ativo','inativo')), 
            'usuarios', 
            NEW.id,
            NULL,
            NOW()
        );
    END IF;
END//

-- Trigger: Registrar log quando nova reserva é criada
CREATE TRIGGER trg_log_nova_reserva
AFTER INSERT ON reservas
FOR EACH ROW
BEGIN
    INSERT INTO logs_sistema (
        usuario_id,
        acao,
        tabela_afetada,
        registro_id,
        created_at
    ) VALUES (
        NEW.usuario_id,
        'nova_reserva_criada',
        'reservas',
        NEW.id,
        NOW()
    );
END//

-- Restaurar delimitador padrão
DELIMITER ;

-- =====================================================
-- DADOS DE EXEMPLO (SEED DATA)
-- =====================================================

-- ===== USUÁRIOS =====
-- Senhas hash geradas com password_hash('senha', PASSWORD_DEFAULT) do PHP
-- admin123 → $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- user123 → $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO usuarios (nome, email, senha, is_admin, ativo) VALUES
('Administrador', 'admin@turismoangola.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1),
('Manuel Luciano', 'manuel@turismoangola.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1),
('Usuário Teste', 'teste@turismoangola.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1);

-- ===== PROVÍNCIAS DE ANGOLA (18 províncias) =====
INSERT INTO provincias (nome, slug, capital, area_km2, populacao, descricao) VALUES
('Bengo', 'bengo', 'Caxito', 31371, 356641, 'Província conhecida por suas paisagens naturais e proximidade com Luanda.'),
('Benguela', 'benguela', 'Benguela', 39826, 2231385, 'Famosa por suas praias e clima ameno.'),
('Bié', 'bie', 'Kuito', 70314, 1455255, 'Província do planalto central com rica cultura ovimbundu.'),
('Cabinda', 'cabinda', 'Cabinda', 7270, 716076, 'Enclave com florestas tropicais e recursos petrolíferos.'),
('Cuando Cubango', 'cuando-cubango', 'Menongue', 199049, 534002, 'Região de savanas e vida selvagem.'),
('Cuanza Norte', 'cuanza-norte', 'N\'dalatando', 24110, 443386, 'Conhecida pelo vale do Rio Cuanza e agricultura.'),
('Cuanza Sul', 'cuanza-sul', 'Sumbe', 55660, 1881455, 'Província costeira com praias e agricultura.'),
('Cunene', 'cunene', 'Ondjiva', 87342, 990087, 'Fronteira com a Namíbia, extensão do Deserto do Namibe.'),
('Huambo', 'huambo', 'Huambo', 34270, 2019555, 'Coração político e cultural do planalto central.'),
('Huíla', 'huila', 'Lubango', 79023, 2497422, 'Famosa pelo Miradouro da Tundavala e Serra da Leba.'),
('Luanda', 'luanda', 'Luanda', 18835, 8330047, 'Capital e maior cidade de Angola.'),
('Lunda Norte', 'lunda-norte', 'Dundo', 103000, 862566, 'Centro diamantífero com florestas exuberantes.'),
('Lunda Sul', 'lunda-sul', 'Saurimo', 77637, 537587, 'Extração de diamantes e cultura chokwe.'),
('Malanje', 'malanje', 'Malanje', 97602, 986363, 'Terra das Quedas de Kalandula e Parque do Cangandala.'),
('Moxico', 'moxico', 'Luena', 223023, 758568, 'Maior província, banhada pelo Rio Zambeze.'),
('Namibe', 'namibe', 'Namibe', 57091, 495326, 'Deserto do Namibe e falésias dramáticas.'),
('Uíge', 'uige', 'Uíge', 58698, 1483118, 'Florestas tropicais e rica cultura bakongo.'),
('Zaire', 'zaire', 'M\'banza-Kongo', 40130, 594428, 'Berço do antigo Reino do Kongo, Patrimônio UNESCO.');

-- ===== PACOTES DE VIAGEM =====
INSERT INTO pacotes (nome, slug, descricao, itinerario, inclusoes, exclusoes, preco_base, duracao_padrao, dificuldade, grupo_max, destaque, imagem) VALUES
('Angola Clássica', 'classico', 'Luanda, Malanje, Huíla e Benguela em 7 dias. Experiência completa da diversidade angolana.', 'Dia 1: Chegada em Luanda. Dia 2: Miradouro da Lua e cidade. Dia 3: Voo para Malanje, Quedas de Kalandula. Dia 4: Parque do Cangandala. Dia 5: Voo para Lubango, Tundavala. Dia 6: Serra da Leba e retorno a Benguela. Dia 7: Praia da Baía Azul e partida.', 'Voos domésticos, hospedagem em hotéis 3-4 estrelas, café da manhã, guia turístico local, traslados aeroporto-hotel, seguro viagem básico.', 'Almoço e jantar, bebidas, gorjetas, gastos pessoais, vistos e vacinas.', 1200000.00, 7, 'facil', 12, 1, 'assets/pacotes/angola-classica.jpg'),
('Safári na Natureza', 'safari', 'Explore o Parque da Kissama com guia especializado. Safári fotográfico e observação de vida selvagem.', 'Dia 1: Chegada em Luanda e traslado ao lodge. Dia 2: Safári matinal no Parque da Kissama. Dia 3: Observação de aves e caminhada guiada. Dia 4: Safári ao pôr do sol. Dia 5: Café da manhã e partida.', 'Hospedagem em lodge ecológico, todas as refeições, guia especializado em vida selvagem, veículo 4x4 para safári, binóculos para observação, seguro viagem.', 'Voos internacionais, bebidas alcoólicas, gorjetas, equipamentos fotográficos profissionais.', 950000.00, 5, 'medio', 8, 1, 'assets/pacotes/safari-natureza.jpg'),
('Praias e Relaxamento', 'praia', '7 dias nas praias de Benguela e Namibe. Sol, mar e gastronomia à beira-mar.', 'Dia 1: Chegada em Benguela. Dia 2-3: Baía Azul e Praia Morena. Dia 4: Traslado para Namibe. Dia 5-6: Tômbua e deserto costeiro. Dia 7: Último dia de praia e partida.', 'Hospedagem em resorts à beira-mar, café da manhã e jantar, traslados, atividades de praia (caiaque, stand-up paddle), seguro viagem.', 'Voos, almoço, bebidas, spa e massagens, gastos pessoais.', 750000.00, 7, 'facil', 20, 0, 'assets/pacotes/praias-relax.jpg'),
('Rota Cultural Angolana', 'cultural', 'Imersão na cultura angolana: música, dança, artesanato e tradições de norte a sul.', 'Dia 1-2: Luanda e cultura urbana. Dia 3-4: Uíge e artesanato bakongo. Dia 5-6: Malanje e tradições. Dia 7-8: Huambo e Huíla. Dia 9-10: Namibe e cultura herero.', 'Todos os voos internos, hospedagem, todas as refeições, guias culturais locais, ingressos para festivais e museus, workshop de artesanato.', 'Voos internacionais, bebidas alcoólicas, compras pessoais, gorjetas extras.', 1800000.00, 10, 'medio', 15, 1, 'assets/pacotes/rota-cultural.jpg'),
('Aventura no Deserto', 'aventura', 'Deserto do Namibe, falésias de Tômbua e Parque Iona. Para quem busca emoção e paisagens únicas.', 'Dia 1: Chegada no Namibe. Dia 2: Trilha nas falésias. Dia 3-4: Parque Iona e safári fotográfico. Dia 5: Dunas e pôr do sol no deserto. Dia 6: Retorno e partida.', 'Hospedagem em acampamento ecológico e lodge, todas as refeições, guia de aventura, equipamento de trekking, veículo 4x4, seguro aventura.', 'Voos, bebidas, equipamentos pessoais de camping, gorjetas.', 1100000.00, 6, 'dificil', 10, 0, 'assets/pacotes/aventura-deserto.jpg'),
('Rota Gastronômica', 'gastronomia', 'Descubra os sabores de Angola: de mercados locais a restaurantes premiados.', 'Dia 1: Mercado de Luanda e aula de culinária. Dia 2: Restaurante tradicional em Benguela. Dia 3: Pesca e preparo de mufete. Dia 4: Degustação em Namibe. Dia 5: Encerramento com jantar de gala.', 'Hospedagem, todas as refeições, aulas de culinária com chefs locais, degustações guiadas, traslados, seguro viagem.', 'Voos, bebidas alcoólicas premium, compras em mercados, gorjetas.', 850000.00, 5, 'facil', 12, 0, 'assets/pacotes/rota-gastronomica.jpg');

-- ===== CATEGORIAS DE GASTRONOMIA =====
INSERT INTO categorias_gastronomia (nome, slug, descricao) VALUES
('Prato Principal', 'prato-principal', 'Pratos principais da culinária angolana.'),
('Acompanhamento', 'acompanhamento', 'Acompanhamentos tradicionais.'),
('Sobremesa', 'sobremesa', 'Doces e sobremesas típicas.'),
('Bebida', 'bebida', 'Bebidas tradicionais angolanas.');

-- ===== GASTRONOMIA (Pratos Típicos) =====
INSERT INTO gastronomia (nome, slug, categoria_id, origem, descricao, ingredientes, preparo, imagem) VALUES
('Funge com Muamba', 'funge-com-muamba', 1, 'Nacional', 'Pasta de farinha de mandioca ou milho acompanhada de muamba de galinha ou peixe. Base da alimentação angolana.', 'Farinha de mandioca, água, galinha/peixe, óleo de palma, quiabo, tomate, cebola, alho, sal', '1. Cozinhe a carne com temperos. 2. Ferva água e adicione farinha aos poucos, mexendo até formar pasta. 3. Sirva quente com a muamba.', 'assets/gastronomia/funge.jpg'),
('Calulu', 'calulu', 1, 'Litoral', 'Ensopado de peixe seco ou carne com quiabo, tomate e folhas de mandioca. Sabor único e nutritivo.', 'Peixe seco ou carne, folhas de mandioca, quiabo, tomate, cebola, alho, óleo de palma, sal, piri-piri', '1. Hidrate o peixe seco. 2. Refogue temperos, adicione peixe e folhas. 3. Cozinhe até ficar macio. Sirva com funge ou arroz.', 'assets/gastronomia/calulu.jpg'),
('Mufete', 'mufete', 1, 'Benguela', 'Peixe grelhado servido com banana-pão, batata-doce e molho de piri-piri. Prato tradicional da costa angolana.', 'Peixe fresco (robalo, corvina), banana-pão, batata-doce, mandioca, piri-piri, limão, alho, sal, azeite', '1. Tempere o peixe com limão, alho e sal. 2. Grelhe na brasa. 3. Sirva com acompanhamentos cozidos e molho de piri-piri.', 'assets/gastronomia/mufete.jpg'),
('Moamba de Galinha', 'moamba-de-galinha', 1, 'Luanda', 'Galinha cozida em molho de óleo de palma com amendoim. Prato cremoso e cheio de sabor.', 'Galinha, óleo de palma (dendê), amendoim moído, tomate, cebola, alho, piri-piri, sal', '1. Doure a galinha com temperos. 2. Adicione óleo de palma e amendoim. 3. Cozinhe até o molho engrossar. Sirva com funge.', 'assets/gastronomia/moamba.jpg'),
('Quitaba', 'quitaba', 2, 'Nacional', 'Folhas de mandioca cozidas com óleo de palma, cebola e peixe seco. Rico em nutrientes e sabor tradicional.', 'Folhas de mandioca, óleo de palma, peixe seco, cebola, alho, sal, piri-piri', '1. Pique as folhas bem finas. 2. Cozinhe com óleo de palma e temperos. 3. Adicione peixe seco. Cozinhe até ficar macio.', 'assets/gastronomia/quitaba.jpg'),
('Piri-Piri', 'piri-piri', 4, 'Nacional', 'Molho picante feito com pimenta malagueta, alho, limão e óleo. Essencial na culinária angolana.', 'Pimenta malagueta, alho, limão, vinagre, óleo, sal, ervas aromáticas', '1. Bata todos os ingredientes no liquidificador. 2. Ajuste o sal e acidez. 3. Deixe descansar 24h para apurar o sabor.', 'assets/gastronomia/piri-piri.jpg');

-- ===== EVENTOS E FESTIVAIS =====
INSERT INTO eventos (nome, slug, descricao, data_inicio, data_fim, local, provincia_id, imagem) VALUES
('Festival de Kizomba', 'festival-de-kizomba', 'Maior evento de kizomba do mundo, realizado em Luanda. Atrai dançarinos de todos os continentes.', '2026-08-01', '2026-08-05', 'Luanda', 11, 'assets/eventos/festival-kizomba.jpg'),
('Carnaval de Luanda', 'carnaval-de-luanda', 'Desfiles coloridos, música ao vivo e dança nas ruas. Celebração da cultura popular angolana.', '2026-02-17', '2026-02-21', 'Luanda', 11, 'assets/eventos/carnaval-luanda.jpg'),
('Festa de Nossa Senhora da Conceição', 'festa-nossa-senhora-conceicao', 'Festa religiosa e cultural em Cabinda, com procissões, música tradicional e gastronomia local.', '2026-12-08', '2026-12-08', 'Cabinda', 4, 'assets/eventos/festa-cabinda.jpg'),
('Feira Internacional de Luanda (FILDA)', 'filda', 'Maior feira de negócios da África Austral. Oportunidade para turismo de negócios e cultura.', '2026-08-15', '2026-09-05', 'Luanda', 11, 'assets/eventos/filda.jpg');

-- ===== GALERIA DE FOTOS =====
INSERT INTO galeria (titulo, categoria, local, descricao, imagem, likes, ativo) VALUES
('Quedas de Kalandula', 'natureza', 'Malanje', 'Uma das maiores cataratas da África, com 410m de largura e 105m de altura.', 'assets/galeria/kalandula-1.jpg', 234, 1),
('Miradouro da Lua', 'natureza', 'Luanda', 'Formações geológicas que lembram a superfície lunar, criadas pela erosão.', 'assets/galeria/lua-1.jpg', 189, 1),
('Tundavala', 'natureza', 'Huíla', 'Desfiladeiro imponente com vistas panorâmicas do planalto da Huíla.', 'assets/galeria/tundavala-1.jpg', 312, 1),
('Baía Azul', 'natureza', 'Benguela', 'Praia de águas calmas e areia dourada, ideal para famílias.', 'assets/galeria/baia-1.jpg', 156, 1),
('Deserto do Namibe', 'natureza', 'Namibe', 'O único deserto costeiro da África, com falésias dramáticas.', 'assets/galeria/namibe-1.jpg', 278, 1),
('Parque da Kissama', 'natureza', 'Luanda', 'Refúgio de elefantes, girafas e antílopes reintroduzidos.', 'assets/galeria/kissama-1.jpg', 201, 1),
('Dança Kizomba', 'cultura', 'Luanda', 'Dança romântica e sensual, símbolo da cultura angolana moderna.', 'assets/galeria/kizomba-1.jpg', 445, 1),
('Artesanato Chokwe', 'cultura', 'Lunda Norte', 'Máscaras tradicionais esculpidas em madeira pelo povo Chokwe.', 'assets/galeria/chokwe-1.jpg', 167, 1),
('Festival de Kizomba', 'cultura', 'Luanda', 'Maior evento de kizomba do mundo, atraindo dançarinos de todos os continentes.', 'assets/galeria/festival-1.jpg', 389, 1),
('Música Semba', 'cultura', 'Nacional', 'Ritmo tradicional angolano, raiz do samba brasileiro.', 'assets/galeria/semba-1.jpg', 223, 1),
('Funge com Muamba', 'gastronomia', 'Nacional', 'Prato tradicional: pasta de farinha de mandioca com muamba de galinha.', 'assets/galeria/funge-1.jpg', 334, 1),
('Mufete', 'gastronomia', 'Benguela', 'Peixe grelhado servido com banana-pão, batata-doce e piri-piri.', 'assets/galeria/mufete-1.jpg', 289, 1),
('Calulu', 'gastronomia', 'Litoral', 'Ensopado de peixe seco com quiabo, tomate e folhas de mandioca.', 'assets/galeria/calulu-1.jpg', 256, 1),
('Moamba de Ginguba', 'gastronomia', 'Luanda', 'Caranguejo ou peixe cozido em molho cremoso de amendoim.', 'assets/galeria/moamba-1.jpg', 198, 1),
('Luanda à Noite', 'cidades', 'Luanda', 'Vista noturna da capital com a Marginal iluminada.', 'assets/galeria/luanda-noite-1.jpg', 412, 1),
('Lubango', 'cidades', 'Huíla', 'Cidade serrana com arquitetura colonial e clima ameno.', 'assets/galeria/lubango-1.jpg', 178, 1),
('Namibe Centro', 'cidades', 'Namibe', 'Cidade costeira com influência do deserto e arquitetura única.', 'assets/galeria/namibe-city-1.jpg', 145, 1),
('Elefantes da Kissama', 'vida-selvagem', 'Kissama', 'Manada de elefantes no Parque Nacional da Quiçama.', 'assets/galeria/elefantes-1.jpg', 523, 1),
('Girafas no Pôr do Sol', 'vida-selvagem', 'Kissama', 'Girafas silvestres em seu habitat natural ao entardecer.', 'assets/galeria/girafas-1.jpg', 467, 1),
('Palanca Negra', 'vida-selvagem', 'Cangandala', 'Antílope endêmico de Angola, símbolo nacional de conservação.', 'assets/galeria/palanca-1.jpg', 391, 1);

-- ===== PONTOS TURÍSTICOS =====
INSERT INTO pontos_turisticos (nome, slug, provincia_id, tipo, descricao_curta, descricao_longa, imagem_principal, latitude, longitude, preco, ativo) VALUES
('Quedas de Kalandula', 'quedas-de-kalandula', 14, 'Natureza', 'Uma das maiores cataratas da África.', 'As Quedas de Kalandula, localizadas na província de Malanje, têm cerca de 410 metros de largura e 105 metros de altura. São as segundas maiores de África em volume de água. A melhor época para visitar é entre abril e setembro, após a estação chuvosa.', 'assets/Queda.jpg', -9.3333, 15.3333, 'Grátis', 1),
('Miradouro da Lua', 'miradouro-da-lua', 11, 'Natureza', 'Formações geológicas que lembram paisagens lunares.', 'O Miradouro da Lua fica a cerca de 40 km de Luanda. Suas formações erosionadas pelo vento e pela chuva criam um cenário surreal. Melhor horário: pôr do sol, quando a luz dourada realça as texturas.', 'assets/Miradouro_lua.jpg', -8.8369, 13.2343, 'Grátis', 1),
('Tundavala', 'tundavala', 10, 'Natureza', 'Desfiladeiro imponente próximo ao Lubango.', 'Tundavala é um desfiladeiro com mais de 1.000 metros de altura, oferecendo uma das vistas mais espetaculares de Angola. Localizado na Serra da Leba, é perfeito para trekking e fotografia aérea.', 'assets/Tundavala.jpg', -14.8167, 13.4833, 'Grátis', 1),
('Baía Azul', 'baia-azul', 2, 'Praia', 'Praia famosa de Benguela, águas calmas.', 'A Baía Azul é uma das praias mais tranquilas de Benguela, ideal para banhos e piqueniques. Possui infraestrutura básica: bares, estacionamento e segurança.', 'assets/baia_azul.jpg', -12.5769, 13.4047, 'Grátis', 1),
('Deserto do Namibe', 'deserto-do-namibe', 16, 'Deserto', 'O único deserto costeiro da África.', 'O Deserto do Namibe é um dos mais antigos do mundo, com mais de 80 milhões de anos. Seu encontro com o Oceano Atlântico cria paisagens únicas. Fauna adaptada: elefantes do deserto, chitas e pássaros endêmicos.', 'assets/namibe.jpg', -15.2083, 12.1528, 'Grátis', 1),
('Parque Nacional da Kissama', 'parque-kissama', 11, 'Safári', 'Refúgio de elefantes, girafas e antílopes.', 'O Parque Nacional da Kissama é resultado do projeto "Operation Noah", que reintroduziu espécies após a guerra civil. Safáris guiados partem de Luanda ou do Lubango.', 'assets/kissama.jpg', -9.6667, 13.3333, 'Grátis', 1);

-- ===== NEWSLETTER (Inscritos de exemplo) =====
INSERT INTO newsletter (email, ativo) VALUES
('exemplo1@email.com', 1),
('exemplo2@email.com', 1),
('exemplo3@email.com', 1);

-- =====================================================
-- FIM DO SCRIPT SQL
-- =====================================================