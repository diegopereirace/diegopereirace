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

$pageTitle = 'DiegoPereira{dev}';
$metaDescription = 'Dev Sênior em Inteligência Artificial, Python e React. 21 anos em tecnologia e 15 em engenharia, com base em PHP e Drupal para alta segurança.';
$metaKeywords = 'Dev Sênior, Inteligência Artificial, FastAPI, LangGraph, Next.js, TypeScript, Python, PostgreSQL, OpenAI, Anthropic, Playwright, Cursor, PHP, Drupal';
$canonicalUrl = 'https://diegopereirace.com.br/';
$ogTitle = 'DiegoPereira{dev} · IA · Python & React · 21 anos em tecnologia';
$ogDescription = $metaDescription;
?>
<!DOCTYPE html>
<html lang="pt-BR">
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
    <link rel="icon" type="image/avif" href="/assets/imgs/favicon.avif"/>
    <link rel="icon" type="image/png" href="/assets/imgs/favicon.png"/>
    <link rel="apple-touch-icon" href="/assets/imgs/favicon.png"/>
    <link rel="manifest" href="/manifest.json"/>

    <!-- Open Graph para preview no WhatsApp e redes sociais -->
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="DiegoPereira{dev}" />
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta property="og:image" content="https://diegopereirace.com.br/assets/imgs/logo-header.avif" />
    <meta property="og:image:type" content="image/avif" />

    <!-- Twitter Cards (compatibilidade extra) -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" />
    <meta name="twitter:image" content="https://diegopereirace.com.br/assets/imgs/logo-header.avif" />

    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></title>
    
    <link rel="preload" href="assets/fonts/space-grotesk.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        body { 
            font-family: 'Outfit', sans-serif; 
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.02em;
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
            background: #10b981;
            color: white;
            border-radius: 0.5rem;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        /* Animações modernas */
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .animate-slide-in-right {
            animation: slideInRight 0.7s ease-out forwards;
            opacity: 0;
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .animate-gradient {
            background: linear-gradient(90deg, #10b981, #06b6d4, #8b5cf6, #10b981);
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
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(16, 185, 129, 0.2);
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
            background: #34d399;
            transform: scaleX(0);
            transform-origin: left center;
            animation: heroUnderline 0.6s ease-out 0.45s forwards;
        }
        @keyframes heroUnderline {
            to { transform: scaleX(1); }
        }

        .hero-orb {
            animation: heroDrift 18s ease-in-out infinite;
        }
        .hero-orb-alt {
            animation-delay: -9s;
        }
        @keyframes heroDrift {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(12px, -16px); }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-fade-in-up,
            .animate-fade-in,
            .animate-slide-in-right,
            .animate-gradient,
            .hero-orb {
                animation: none;
                opacity: 1;
                transform: none;
            }
            .hero-underline::after {
                animation: none;
                transform: scaleX(1);
            }
        }
    </style>
    
    <!-- Google Analytics (carregado de forma assíncrona) -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-V8Q40NWWTR');
        
        // Carregar GA de forma não bloqueante
        window.addEventListener('load', function() {
            var script = document.createElement('script');
            script.src = 'https://www.googletagmanager.com/gtag/js?id=G-V8Q40NWWTR';
            script.async = true;
            document.head.appendChild(script);
        });
    </script>
    
    <script>
        // Dados PHP sanitizados para JavaScript
        window.PHP_DATA = {
            SYSTEM_INSTRUCTION: <?php echo json_encode($systemInstruction, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR); ?>
        };
        
        // Prevenir acesso direto via console
        Object.freeze(window.PHP_DATA);
    </script>
</head>
<body class="bg-slate-950 text-slate-200 overflow-x-hidden selection:bg-emerald-500/30 selection:text-emerald-200">
    <!-- Skip to main content para acessibilidade -->
    <a href="#main-content" class="sr-only">Pular para o conteúdo principal</a>
    
    <?php include 'includes/header.php'; ?>
    
    <main id="main-content" role="main">
        <?php include 'includes/hero.php'; ?>
        <?php include 'includes/about.php'; ?>
        <?php include 'includes/skills.php'; ?>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js" defer></script>
    <script src="assets/js/code-generator.js?v=11" defer></script>
</body>
</html>