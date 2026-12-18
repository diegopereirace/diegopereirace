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
        'description' => 'Portais, sites institucionais e páginas de conteúdo em Drupal, do Drupal 7 ao 10/11, com módulos como Paragraphs e Webform, temas customizados e migrações de versão.',
        'stack' => ['Drupal', 'PHP', 'Paragraphs', 'Webform', 'Twig']
    ],
    [
        'title' => 'Intranets e sistemas internos',
        'icon' => 'layers',
        'description' => 'Áreas restritas, sistemas de chamados e fluxos internos com controle por perfil de usuário, desenvolvidos e evoluídos em Drupal.',
        'stack' => ['Drupal', 'PHP', 'Perfis de acesso']
    ],
    [
        'title' => 'Manutenção e evolução de sites legados',
        'icon' => 'list-checks',
        'description' => 'Sustentação de longo prazo de sites em Drupal 7: correções, atualizações, patches e ambientes em Docker.',
        'stack' => ['Drupal 7', 'PHP', 'Docker']
    ],
    [
        'title' => 'Dashboard com API',
        'icon' => 'server',
        'description' => 'Backend em Python/Django com API e BFF, e front-end de dashboard em TypeScript com Vite, TanStack e Tailwind CSS.',
        'stack' => ['Python', 'Django', 'TypeScript', 'Vite', 'TanStack']
    ],
    [
        'title' => 'Qualificação de leads com IA e WhatsApp',
        'icon' => 'bot',
        'description' => 'Sistema de qualificação de leads com IA integrado ao WhatsApp, com documentação OpenAPI, testes com Playwright, Docker e CI/CD.',
        'stack' => ['IA', 'WhatsApp', 'OpenAPI', 'Playwright', 'Docker']
    ],
    [
        'title' => 'App mobile híbrido com API em Drupal',
        'icon' => 'code-2',
        'description' => 'Aplicativo híbrido em Ionic/Cordova consumindo uma API construída em Drupal.',
        'stack' => ['Ionic', 'Cordova', 'Drupal']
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
