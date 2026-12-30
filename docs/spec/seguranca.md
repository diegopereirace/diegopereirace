# SPEC: Segurança e segredos

- **Status:** Vigente
- **Data:** 2026-12-30
- **ADRs:** [0004](../adr/0004-gemini-so-no-servidor.md), [0007](../adr/0007-borda-apache.md)

## Objetivo

O docroot não entrega segredo nem include, a página não é encaixável em outro site, e a chave do Gemini só atravessa o servidor.

## Segredo

| Arquivo ou variável | Regra |
| --- | --- |
| `.env`, `.env.local` | Fora do Git de publicação. Apache nega qualquer nome que comece com `.env` |
| `GEMINI_API_KEY` | Lida no PHP. Comprimento menor que 20 é descartado e logado. Ausência é logada |
| Caminho do env | `realpath` tem de ficar sob a raiz do projeto. Fora isso, o loader devolve vazio e loga |

Saída HTML de texto dinâmico passa por `htmlspecialchars` com `ENT_QUOTES` e UTF-8.

`index.php` desliga `display_errors`.

## Headers da home

Enviados pelo PHP e, com `mod_headers`, também pelo Apache:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`
- CSP: `default-src 'self'`; script da própria origem, inline e dos hosts do Analytics; estilo da própria origem e inline; fonte só da origem; imagem da origem, `data:` e `https:`; `connect-src` da origem e dos hosts do Analytics.

O Apache também zera o header `Proxy` do pedido e define `X-Permitted-Cross-Domain-Policies: none`.

## Superfície que responde

| URL | Quem pode |
| --- | --- |
| `/` | Público. HTML da home em português |
| `/index.php` | 301 para `/` |
| `/en/` | Público. HTML da versão em inglês, servido por `en.php` |
| `/en`, `/en.php` | 301 para `/en/` |
| `/generate-code.php` | Público, só POST, contrato em [geracao-de-codigo.md](geracao-de-codigo.md) |
| `/api/generate-code.php` | O mesmo script |
| `/api/health.php` | JSON com `gemini_configured` e `proxy_ready` |
| `/health-check.php` | JSON com `gemini_configured`, `key_format` (`missing`, `auth` ou `standard`), `proxy_ready`, `api_folder` |
| `/portfolio-py`, `/portfolio-py/` | 301 para o Space no Hugging Face |
| PHP sob outra pasta | 403, salvo as exceções de `/api/` e `/portfolio-py/` |
| Diretório sem índice | Sem listagem |

`key_format` não devolve a chave. Informa se ela está ausente, se o valor começa com `AQ.`, ou se tem outro formato aceito pelo loader.

Query string com `../`, padrão clássico de SQL no URL ou `<script` recebe 403 pelo rewrite.

Pedido a caminho oculto (arquivo ou pasta cujo nome começa com ponto) recebe 403, exceto `.well-known/`.

## Barreira do material privado

Baseline, plano de carreira, monitoramento e regras de assistente externo não entram no HTML, no Git rastreado nem no runtime. `specs/` permanece ignorada. A home não ganha painel desse assistente.

## Critérios de aceite

1. `GET /.env` não devolve o arquivo (403 ou equivalente do Apache).
2. `GET /includes/site-config.php` não devolve o fonte.
3. A home inclui a CSP e `X-Frame-Options: SAMEORIGIN`.
4. O JavaScript da página não contém `GEMINI_API_KEY`.
5. `POST /generate-code.php` sem chave configurada responde 503 com JSON de erro, sem stack trace.
6. `GET /health-check.php` não inclui o valor da chave.

## Fora de escopo

WAF, rate limit no proxy Gemini, autenticação de visitante. O README antigo citava `mod_evasive` e tokens CSRF de Drupal; o código vigente do portfólio não implementa isso.
