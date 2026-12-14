# ADR-0004: A chave Gemini não sai do servidor

- **Status:** Aceito
- **Data:** 2026-12-14

## Contexto

O terminal do hero pede um trecho de código a um modelo Gemini. A chave não pode ir no JavaScript: o repositório é público o bastante para o browser, e o CSP não autoriza o browser a falar com `generativelanguage.googleapis.com`.

## Decisão

O browser envia `POST /generate-code.php` com `prompt` e `model`. O PHP lê `GEMINI_API_KEY` de `.env.local`, `.env` ou do ambiente, recusa chave com menos de 20 caracteres e chama a API do Google com o header `x-goog-api-key`. A lista de modelos é fechada no servidor.

`.env` não é servido. `loadEnvFile()` só aceita caminho cujo `realpath` está dentro da raiz do projeto.

## Consequências

- Sem chave, o endpoint responde 503 e o cliente usa código local de reserva.
- O modelo pedido pelo browser só passa se estiver na allowlist.
- Prompt vazio ou maior que 8000 caracteres recebe 400.
- Diagnósticos (`health-check.php`, `api/health.php`) informam se a chave está configurada. `health-check.php` também informa uma classe de formato. Ver [SPEC de segurança](../spec/seguranca.md).

## Evidência

- `loadGeminiApiKey()` e `loadEnvFile()` em `includes/site-config.php`.
- `generate-code.php` e o wrapper `api/generate-code.php`.
- `callGeminiAPI()` em `assets/js/code-generator.js` chama só `/generate-code.php`.
- `<FilesMatch "^\.env">` no `.htaccess`.
