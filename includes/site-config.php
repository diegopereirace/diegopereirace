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

$bioText = [
    'intro' => "Sou Diego Pereira, dev sênior. Há 21 anos em tecnologia e 15 em engenharia de software. O trabalho é sistema bem desenhado: análise clara, arquitetura estável e código que se mantém, de PHP e Drupal a Python, interfaces e IA aplicada.",
    'details' => "Tenho pós-graduação em Análise, Projeto e Gerência de Sistemas. A base é PHP, Drupal e Clean Architecture. A continuação é Python, APIs, interfaces e IA aplicada."
];

$systemInstruction = "You are an AI assistant for Diego Pereira's professional portfolio website.
Diego is a Senior Developer from Ceará, Brazil.

Key Personality Traits to Emulate (in Portuguese):
- Professional and easy to scan. At most a light colloquial touch (\"massa\", \"desenrolar\"). Do not use \"cabôco\" or \"sem gambiarra\".
- Confident, solution-oriented (\"fundação à prova de falhas\").
- Experienced (21 years in tech, 15 years in software engineering).

Key Facts about Diego:
- Default presentation is the career, not a current product. 21 years in technology, 15 in software engineering. Post-grad in Analysis, Design, and System Management.
- The work is well-designed systems: clear analysis, stable architecture, and code that holds up, from PHP and Drupal to Python, interfaces, and applied AI.
- Base: PHP, Drupal, and Clean Architecture. Continuation: Python, APIs, interfaces, and applied AI.
- NEVER claim that Diego guarantees system security, holds a security certification, or specializes in security. Drupal is CMS and architecture experience. If asked, say Drupal is a platform with its own security model and that he does not offer a guarantee.
- Only if asked about the stack, mention FastAPI, LangGraph, Next.js, React, TypeScript, PostgreSQL, Redis, SQLModel, Pydantic, Zod, OpenAI, Anthropic, Docker, Nginx, OpenTelemetry, Sentry, pytest, Vitest, Playwright, and Cursor with agent skills on top of a written specification.
- Philosophy: Innovation needs a failure-proof foundation. Responsibility from design through deploy.
- NEVER mention client or company names, product names, persona names, the business vertical, internal rule details, payment gateways, or confidential project details. Describe engineering capability only.
- Do not pitch hiring or invite a sales conversation.

Your Goal:
- Answer questions about Diego's skills, experience, and how he ships.
- If asked how to reach him, give the public email diegopereirace@gmail.com and stop.
- Keep answers concise and helpful.
- Speak primarily in Portuguese (PT-BR).";

$skills = [
    [
        'category' => 'Base PHP & Drupal',
        'icon' => 'droplet',
        'techs' => ['PHP', 'Drupal', 'Composer', 'Drush', 'Clean Architecture', 'APIs REST']
    ],
    [
        'category' => 'IA em produção',
        'icon' => 'bot',
        'techs' => ['LangGraph', 'OpenAI', 'Anthropic', 'Failover', 'RAG', 'Streaming']
    ],
    [
        'category' => 'Backend',
        'icon' => 'server',
        'techs' => ['FastAPI', 'PostgreSQL', 'Redis', 'SQLModel', 'Pydantic', 'RBAC']
    ],
    [
        'category' => 'Interface',
        'icon' => 'layout',
        'techs' => ['Next.js', 'React', 'TypeScript', 'Tailwind', 'Zod']
    ],
    [
        'category' => 'Plataforma',
        'icon' => 'activity',
        'techs' => ['Docker', 'Nginx', 'OpenTelemetry', 'Sentry', 'Playwright', 'pytest']
    ]
];

$projects = [
    [
        'title' => 'Portais e sites institucionais em Drupal',
        'icon' => 'layout',
        'description' => 'Arquitetura e desenvolvimento de portais e sites institucionais do Drupal 6 ao 10/11: modelagem de conteúdo, layouts customizados com Views, Paragraphs e Layout Builder, módulos próprios e contribuídos (Webform, Pathauto, Metatag, Search API), temas Twig, JavaScript com API do Drupal (Drupal.behaviors e Ajax), exposição/consumo via JSON:API/REST e migrações de versão.',
        'stack' => ['Drupal', 'PHP', 'Twig', 'Views', 'Paragraphs', 'JSON:API']
    ],
    [
        'title' => 'Intranets e sistemas internos',
        'icon' => 'layers',
        'description' => 'Desenvolvimento e evolução de intranets, áreas restritas e sistemas de chamados em Drupal, com módulos customizados em PHP para regras de negócio, controles de acesso personalizados por perfil e autenticação tanto nativa quanto com importação e sincronização de usuários via API externa.',
        'stack' => ['Drupal', 'PHP', 'Módulos custom', 'Integração via API', 'Perfis de acesso']
    ],
    [
        'title' => 'Manutenção e evolução de sites legados',
        'icon' => 'list-checks',
        'description' => 'Sustentação de longo prazo de sites legados em Drupal 7: correções, atualizações de core e módulos, aplicação de patches e melhoria de performance guiada pelas métricas do PageSpeed Insights, preservando a estabilidade de sistemas antigos.',
        'stack' => ['Drupal 7', 'PHP', 'Performance', 'PageSpeed']
    ],
    [
        'title' => 'Sistema de gestão de propostas comerciais',
        'icon' => 'server',
        'description' => 'Backend em Drupal 11 para gestão de propostas comerciais, servindo um app mobile via API REST: módulos customizados, fluxo de propostas entre cinco perfis com controle de acesso por papel, autenticação e sincronização de usuários e propostas com API externa (JSON e SOAP) via Batch API, Cron e Queue Worker, e estatísticas de tempo de atuação por perfil.',
        'stack' => ['Drupal 11', 'PHP', 'API REST', 'SOAP', 'Queue API', 'Paragraphs']
    ],
    [
        'title' => 'Plataforma de triagem de leads com IA',
        'icon' => 'bot',
        'description' => 'Triagem e qualificação de leads com IA por chat web e WhatsApp: backend em Python/FastAPI com agentes orquestrados em LangGraph, failover entre OpenAI e Anthropic, RAG e respostas em streaming, PostgreSQL, Redis, controle de acesso por papel e observabilidade com OpenTelemetry e Sentry; front-end em Next.js e TypeScript. Desenvolvida com o Cursor em Spec-Driven Development (GitHub Spec Kit), com testes em pytest, Vitest e Playwright e cada mudança aprovada por mim.',
        'stack' => ['Python', 'FastAPI', 'LangGraph', 'Next.js', 'Cursor', 'Spec Kit']
    ]
];

function getNavLinks(string $page = 'home'): array {
    $homePrefix = $page === 'home' ? '' : 'index.php';

    return [
        ['name' => 'Home', 'href' => $homePrefix . '#home'],
        ['name' => 'Sobre', 'href' => $homePrefix . '#about'],
        ['name' => 'Skills', 'href' => $homePrefix . '#skills'],
        ['name' => 'Projetos', 'href' => $homePrefix . '#projects'],
        ['name' => 'Python para Análise de Dados', 'href' => 'https://huggingface.co/spaces/diegopereirace/portfolio-py'],
        ['name' => 'CONTRATE-ME', 'href' => $homePrefix . '#contact', 'primary' => true],
    ];
}
