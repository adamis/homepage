-- Schema do banco homepage para adamis.com.br
-- Execute este script no MySQL local e na Hostinger
--
-- Formatação de texto no banco:
-- • Parágrafos: use linha em branco (2 quebras) para separar
-- • Listas (responsabilidades): uma linha por item

-- Tabela de projetos do portfólio
CREATE TABLE IF NOT EXISTS projetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    imagem VARCHAR(500),
    link_demo VARCHAR(500),
    link_github VARCHAR(500),
    tecnologias VARCHAR(255),
    ordem INT DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de sistemas/portais hospedados
CREATE TABLE IF NOT EXISTS sistemas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255),
    url VARCHAR(500) NOT NULL,
    icone VARCHAR(100) DEFAULT 'fa-link',
    cor VARCHAR(7) DEFAULT '#6366f1',
    ordem INT DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de contatos/mensagens
CREATE TABLE IF NOT EXISTS contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    assunto VARCHAR(255),
    mensagem TEXT NOT NULL,
    lido TINYINT(1) DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir sistemas de exemplo
INSERT INTO sistemas (nome, descricao, url, icone, cor, ordem) VALUES
('OSEasy', 'Sistema de Ordem de Serviços', 'https://oseasy.com.br', 'fa-boxes-stacked', '#6366f1', 1)
;

-- ========== CURRÍCULO ==========
-- Perfil/dados pessoais (uma linha)
CREATE TABLE IF NOT EXISTS curriculo_perfil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone1 VARCHAR(50),
    telefone2 VARCHAR(50),
    email VARCHAR(255),
    linkedin_url VARCHAR(500),
    site_url VARCHAR(500),
    github_url VARCHAR(500),
    cidade VARCHAR(100),
    estado VARCHAR(50),
    disponibilidade VARCHAR(255),
    objetivo TEXT,
    resumo TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Experiências profissionais
CREATE TABLE IF NOT EXISTS curriculo_experiencia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa VARCHAR(255) NOT NULL,
    periodo_inicio VARCHAR(50),
    periodo_fim VARCHAR(50),
    cargo VARCHAR(255),
    tecnologias TEXT,
    responsabilidades TEXT,
    ordem INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Formação acadêmica
CREATE TABLE IF NOT EXISTS curriculo_formacao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso VARCHAR(255) NOT NULL,
    instituicao VARCHAR(255),
    ano VARCHAR(50),
    ordem INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Certificações e capacitações
CREATE TABLE IF NOT EXISTS curriculo_certificacao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(500) NOT NULL,
    detalhes VARCHAR(255),
    ordem INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Competências técnicas (categoria + itens)
CREATE TABLE IF NOT EXISTS curriculo_competencia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(255) NOT NULL,
    itens TEXT NOT NULL,
    ordem INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Idiomas
CREATE TABLE IF NOT EXISTS curriculo_idioma (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idioma VARCHAR(100) NOT NULL,
    nivel VARCHAR(100),
    ordem INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados iniciais do currículo (Adamis Starling)
-- Use \n para quebra de linha e \n\n para separar parágrafos
INSERT INTO curriculo_perfil (nome, telefone1, telefone2, email, linkedin_url, site_url, github_url, cidade, estado, disponibilidade, objetivo, resumo) VALUES
('Adamis Starling da Rocha', '(34) 98816-0585', '(34) 99190-8469', 'adamisstarling@gmail.com',
 'https://www.linkedin.com/in/adamis-starling', 'https://adamis.com.br', 'https://github.com/adamis',
 'Uberaba', 'MG', 'Disponível para trabalho remoto ou viagens para cidades próximas',
 'Atuar como Desenvolvedor Java Sênior ou Tech Lead em projetos desafiadores, com foco em arquitetura backend e boas práticas de desenvolvimento, preferencialmente em ambientes com uso de nuvem (AWS).',
 'Sou Desenvolvedor Java Sênior com mais de 10 anos de experiência em desenvolvimento backend e fullstack. Atuei como Tech Lead nos últimos anos, liderando projetos de missão crítica em ambientes corporativos com Java, Spring Boot, JSF, Angular e Oracle.

Tenho sólida experiência em projetos com foco em performance, monitoramento (Splunk, Dynatrace), cloud (Red Hat OpenShift) e metodologias ágeis. Estou atualmente focado em obter a certificação AWS Cloud Practitioner para expandir minha atuação em ambientes cloud-native.');

-- Responsabilidades: cada item em uma linha (use \n ou quebra real no SQL)
INSERT INTO curriculo_experiencia (empresa, periodo_inicio, periodo_fim, cargo, tecnologias, responsabilidades, ordem) VALUES
('Fiserv', '2021', '2025', 'Tech Lead Java',
 'Java EE / JSF Primefaces – 4 anos, Spring Boot – 4 anos, Oracle Database – 4 anos, Wildfly – 4 anos, Red Hat OpenShift – 2 anos, Splunk, Dynatrace, Jira – 4 anos, Git/Gitlab – 4 anos, EJB – 4 anos, JPA – 4 anos, Teste Unitários com JUnit e Mockito – 4 anos',
 'Liderança técnica de equipe em projetos Java corporativos com foco em performance e alta disponibilidade
Implantação de pipelines CI/CD e integração com ferramentas de monitoramento
Mentoria de desenvolvedores e revisão de código focada em boas práticas e qualidade
Adoção rigorosa de boas práticas de desenvolvimento e uso constante de design patterns
Aplicação de JPA e EJB em projetos de grande porte com foco em escalabilidade e manutenibilidade', 1),
('CODIUB – Companhia de Desenvolvimento de Uberaba', '2011', '2021', 'Desenvolvedor Fullstack',
 'Java – 9 anos, JSF com Primefaces – 8 anos, Oracle e MySQL – 8 anos, JavaScript – 4 anos, Angular 8+ – 2 anos, Spring Boot – 2 anos, Java Android – 2 anos, Flex – 2 anos, JPA – 2 anos, GWT – 1 ano, PHP – 1 ano, Sybase/Anywhere – 2 anos',
 'Desenvolvimento e manutenção de sistemas internos e externos para órgãos públicos
Criação de interfaces ricas em JSF e Angular para portais de serviços
Integração com sistemas legados e modernização gradual das aplicações
Otimização de consultas e desempenho de sistemas em banco Oracle', 2);

INSERT INTO curriculo_formacao (curso, instituicao, ano, ordem) VALUES
('Engenharia de Computação Informática', 'UNIUBE', NULL, 1),
('Pós-graduação em Gestão em Tecnologia da Informação', 'FAVENI', NULL, 2);

INSERT INTO curriculo_certificacao (nome, detalhes, ordem) VALUES
('Curso de Certificação Amazon AWS Cloud Practitioner', 'Udemy', 1),
('AWS Academy Cloud Foundations', 'FIAP', 2),
('Microsserviços Java com Spring Boot e Spring Cloud', '9h', 3),
('API RESTful Avançada com Spring Boot e Java 8', '5h', 4),
('Java Básico e Orientação a Objetos', '40h', 5),
('Lei Geral de Proteção de Dados', 'ENAP – 10h', 6),
('Eventos GDG (Uberaba/Uberlândia): Microserviços, NodeJS, Android, Segurança', '7h', 7);

INSERT INTO curriculo_competencia (categoria, itens, ordem) VALUES
('Linguagens', 'Java, JavaScript, TypeScript, PHP', 1),
('Frameworks', 'Spring Boot, JSF (Primefaces), Angular, GWT, Flex, EJB', 2),
('Mobile', 'Android (Java)', 3),
('Bancos de Dados', 'Oracle, MySQL, MongoDB, PostgreSQL, SQLite, Sybase', 4),
('DevOps', 'Git/Gitlab, Wildfly, OpenShift, Splunk, Dynatrace', 5),
('Cloud', 'Estudo e preparação AWS', 6),
('Outros', 'JPA (Java Persistence API), REST, Jira, Linux, Redes com AD', 7);

INSERT INTO curriculo_idioma (idioma, nivel, ordem) VALUES
('Inglês', 'Técnico (leitura de documentação)', 1);
