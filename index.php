<?php
// Configurações de segurança do PHP
declare(strict_types=1);

// Prevenir informações sensíveis em erros
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

// Headers de segurança
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://www.googletagmanager.com https://www.google-analytics.com; style-src 'self' 'unsafe-inline'; font-src 'self'; img-src 'self' data: https:; connect-src 'self' https://www.google-analytics.com https://region1.google-analytics.com https://region1.analytics.google.com;");

require __DIR__ . '/includes/site-config.php';

$navLinks = getNavLinks('home');

$pageTitle = 'Diego Pereira · Dev Sênior em PHP e Drupal';
$metaDescription = 'Dev Sênior em PHP e Drupal. 21 anos em tecnologia e 15 em engenharia. Fronteira atual: Inteligência Artificial, Python e React.';
$metaKeywords = 'PHP, Diego Pereira, diegopereirace, Dev Sênior, Inteligência Artificial, FastAPI, LangGraph, Next.js, TypeScript, Python, PostgreSQL, OpenAI, Anthropic, Playwright, Cursor, Drupal';
$canonicalUrl = 'https://diegopereirace.com.br/';
$ogTitle = 'Diego Pereira · PHP · IA · Python & React · 21 anos em tecnologia';
$ogDescription = $metaDescription;
$ogImage = 'https://diegopereirace.com.br/assets/imgs/og.jpg';
$personId = $canonicalUrl . '#person';
$siteJsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Person',
            '@id' => $personId,
            'name' => 'Diego Pereira',
            'alternateName' => ['DiegoPereira{dev}', 'diegopereirace'],
            'jobTitle' => 'Desenvolvedor Web Sênior',
            'url' => $canonicalUrl,
            'email' => 'mailto:diegopereirace@gmail.com',
            'sameAs' => [
                'https://linkedin.com/in/diegopereirace',
                'https://github.com/diegopereirace',
                'https://www.drupal.org/u/diegops',
                'https://huggingface.co/diegopereirace',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $canonicalUrl . '#website',
            'name' => 'Diego Pereira',
            'url' => $canonicalUrl,
            'publisher' => ['@id' => $personId],
            'about' => ['@id' => $personId],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR" class="bg-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"/>
    <meta name="keywords" content="<?php echo htmlspecialchars($metaKeywords, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"/>
    <meta name="author" content="Diego Pereira"/>
    <meta name="theme-color" content="#0f172a"/>
    <meta name="color-scheme" content="dark">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"/>
    <link rel="shortlink" href="https://diegopereirace.com.br/"/>

    <!-- Ícones do site -->
    <link rel="icon" type="image/avif" href="/assets/imgs/favicon.avif?v=2"/>
    <link rel="icon" type="image/png" href="/assets/imgs/favicon.png?v=2"/>
    <link rel="apple-touch-icon" href="/assets/imgs/favicon.png?v=2"/>
    <link rel="manifest" href="/manifest.json"/>

    <!-- Open Graph para preview no WhatsApp e redes sociais -->
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="DiegoPereira{dev}" />
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="DiegoPereira{dev}" />

    <!-- Twitter Cards (compatibilidade extra) -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />

    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></title>
    <script type="application/ld+json"><?php echo json_encode($siteJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>
    
    <link rel="preload" href="assets/fonts/fraunces.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/source-sans-3.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/app.css?v=27">
    <style>
        :root {
            --accent-green: #34d399;
            --accent-green-hover: #6ee7b7;
        }
        .text-accent-green { color: var(--accent-green); }
        a.text-accent-green:hover,
        a.text-accent-green:focus-visible { color: var(--accent-green-hover); }
        .btn-accent-green {
            background-color: var(--accent-green);
            color: #0f172a;
        }
        .btn-accent-green:hover { background-color: var(--accent-green-hover); }
        #home { isolation: isolate; }
        .hero-glow { background: var(--gold-main); }
        .hero-stain {
            --stain-x: 18vw;
            --stain-y: 8rem;
            position: absolute;
            left: 0;
            top: 0;
            z-index: -1;
            width: 36rem;
            height: 36rem;
            border-radius: 9999px;
            background: radial-gradient(circle, color-mix(in srgb, var(--gold-main) 48%, transparent) 0%, color-mix(in srgb, var(--gold-main) 16%, transparent) 42%, transparent 82%);
            filter: blur(72px);
            pointer-events: none;
            transform: translate3d(var(--stain-x), var(--stain-y), 0) translate(-50%, -50%);
        }
        html {
            background-color: var(--color-slate-800);
            color-scheme: dark;
        }
        body { 
            font-family: 'Source Sans 3', sans-serif; 
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.02em;
        }
        .brand-name {
            font-family: 'Source Sans 3', sans-serif;
        }
        .font-mono { 
            font-family: 'JetBrains Mono', monospace; 
        }
        
        /* Skip link para acessibilidade */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }
        
        .sr-only:focus {
            position: fixed;
            width: auto;
            height: auto;
            padding: 1rem 1.5rem;
            margin: 1rem;
            overflow: visible;
            clip: auto;
            white-space: normal;
            z-index: 9999;
            background: var(--gold-main);
            color: #0f172a;
            border-radius: 0.5rem;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        /* Animações modernas */
        .animate-fade-in-up {
            animation: fadeInUp 0.45s ease-out both;
        }
        @keyframes fadeInUp {
            from { transform: translateY(12px); }
            to { transform: none; }
        }
        
        .mobile-menu-panel {
            animation: mobileMenuFade 0.18s ease-out;
        }
        #mobile-menu a:focus-visible,
        #mobile-menu button:focus-visible,
        #mobile-menu-btn:focus-visible {
            outline: 2px solid var(--gold-main);
            outline-offset: 4px;
        }
        @keyframes mobileMenuFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .animate-fade-in {
            animation: fadeIn 0.45s ease-out both;
        }
        @keyframes fadeIn {
            from { transform: translateY(8px); }
            to { transform: none; }
        }
        
        .animate-slide-in-right {
            animation: slideInRight 0.45s ease-out both;
        }
        @keyframes slideInRight {
            from { transform: translateX(16px); }
            to { transform: none; }
        }

        @media (max-width: 1023px) {
            .hero-glow { display: none; }
            #code-display {
                min-height: 220px;
                max-height: 320px;
            }
        }
        
        .animate-gradient {
            background: linear-gradient(90deg, var(--gold-light), var(--gold-main), var(--gold-dark), var(--gold-light));
            background-size: 300% 300%;
            animation: gradientShift 8s ease infinite;
        }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            .hover-lift:hover {
                transform: translateY(-4px);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
            }
        }
        .hover-lift:focus-visible {
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }

        .hero-underline {
            position: relative;
            display: inline-block;
        }
        .hero-underline::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0.06em;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--gold-light), var(--gold-main), var(--gold-dark));
            transform: scaleX(0);
            transform-origin: left center;
            animation: heroUnderline 0.6s ease-out 0.45s forwards;
        }
        @keyframes heroUnderline {
            to { transform: scaleX(1); }
        }

        .code-load {
            flex-direction: column;
            justify-content: center;
            gap: 0.85rem;
            padding: 1.75rem 1.5rem;
            background: #0f172a;
        }
        .code-load-lines {
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
        }
        .code-load-lines span {
            display: block;
            height: 0.7rem;
            border-radius: 0.25rem;
            background: linear-gradient(90deg, #1e293b 0%, #334155 35%, rgba(229, 184, 91, 0.55) 50%, #334155 65%, #1e293b 100%);
            background-size: 220% 100%;
            animation: codeLoadShimmer 1.35s ease-in-out infinite;
        }
        .code-load-lines span:nth-child(1) { width: 46%; }
        .code-load-lines span:nth-child(2) { width: 72%; margin-left: 1.15rem; animation-delay: 0.12s; }
        .code-load-lines span:nth-child(3) { width: 58%; margin-left: 1.15rem; animation-delay: 0.24s; }
        .code-load-lines span:nth-child(4) { width: 84%; animation-delay: 0.36s; }
        .code-load-lines span:nth-child(5) { width: 34%; margin-left: 1.15rem; animation-delay: 0.48s; }
        .code-load-label {
            margin-top: 0.65rem;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.75rem;
            color: #94a3b8;
        }
        @keyframes codeLoadShimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-fade-in-up,
            .animate-fade-in,
            .animate-slide-in-right,
            .animate-gradient {
                animation: none;
                transform: none;
            }
            .hero-underline::after {
                animation: none;
                transform: scaleX(1);
            }
            .hover-lift:hover,
            .hover-lift:focus-visible {
                transform: none;
            }
            .code-load-lines span {
                animation: none;
                background: #334155;
            }
        }
    </style>
    
</head>
<body class="bg-slate-950 text-slate-200 overflow-x-hidden selection:bg-gold-main/30 selection:text-gold-light">
    <!-- Skip to main content para acessibilidade -->
    <a href="#main-content" class="sr-only">Pular para o conteúdo principal</a>
    
    <?php include 'includes/header.php'; ?>
    
    <main id="main-content" role="main">
        <?php include 'includes/hero.php'; ?>
        <?php include 'includes/about.php'; ?>
        <?php include 'includes/skills.php'; ?>
        <?php include 'includes/projects.php'; ?>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/code-generator.js?v=29" defer></script>
    <script src="assets/js/main.js?v=31" defer></script>
</body>
</html>