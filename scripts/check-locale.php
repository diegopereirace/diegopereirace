<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$fail = static function (string $message): void {
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
};

$render = static function (string $script) use ($root, $fail): string {
    $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . DIRECTORY_SEPARATOR . $script);
    $html = shell_exec($cmd);
    if (!is_string($html) || $html === '') {
        $fail('render vazio: ' . $script);
    }
    return $html;
};

$pt = $render('index.php');
$en = $render('en.php');

if (!str_contains($pt, 'lang="pt-BR"') || !str_contains($pt, 'CONTATO') || !str_contains($pt, 'Código de exemplo')) {
    $fail('home pt-BR sem lang, CONTATO ou chrome inicial');
}
if (!str_contains($pt, 'Python para Análise de Dados')) {
    $fail('home pt-BR sem rótulo do Space Python');
}
if (str_contains($pt, 'Atuação remota') || str_contains($pt, 'O trabalho é remoto')) {
    $fail('home pt-BR declara modo de trabalho');
}
if (!str_contains($pt, 'rel="shortlink" href="https://diegopereirace.com.br/"')) {
    $fail('shortlink da home pt-BR');
}
if (!str_contains($pt, 'og:image" content="https://diegopereirace.com.br/assets/imgs/og.jpg"')) {
    $fail('og:image da home pt-BR');
}

if (!str_contains($en, 'lang="en"') || !str_contains($en, 'CONTACT') || !str_contains($en, 'Sample code')) {
    $fail('home en sem lang, CONTACT ou chrome inicial');
}
if (!str_contains($en, 'Python for Data Analysis') || str_contains($en, 'Python para Análise de Dados')) {
    $fail('home en sem rótulo traduzido do Space Python');
}
if (str_contains($en, 'Remote work') || str_contains($en, 'The work is remote')) {
    $fail('home en declara modo de trabalho');
}
if (!str_contains($en, 'rel="canonical" href="https://diegopereirace.com.br/en/"')) {
    $fail('canonical de /en/');
}
if (!str_contains($en, 'rel="shortlink" href="https://diegopereirace.com.br/en/"')) {
    $fail('shortlink de /en/');
}
if (!str_contains($en, 'og:image" content="https://diegopereirace.com.br/assets/imgs/og-en.jpg"')) {
    $fail('og:image de /en/');
}
if (!is_file($root . '/assets/imgs/og-en.jpg')) {
    $fail('arquivo og-en.jpg ausente');
}

$htaccess = (string) file_get_contents($root . '/.htaccess');
foreach (['RewriteRule ^en$ /en/ [R=301,L]', 'RewriteRule ^en\\.php$ /en/ [R=301,L]', 'RewriteRule ^en/$ en.php [L]'] as $rule) {
    if (!str_contains($htaccess, $rule)) {
        $fail('rewrite ausente: ' . $rule);
    }
}

$base = getenv('LOCALE_CHECK_BASE') ?: 'http://diegopereirace.ddev.site';
$ctx = stream_context_create(['http' => ['follow_location' => 0, 'ignore_errors' => true, 'timeout' => 3]]);
$probe = @file_get_contents($base . '/en/', false, $ctx);
if ($probe !== false) {
    $status = static function (string $url) use ($ctx): array {
        $headers = @get_headers($url, true, $ctx);
        if ($headers === false) {
            return [0, ''];
        }
        $line = is_array($headers[0] ?? null) ? (string) $headers[0][0] : (string) ($headers[0] ?? '');
        preg_match('/\s(\d{3})\s/', $line, $m);
        $location = $headers['Location'] ?? '';
        if (is_array($location)) {
            $location = (string) end($location);
        }
        return [(int) ($m[1] ?? 0), (string) $location];
    };

    [$codeEn, $locEn] = $status($base . '/en');
    [$codePhp, $locPhp] = $status($base . '/en.php');
    [$codeSlash] = $status($base . '/en/');
    if ($codeEn !== 301 || !str_ends_with(rtrim($locEn, '/'), '/en')) {
        $fail('/en não redireciona 301 para /en/');
    }
    if ($codePhp !== 301 || !str_ends_with(rtrim($locPhp, '/'), '/en')) {
        $fail('/en.php não redireciona 301 para /en/');
    }
    if ($codeSlash !== 200) {
        $fail('/en/ não responde 200');
    }
}

echo "ok\n";
