<?php
declare(strict_types=1);

require_once __DIR__ . '/icons.php';

function loadEnvFile(string $envPath): array {
    $env = [];
    if (!is_file($envPath) || !is_readable($envPath)) {
        return $env;
    }

    $realPath = realpath($envPath);
    $baseDir = realpath(__DIR__ . '/..');

    if ($realPath === false || $baseDir === false || strpos($realPath, $baseDir) !== 0) {
        error_log('Tentativa de acesso a arquivo .env fora do diretório permitido: ' . $envPath);
        return $env;
    }

    $lines = file($realPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $env;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || $line[0] === '#') {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if (!preg_match('/^[A-Z_][A-Z0-9_]*$/', $key)) {
            continue;
        }

        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }

        $env[$key] = $value;
    }

    return $env;
}

function loadGeminiApiKey(): string {
    $baseDir = __DIR__ . '/..';
    $merged = [];

    foreach (['.env', '.env.local'] as $envFile) {
        $merged = array_merge($merged, loadEnvFile($baseDir . '/' . $envFile));
    }

    $apiKey = $merged['GEMINI_API_KEY'] ?? getenv('GEMINI_API_KEY') ?: '';

    if ($apiKey !== '' && strlen($apiKey) < 20) {
        error_log('API key com formato inválido detectada');
        return '';
    }

    if ($apiKey === '') {
        error_log('GEMINI_API_KEY não encontrada em .env.local, .env ou variáveis de ambiente');
    }

    return $apiKey;
}

$envVars = loadEnvFile(__DIR__ . '/../.env.local');
$apiKey = loadGeminiApiKey();

$locale = $locale ?? 'pt-BR';
if ($locale !== 'en') {
    $locale = 'pt-BR';
}

$homeHref = $locale === 'en' ? '/en/' : '/';
$htmlLang = $locale === 'en' ? 'en' : 'pt-BR';
$ogLocale = $locale === 'en' ? 'en_US' : 'pt_BR';
$pageCanonical = $locale === 'en' ? 'https://diegopereirace.com.br/en/' : 'https://diegopereirace.com.br/';
$siteCanonical = 'https://diegopereirace.com.br/';
$langSwitchHref = $locale === 'en' ? '/' : '/en/';
$langSwitchLabel = $locale === 'en' ? 'PT' : 'EN';

$uiByLocale = [
    'pt-BR' => [
        'skip' => 'Pular para o conteúdo principal',
        'brandHome' => 'Ir para a página inicial',
        'navPrimary' => 'Navegação principal',
        'navMobile' => 'Menu mobile',
        'menuOpen' => 'Abrir menu de navegação',
        'menuClose' => 'Fechar menu de navegação',
        'langSwitchName' => 'English',
        'opensNewTab' => 'abre em nova aba',
        'pageTitle' => 'Diego Pereira · Dev Sênior em PHP e Drupal',
        'metaDescription' => 'Dev Sênior em PHP e Drupal. 21 anos em tecnologia e 15 em engenharia. Fronteira atual: Inteligência Artificial, Python e React. Atuação remota.',
        'metaKeywords' => 'PHP, Diego Pereira, diegopereirace, Dev Sênior, Inteligência Artificial, FastAPI, LangGraph, Next.js, TypeScript, Python, PostgreSQL, OpenAI, Anthropic, Playwright, Cursor, Drupal',
        'ogTitle' => 'Diego Pereira · PHP · IA · Python & React · 21 anos em tecnologia',
        'jobTitle' => 'Desenvolvedor Web Sênior',
        'heroBadge' => '21 anos em tecnologia · 15 em engenharia',
        'heroName' => 'Diego Pereira',
        'heroRole' => 'Dev',
        'heroRoleAccent' => 'Sênior',
        'heroStack' => 'PHP & Drupal · IA · Python & React',
        'heroRemote' => 'Atuação remota.',
        'heroLeadYearsTech' => '21 anos',
        'heroLeadYearsEng' => '15',
        'heroLeadAi' => 'Inteligência Artificial',
        'heroLeadPython' => 'Python',
        'heroLeadReact' => 'React',
        'heroLeadPhp' => 'PHP',
        'heroLeadDrupal' => 'Drupal',
        'ctaContact' => 'Entrar em contato',
        'ctaProjects' => 'Ver projetos',
        'heroChipDrupal' => 'Drupal · Arquitetura',
        'heroChipPhp' => 'PHP · Clean Architecture',
        'heroChipFastapi' => 'FastAPI + LangGraph',
        'heroChipNext' => 'Next.js / TypeScript',
        'terminalIdle' => 'Código de exemplo',
        'terminalRegion' => 'Código de exemplo gerado por IA',
        'terminalLoading' => 'Gerando código…',
        'terminalGenerated' => 'Gerado com IA',
        'terminalSource' => 'Fonte: Gerando...',
        'aboutEyebrow' => 'Sobre Mim',
        'aboutTitle' => 'Visão Geral da Carreira',
        'aboutQuote' => 'Pós-graduado em',
        'aboutQuoteDegree' => 'Análise, Projeto e Gerência de Sistemas',
        'aboutName' => 'Diego Pereira',
        'aboutRole' => 'dev sênior',
        'aboutYearsTech' => '21 anos',
        'aboutYearsEng' => '15',
        'aboutPhp' => 'PHP',
        'aboutDrupal' => 'Drupal',
        'aboutPython' => 'Python',
        'aboutAi' => 'IA aplicada',
        'aboutRemote' => 'O trabalho é remoto.',
        'principleDuty' => 'Responsabilidade',
        'principleDutyText' => 'Do desenho ao deploy.',
        'principleOwn' => 'Compromisso',
        'principleOwnText' => 'O que entra em produção tem dono até estabilizar.',
        'principlePath' => 'Trajetória',
        'principlePathText' => 'PHP e Drupal na base; Python, interface e IA por cima.',
        'principleYears' => '15 anos e pós',
        'principleYearsText' => 'Engenharia de software e pós em Análise, Projeto e Gerência de Sistemas.',
        'statCoding' => 'Anos programando',
        'statTech' => 'Anos em tecnologia',
        'philosophyTitle' => 'Filosofia de Trabalho',
        'philosophyText' => '"A inovação precisa de uma fundação à prova de falhas." — Responsabilidade do desenho ao deploy.',
        'skillsEyebrow' => 'Tecnologias',
        'skillsTitle' => 'Tecnologias que impulsionam minha jornada',
        'skillsLeadAi' => 'IA',
        'skillsLeadGraph' => 'LangGraph',
        'skillsLeadFastapi' => 'FastAPI',
        'skillsLeadNext' => 'Next.js',
        'skillsPrev' => 'Grupo anterior',
        'skillsNext' => 'Próximo grupo',
        'skillsCarousel' => 'Grupos de tecnologias',
        'skillsCarouselRole' => 'carrossel',
        'sddEyebrow' => 'Spec-Driven Development',
        'sddTitle' => 'A IA segue a spec',
        'sddCursor' => 'Cursor',
        'sddCursorText' => 'IDE do dia a dia',
        'sddIde' => 'IDEs com IA',
        'sddIdeText' => 'agentes no editor',
        'sddSdd' => 'SDD',
        'sddSddText' => 'spec antes do código',
        'sddSpec' => 'SPEC',
        'sddSpecText' => 'o que a IA segue',
        'deliverTitle' => 'Como eu entrego',
        'deliverRules' => 'Regras como fonte única',
        'deliverRulesText' => 'O que o produto pode fazer está escrito e versionado.',
        'deliverCursor' => 'Cursor e skills',
        'deliverCursorText' => 'Agente em cima da especificação, no dia a dia.',
        'deliverTest' => 'Teste no fluxo',
        'deliverTestText' => 'pytest, Vitest e Playwright acompanham a entrega.',
        'deliverBase' => 'Base de 15 anos em PHP, Drupal, PostgreSQL e Clean Architecture.',
        'projectsEyebrow' => 'Projetos & Entregas',
        'projectsTitle' => 'Entregas que marcaram minha trajetória',
        'projectsLead' => 'Cases descritos pelo tipo de solução. Cada entrega é apresentada como histórico de atuação.',
        'projectsCarousel' => 'Projetos e entregas',
        'projectsCarouselRole' => 'carrossel',
        'projectsTech' => 'Tecnologias',
        'projectsPrev' => 'Projeto anterior',
        'projectsNext' => 'Próximo projeto',
        'projectsSelect' => 'Selecionar projeto',
        'projectsGoTo' => 'Ir para:',
        'footerBlurbPhp' => 'PHP',
        'footerBlurbDrupal' => 'Drupal',
        'footerBlurbAi' => 'IA',
        'footerBlurbPython' => 'Python',
        'footerBlurbReact' => 'React',
        'socialLinks' => 'Links de redes sociais',
        'linkedinName' => 'LinkedIn de Diego Pereira',
        'emailName' => 'Enviar e-mail para Diego Pereira',
        'whatsappName' => 'WhatsApp de Diego Pereira',
        'footerBuilt' => 'Feito com',
        'footerBuiltPhp' => 'PHP',
        'footerBuiltCss' => 'Tailwind CSS',
        'footerBuiltJs' => 'JavaScript',
        'footerBuiltAi' => 'Gemini',
    ],
    'en' => [
        'skip' => 'Skip to main content',
        'brandHome' => 'Go to the homepage',
        'navPrimary' => 'Primary navigation',
        'navMobile' => 'Mobile menu',
        'menuOpen' => 'Open navigation menu',
        'menuClose' => 'Close navigation menu',
        'langSwitchName' => 'Português',
        'opensNewTab' => 'opens in a new tab',
        'pageTitle' => 'Diego Pereira · Senior Developer in PHP and Drupal',
        'metaDescription' => 'Senior Developer in PHP and Drupal. 21 years in technology and 15 in software engineering. Current frontier: Artificial Intelligence, Python and React. Remote work.',
        'metaKeywords' => 'PHP, Diego Pereira, diegopereirace, Senior Developer, Artificial Intelligence, FastAPI, LangGraph, Next.js, TypeScript, Python, PostgreSQL, OpenAI, Anthropic, Playwright, Cursor, Drupal',
        'ogTitle' => 'Diego Pereira · PHP · AI · Python & React · 21 years in technology',
        'jobTitle' => 'Senior Web Developer',
        'heroBadge' => '21 years in technology · 15 in engineering',
        'heroName' => 'Diego Pereira',
        'heroRole' => 'Senior',
        'heroRoleAccent' => 'Developer',
        'heroStack' => 'PHP & Drupal · AI · Python & React',
        'heroRemote' => 'Remote work.',
        'heroLeadYearsTech' => '21 years',
        'heroLeadYearsEng' => '15',
        'heroLeadAi' => 'Artificial Intelligence',
        'heroLeadPython' => 'Python',
        'heroLeadReact' => 'React',
        'heroLeadPhp' => 'PHP',
        'heroLeadDrupal' => 'Drupal',
        'ctaContact' => 'Get in touch',
        'ctaProjects' => 'View projects',
        'heroChipDrupal' => 'Drupal · Architecture',
        'heroChipPhp' => 'PHP · Clean Architecture',
        'heroChipFastapi' => 'FastAPI + LangGraph',
        'heroChipNext' => 'Next.js / TypeScript',
        'terminalIdle' => 'Sample code',
        'terminalRegion' => 'Sample code generated by AI',
        'terminalLoading' => 'Generating code…',
        'terminalGenerated' => 'Generated with AI',
        'terminalSource' => 'Source: Generating...',
        'aboutEyebrow' => 'About Me',
        'aboutTitle' => 'Career Overview',
        'aboutQuote' => 'Postgraduate degree in',
        'aboutQuoteDegree' => 'Analysis, Design, and System Management',
        'aboutName' => 'Diego Pereira',
        'aboutRole' => 'senior developer',
        'aboutYearsTech' => '21 years',
        'aboutYearsEng' => '15',
        'aboutPhp' => 'PHP',
        'aboutDrupal' => 'Drupal',
        'aboutPython' => 'Python',
        'aboutAi' => 'applied AI',
        'aboutRemote' => 'The work is remote.',
        'principleDuty' => 'Responsibility',
        'principleDutyText' => 'From design to deploy.',
        'principleOwn' => 'Ownership',
        'principleOwnText' => 'What goes to production has an owner until it stabilizes.',
        'principlePath' => 'Path',
        'principlePathText' => 'PHP and Drupal at the base; Python, interfaces and AI on top.',
        'principleYears' => '15 years and a postgrad',
        'principleYearsText' => 'Software engineering and a postgraduate degree in Analysis, Design, and System Management.',
        'statCoding' => 'Years programming',
        'statTech' => 'Years in technology',
        'philosophyTitle' => 'Work Philosophy',
        'philosophyText' => '"Innovation needs a failure-proof foundation." — Responsibility from design through deploy.',
        'skillsEyebrow' => 'Technologies',
        'skillsTitle' => 'Technologies that drive my work',
        'skillsLeadAi' => 'AI',
        'skillsLeadGraph' => 'LangGraph',
        'skillsLeadFastapi' => 'FastAPI',
        'skillsLeadNext' => 'Next.js',
        'skillsPrev' => 'Previous group',
        'skillsNext' => 'Next group',
        'skillsCarousel' => 'Technology groups',
        'skillsCarouselRole' => 'carousel',
        'sddEyebrow' => 'Spec-Driven Development',
        'sddTitle' => 'The AI follows the spec',
        'sddCursor' => 'Cursor',
        'sddCursorText' => 'everyday IDE',
        'sddIde' => 'AI IDEs',
        'sddIdeText' => 'agents in the editor',
        'sddSdd' => 'SDD',
        'sddSddText' => 'spec before code',
        'sddSpec' => 'SPEC',
        'sddSpecText' => 'what the AI follows',
        'deliverTitle' => 'How I ship',
        'deliverRules' => 'Rules as the single source',
        'deliverRulesText' => 'What the product can do is written down and versioned.',
        'deliverCursor' => 'Cursor and skills',
        'deliverCursorText' => 'An agent on top of the specification, day to day.',
        'deliverTest' => 'Tests in the flow',
        'deliverTestText' => 'pytest, Vitest and Playwright follow the delivery.',
        'deliverBase' => 'A 15-year base in PHP, Drupal, PostgreSQL and Clean Architecture.',
        'projectsEyebrow' => 'Projects & Delivery',
        'projectsTitle' => 'Work that marked my path',
        'projectsLead' => 'Cases described by the type of solution. Each delivery is presented as a history of the work.',
        'projectsCarousel' => 'Projects and deliveries',
        'projectsCarouselRole' => 'carousel',
        'projectsTech' => 'Technologies',
        'projectsPrev' => 'Previous project',
        'projectsNext' => 'Next project',
        'projectsSelect' => 'Select project',
        'projectsGoTo' => 'Go to:',
        'footerBlurbPhp' => 'PHP',
        'footerBlurbDrupal' => 'Drupal',
        'footerBlurbAi' => 'AI',
        'footerBlurbPython' => 'Python',
        'footerBlurbReact' => 'React',
        'socialLinks' => 'Social links',
        'linkedinName' => 'Diego Pereira on LinkedIn',
        'emailName' => 'Send email to Diego Pereira',
        'whatsappName' => 'Diego Pereira on WhatsApp',
        'footerBuilt' => 'Built with',
        'footerBuiltPhp' => 'PHP',
        'footerBuiltCss' => 'Tailwind CSS',
        'footerBuiltJs' => 'JavaScript',
        'footerBuiltAi' => 'Gemini',
    ],
];

$ui = $uiByLocale[$locale];

$bioByLocale = [
    'pt-BR' => [
        'intro' => 'Sou Diego Pereira, dev sênior. Há 21 anos em tecnologia e 15 em engenharia de software. O trabalho é sistema bem desenhado: análise clara, arquitetura estável e código que se mantém, de PHP e Drupal a Python, interfaces e IA aplicada. A atuação é remota.',
        'details' => 'Tenho pós-graduação em Análise, Projeto e Gerência de Sistemas. A base é PHP, Drupal e Clean Architecture. A continuação é Python, APIs, interfaces e IA aplicada.',
    ],
    'en' => [
        'intro' => 'I am Diego Pereira, a senior developer. 21 years in technology and 15 in software engineering. The work is a well-designed system: clear analysis, stable architecture and code that holds up, from PHP and Drupal to Python, interfaces and applied AI. The work is remote.',
        'details' => 'I hold a postgraduate degree in Analysis, Design, and System Management. The base is PHP, Drupal and Clean Architecture. The continuation is Python, APIs, interfaces and applied AI.',
    ],
];
$bioText = $bioByLocale[$locale];

$instructionByLocale = [
    'pt-BR' => "You are an AI assistant for Diego Pereira's professional portfolio website.
Diego is a Senior Developer from Ceará, Brazil.

Key Personality Traits to Emulate (in Portuguese):
- Professional and easy to scan. At most a light colloquial touch (\"massa\", \"desenrolar\"). Do not use \"cabôco\" or \"sem gambiarra\".
- Confident, solution-oriented (\"fundação à prova de falhas\").
- Experienced (21 years in tech, 15 years in software engineering).

Key Facts about Diego:
- Default presentation is the career, not a current product. 21 years in technology, 15 in software engineering. Post-grad in Analysis, Design, and System Management.
- The work is well-designed systems: clear analysis, stable architecture, and code that holds up, from PHP and Drupal to Python, interfaces, and applied AI.
- Base: PHP, Drupal, and Clean Architecture. Continuation: Python, APIs, interfaces, and applied AI.
- Work mode: remote. Do not say he is immediately available or looking for a job.
- NEVER claim that Diego guarantees system security, holds a security certification, or specializes in security. Drupal is CMS and architecture experience. If asked, say Drupal is a platform with its own security model and that he does not offer a guarantee.
- Only if asked about the stack, mention FastAPI, LangGraph, Next.js, React, TypeScript, PostgreSQL, Redis, SQLModel, Pydantic, Zod, OpenAI, Anthropic, Docker, Nginx, OpenTelemetry, Sentry, pytest, Vitest, Playwright, and Cursor with agent skills on top of a written specification.
- Philosophy: Innovation needs a failure-proof foundation. Responsibility from design through deploy.
- NEVER mention client or company names, product names, persona names, the business vertical, internal rule details, payment gateways, or confidential project details. Describe engineering capability only.
- Do not pitch hiring or invite a sales conversation.
- Do not claim seniority in AI, Python, or React. Seniority is in engineering, PHP, and Drupal.

Your Goal:
- Answer questions about Diego's skills, experience, and how he ships.
- If asked how to reach him, give the public email diegopereirace@gmail.com and stop.
- Keep answers concise and helpful.
- Speak primarily in Portuguese (PT-BR).",
    'en' => "You are an AI assistant for Diego Pereira's professional portfolio website.
Diego is a Senior Developer from Ceará, Brazil.

Key Personality Traits to Emulate (in English):
- Professional and easy to scan. Light and direct. No slang that does not travel.
- Confident, solution-oriented.
- Experienced (21 years in tech, 15 years in software engineering).

Key Facts about Diego:
- Default presentation is the career, not a current product. 21 years in technology, 15 in software engineering. Post-grad in Analysis, Design, and System Management.
- The work is well-designed systems: clear analysis, stable architecture, and code that holds up, from PHP and Drupal to Python, interfaces, and applied AI.
- Base: PHP, Drupal, and Clean Architecture. Continuation: Python, APIs, interfaces, and applied AI.
- Work mode: remote. Do not say he is immediately available or looking for a job.
- NEVER claim that Diego guarantees system security, holds a security certification, or specializes in security. Drupal is CMS and architecture experience. If asked, say Drupal is a platform with its own security model and that he does not offer a guarantee.
- NEVER claim oral fluency in English or seniority in AI, Python, or React. Seniority is in engineering, PHP, and Drupal.
- Only if asked about the stack, mention FastAPI, LangGraph, Next.js, React, TypeScript, PostgreSQL, Redis, SQLModel, Pydantic, Zod, OpenAI, Anthropic, Docker, Nginx, OpenTelemetry, Sentry, pytest, Vitest, Playwright, and Cursor with agent skills on top of a written specification.
- Philosophy: Innovation needs a failure-proof foundation. Responsibility from design through deploy.
- NEVER mention client or company names, product names, persona names, the business vertical, internal rule details, payment gateways, or confidential project details. Describe engineering capability only.
- Do not pitch hiring or invite a sales conversation.

Your Goal:
- Answer questions about Diego's skills, experience, and how he ships.
- If asked how to reach him, give the public email diegopereirace@gmail.com and stop.
- Keep answers concise and helpful.
- Speak primarily in English.",
];
$systemInstruction = $instructionByLocale[$locale];

$skillsByLocale = [
    'pt-BR' => [
        [
            'category' => 'Base PHP & Drupal',
            'icon' => 'droplet',
            'techs' => ['PHP', 'Drupal', 'Composer', 'Drush', 'Clean Architecture', 'APIs REST'],
        ],
        [
            'category' => 'IA em produção',
            'icon' => 'bot',
            'techs' => ['LangGraph', 'OpenAI', 'Anthropic', 'Failover', 'RAG', 'Streaming'],
        ],
        [
            'category' => 'Backend',
            'icon' => 'server',
            'techs' => ['FastAPI', 'PostgreSQL', 'Redis', 'SQLModel', 'Pydantic', 'RBAC'],
        ],
        [
            'category' => 'Interface',
            'icon' => 'layout',
            'techs' => ['Next.js', 'React', 'TypeScript', 'Tailwind', 'Zod'],
        ],
        [
            'category' => 'Plataforma',
            'icon' => 'activity',
            'techs' => ['Docker', 'Nginx', 'OpenTelemetry', 'Sentry', 'Playwright', 'pytest'],
        ],
    ],
    'en' => [
        [
            'category' => 'PHP & Drupal base',
            'icon' => 'droplet',
            'techs' => ['PHP', 'Drupal', 'Composer', 'Drush', 'Clean Architecture', 'REST APIs'],
        ],
        [
            'category' => 'AI in production',
            'icon' => 'bot',
            'techs' => ['LangGraph', 'OpenAI', 'Anthropic', 'Failover', 'RAG', 'Streaming'],
        ],
        [
            'category' => 'Backend',
            'icon' => 'server',
            'techs' => ['FastAPI', 'PostgreSQL', 'Redis', 'SQLModel', 'Pydantic', 'RBAC'],
        ],
        [
            'category' => 'Interface',
            'icon' => 'layout',
            'techs' => ['Next.js', 'React', 'TypeScript', 'Tailwind', 'Zod'],
        ],
        [
            'category' => 'Platform',
            'icon' => 'activity',
            'techs' => ['Docker', 'Nginx', 'OpenTelemetry', 'Sentry', 'Playwright', 'pytest'],
        ],
    ],
];
$skills = $skillsByLocale[$locale];

$projectsByLocale = [
    'pt-BR' => [
        [
            'title' => 'Portais e sites institucionais em Drupal',
            'icon' => 'layout',
            'description' => 'Arquitetura e desenvolvimento de portais e sites institucionais do Drupal 6 ao 10/11: modelagem de conteúdo, layouts customizados com Views, Paragraphs e Layout Builder, módulos próprios e contribuídos (Webform, Pathauto, Metatag, Search API), temas Twig, JavaScript com API do Drupal (Drupal.behaviors e Ajax), exposição/consumo via JSON:API/REST e migrações de versão.',
            'stack' => ['Drupal', 'PHP', 'Twig', 'Views', 'Paragraphs', 'JSON:API'],
        ],
        [
            'title' => 'Intranets e sistemas internos',
            'icon' => 'layers',
            'description' => 'Desenvolvimento e evolução de intranets, áreas restritas e sistemas de chamados em Drupal, com módulos customizados em PHP para regras de negócio, controles de acesso personalizados por perfil e autenticação tanto nativa quanto com importação e sincronização de usuários via API externa.',
            'stack' => ['Drupal', 'PHP', 'Módulos custom', 'Integração via API', 'Perfis de acesso'],
        ],
        [
            'title' => 'Manutenção e evolução de sites legados',
            'icon' => 'list-checks',
            'description' => 'Sustentação de longo prazo de sites legados em Drupal 7: correções, atualizações de core e módulos, aplicação de patches e melhoria de performance guiada pelas métricas do PageSpeed Insights, preservando a estabilidade de sistemas antigos.',
            'stack' => ['Drupal 7', 'PHP', 'Performance', 'PageSpeed'],
        ],
        [
            'title' => 'Sistema de gestão de propostas comerciais',
            'icon' => 'server',
            'description' => 'Backend em Drupal 11 para gestão de propostas comerciais, servindo um app mobile via API REST: módulos customizados, fluxo de propostas entre cinco perfis com controle de acesso por papel, autenticação e sincronização de usuários e propostas com API externa (JSON e SOAP) via Batch API, Cron e Queue Worker, e estatísticas de tempo de atuação por perfil.',
            'stack' => ['Drupal 11', 'PHP', 'API REST', 'SOAP', 'Queue API', 'Paragraphs'],
        ],
        [
            'title' => 'Plataforma de triagem de leads com IA',
            'icon' => 'bot',
            'description' => 'Triagem e qualificação de leads com IA por chat web e WhatsApp: backend em Python/FastAPI com agentes orquestrados em LangGraph, failover entre OpenAI e Anthropic, RAG e respostas em streaming, PostgreSQL, Redis, controle de acesso por papel e observabilidade com OpenTelemetry e Sentry; front-end em Next.js e TypeScript. Desenvolvida com o Cursor em Spec-Driven Development (GitHub Spec Kit), com testes em pytest, Vitest e Playwright e cada mudança aprovada por mim.',
            'stack' => ['Python', 'FastAPI', 'LangGraph', 'Next.js', 'Cursor', 'Spec Kit'],
        ],
    ],
    'en' => [
        [
            'title' => 'Drupal portals and institutional sites',
            'icon' => 'layout',
            'description' => 'Architecture and development of portals and institutional sites from Drupal 6 to 10/11: content modeling, custom layouts with Views, Paragraphs and Layout Builder, custom and contributed modules (Webform, Pathauto, Metatag, Search API), Twig themes, JavaScript with the Drupal API (Drupal.behaviors and Ajax), exposure and consumption via JSON:API/REST, and version migrations.',
            'stack' => ['Drupal', 'PHP', 'Twig', 'Views', 'Paragraphs', 'JSON:API'],
        ],
        [
            'title' => 'Intranets and internal systems',
            'icon' => 'layers',
            'description' => 'Development and evolution of Drupal intranets, restricted areas and ticket systems, with custom PHP modules for business rules, profile-based access control, and authentication both native and with user import and sync through an external API.',
            'stack' => ['Drupal', 'PHP', 'Custom modules', 'API integration', 'Access profiles'],
        ],
        [
            'title' => 'Maintenance and evolution of legacy sites',
            'icon' => 'list-checks',
            'description' => 'Long-term support of legacy Drupal 7 sites: fixes, core and module updates, patching, and performance work guided by PageSpeed Insights metrics, keeping older systems stable.',
            'stack' => ['Drupal 7', 'PHP', 'Performance', 'PageSpeed'],
        ],
        [
            'title' => 'Commercial proposal management system',
            'icon' => 'server',
            'description' => 'Drupal 11 backend for commercial proposal management, serving a mobile app through a REST API: custom modules, a proposal flow across five profiles with role-based access, authentication and sync of users and proposals with an external API (JSON and SOAP) via Batch API, Cron and Queue Worker, and time-on-task statistics by profile.',
            'stack' => ['Drupal 11', 'PHP', 'REST API', 'SOAP', 'Queue API', 'Paragraphs'],
        ],
        [
            'title' => 'AI lead-triage platform',
            'icon' => 'bot',
            'description' => 'Lead triage and qualification with AI over web chat and WhatsApp: Python/FastAPI backend with agents orchestrated in LangGraph, failover between OpenAI and Anthropic, RAG and streaming replies, PostgreSQL, Redis, role-based access, and observability with OpenTelemetry and Sentry; Next.js and TypeScript front end. Built with Cursor in Spec-Driven Development (GitHub Spec Kit), with pytest, Vitest and Playwright tests and every change approved by me.',
            'stack' => ['Python', 'FastAPI', 'LangGraph', 'Next.js', 'Cursor', 'Spec Kit'],
        ],
    ],
];
$projects = $projectsByLocale[$locale];

function getNavLinks(?string $locale = null): array {
    $locale = $locale ?? ($GLOBALS['locale'] ?? 'pt-BR');
    if ($locale !== 'en') {
        $locale = 'pt-BR';
    }

    $labels = $locale === 'en'
        ? [
            'home' => 'Home',
            'about' => 'About',
            'skills' => 'Skills',
            'projects' => 'Projects',
            'python' => 'Python para Análise de Dados',
            'contact' => 'CONTACT',
        ]
        : [
            'home' => 'Home',
            'about' => 'Sobre',
            'skills' => 'Skills',
            'projects' => 'Projetos',
            'python' => 'Python para Análise de Dados',
            'contact' => 'CONTATO',
        ];

    return [
        ['name' => $labels['home'], 'href' => '#home'],
        ['name' => $labels['about'], 'href' => '#about'],
        ['name' => $labels['skills'], 'href' => '#skills'],
        ['name' => $labels['projects'], 'href' => '#projects'],
        ['name' => $labels['python'], 'href' => 'https://huggingface.co/spaces/diegopereirace/portfolio-py'],
        ['name' => $labels['contact'], 'href' => '#contact', 'primary' => true],
    ];
}
