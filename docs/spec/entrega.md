# SPEC: Entrega, cache e SEO

- **Status:** Vigente
- **Data:** 2026-12-30
- **ADRs:** [0003](../adr/0003-ui-sem-cdn-de-runtime.md), [0005](../adr/0005-trabalho-adiado-no-cliente.md), [0006](../adr/0006-pwa-com-cache-versionado.md), [0013](../adr/0013-service-worker-na-raiz.md)

## Objetivo

A home chega com CSS, fonte e logo locais, cache longo nos assets e HTML sempre revalidado na rede quando o service worker está ativo.

## CSS e fonte

- Comando: `npm run build:css` (Tailwind 4.3.5, entrada `assets/css/input.css`, saída minificada `assets/css/app.css`).
- As duas homes carregam `/assets/css/app.css?v=51`.
- Preload de `assets/fonts/fraunces.woff2` e `assets/fonts/source-sans-3.woff2`.
- JetBrains Mono usa `font-display: optional`. Fraunces e Source Sans 3 usam `swap`.
- Paleta dourada em `:root` (`--gold-main` `#E5B85B` e variantes). O tema do Tailwind, em `assets/css/input.css`, estende `gold` e `slate.950`.

Classe usada no PHP e ausente do `app.css` não aparece até o próximo build. O conteúdo do Tailwind inclui `index.php`, `en.php`, `includes/**/*.php`, `main.js` e `code-generator.js`.

## Imagens

Logo do header: AVIF, depois WebP, depois PNG, com largura e altura 40. Favicon: AVIF e PNG em `/assets/imgs/favicon.*`. Os dois usam `?v=2`. Preview de compartilhamento: `og.jpg` em `/` e `og-en.jpg` em `/en/`. MIME `image/webp` e `image/avif` estão no `.htaccess`. Scripts `convert-images.ps1` e `convert-images.sh` geram os derivados.

## Cache HTTP

Quando `mod_expires` e `mod_headers` estão ativos:

| Tipo | Vida |
| --- | --- |
| Imagem e fonte | 1 ano, `immutable` no `Cache-Control` de imagem, svg, ícone e fonte |
| CSS e JS | 1 mês (`Cache-Control`) / expires de 1 mês |
| PHP | expires desligado |

`mod_deflate` comprime HTML, CSS, JS, JSON e SVG quando o módulo existe.

A query `?v=` é o invalidação manual junto com `CACHE_VERSION` do service worker. Os dois hoje apontam a mesma geração de `main.js` e `app.css` (`main.js?v=38`, `code-generator.js?v=31`, `app.css?v=51`, cache `diego-pereira-v1.0.64`).

## Service worker

Registro só em HTTPS, `localhost`, `127.0.0.1`, host contendo `.ddev.site` ou `.local`, e só depois do gatilho adiado. O arquivo é `/sw.js`, com escopo `/`. Registro antigo de `/assets/js/sw.js` é desfeito antes desse registro. Pedido a `/assets/js/sw.js` responde 404.

Precache: logos PNG, WebP e AVIF, `main.js?v=38`, `code-generator.js?v=31`, `app.css?v=51`, Fraunces e Source Sans 3. HTML de `/en/` não entra no precache. Instalação usa `skipWaiting`. Ativação apaga caches `portfolio-*` antigos e faz `clients.claim()`.

Mesma origem e só GET: estático em cache first; `.html`, `.php` e `/api/` em network first; o restante stale while revalidate. Outra origem e qualquer método que não seja GET não são interceptados.

`manifest.json`: nome curto `DiegoPereira{dev}`, `start_url` `/`, `display` `standalone`, `lang` `pt-BR`.

## SEO

- Canonical do site: `https://diegopereirace.com.br/`. Canonical de `/en/`: `https://diegopereirace.com.br/en/`. HTTP e `www` do domínio de produção redirecionam 301 para o host canônico. Host local não entra nesse redirect.
- Pedido a `/index.php` redireciona 301 para `/`. Pedido a `/en` ou `/en.php` redireciona 301 para `/en/`. A marca no header e no rodapé aponta para a home do locale.
- URL que não é arquivo nem diretório responde 404. A home não é fallback.
- `/portfolio-py/` redireciona 301 para o Space no Hugging Face. `/portfolio-py` pode ganhar a barra e então seguir o mesmo destino.
- `robots.txt` permite `/`, bloqueia includes, dados, git, `node_modules`, `.env` e `*.md`, e cita o sitemap.
- `sitemap.xml` lista `https://diegopereirace.com.br/` e `https://diegopereirace.com.br/en/`.
- Analytics: gtag `G-V8Q40NWWTR`, carregado no mesmo gatilho adiado. A CSP autoriza `googletagmanager.com` e os hosts de coleta do Analytics.

## Critérios de aceite

1. A home referencia `app.css` e não um script de Tailwind em CDN.
2. As três famílias de fonte resolvem para arquivos em `/assets/fonts/`.
3. Resposta de CSS e JS traz cache de um mês quando o Apache aplica `mod_headers`.
4. Resposta PHP da home não herda o expires de asset.
5. Com o worker ativo, um refresh online de `/` busca a rede antes de servir HTML cacheado.
6. `robots.txt` e `sitemap.xml` respondem 200 e o sitemap cita `/` e `/en/`.
7. Pedido HTTP ou `www` em `diegopereirace.com.br` responde 301 para `https://diegopereirace.com.br/` com o mesmo caminho.
8. Pedido a `/index.php` responde 301 para `/`.
9. Pedido a um caminho inexistente, como `/pagina-que-nao-existe` ou `/projeto.php`, responde 404.

## Fora de escopo

Nota de PageSpeed como requisito. O README antigo citava pontuações; elas não são contrato deste repositório.
