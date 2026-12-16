# ADR-0003: UI sem CDN de CSS, fonte ou ícone

- **Status:** Aceito
- **Data:** 2026-12-14
- **Atualização:** 2026-12-16 — o build local passou de Tailwind 3 para 4.3.5. O tema saiu de `tailwind.config.js` e foi para `@theme` em `assets/css/input.css`.

## Contexto

A política de conteúdo (`Content-Security-Policy`) limita script, estilo e fonte a `'self'`, com exceção explícita do Google Analytics. Um Tailwind por CDN, uma folha do Google Fonts ou um script de ícones quebraria essa política ou exigiria abrir o CSP.

## Decisão

- Tailwind 4.3.5 compila `assets/css/input.css` para `assets/css/app.css` (`npm run build:css`). O tema (`gold`, `slate.950`, fontes) vive em `@theme` nessa folha. A página referencia o CSS gerado, com query `?v=` para cache.
- Fraunces, Source Sans 3 e JetBrains Mono são arquivos `.woff2` em `assets/fonts/`, declarados com `@font-face` no CSS de entrada.
- Ícones são SVG do Lucide embutidos em `includes/icons.php` (`icon()`), com comentário de licença ISC. Não há request de ícone em runtime.
- A logo do header usa `<picture>` com AVIF, WebP e PNG.

## Consequências

- Classe Tailwind nova só aparece no site depois do build. Editar só o PHP não gera CSS.
- O CSP permanece fechado para fontes e estilos de terceiros.
- O conjunto de ícones é finito: nome ausente em `icon()` renderiza um SVG vazio.

## Evidência

- `package.json` script `build:css` com Tailwind 4.3.5.
- `assets/css/input.css` declara o tema, as três famílias e os caminhos `@source`.
- CSP em `index.php` e no `.htaccess`: `style-src 'self' 'unsafe-inline'`, `font-src 'self'`.
