# ADR-0010: Agentes leem `llms.txt` e `ard.json`, com 404 se o arquivo sumir

- **Status:** Aceito
- **Data:** 2026-12-14

## Contexto

Crawlers de assistente e o Lighthouse pedem um resumo estável do site. Se o arquivo não existir e o rewrite mandar tudo para `index.php`, a URL responde 200 com HTML. O auditor reprova `llms.txt` e `ard.json`.

## Decisão

- `llms.txt` na raiz é o resumo em Markdown: perfil, site, LinkedIn, e-mail.
- `.well-known/ard.json` (specVersion 0.91) aponta esse Markdown como documento representativo, com consultas de exemplo.
- O rewrite, se o arquivo não existir no disco, responde 404 para essas duas URLs e não cai na home.
- `robots.txt` libera a raiz, esconde `includes/`, `.ddev/`, `.git/`, `node_modules/`, `.env` e `*.md`, e aponta o sitemap.

## Consequências

- O resumo para agente é curto de propósito. Detalhe de engenharia fica nas SPECs, que o `robots.txt` pede para não indexar (`*.md`).
- Apagar `llms.txt` produz 404, não uma home disfarçada.
- O sitemap lista a home canônica `/` e a versão em inglês `/en/`. A entrada de descoberta continua `llms.txt`.

## Evidência

- `llms.txt`, `.well-known/ard.json`, `robots.txt`, `sitemap.xml`.
- Regras `llms.txt` e `.well-known/ard.json` no `.htaccess`.
