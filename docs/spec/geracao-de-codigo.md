# SPEC: Terminal do hero e geração de código

- **Status:** Vigente
- **Data:** 2026-12-14
- **ADRs:** [0004](../adr/0004-gemini-so-no-servidor.md), [0005](../adr/0005-trabalho-adiado-no-cliente.md), [0011](../adr/0011-terminal-sem-snippet-fixo.md)

## Objetivo

O hero mostra um cartão no formato de terminal. A primeira pintura é a animação de carregamento. O código só entra quando a IA responde ou quando entra o fallback local.

## Antes do script

`includes/hero.php` não renderiza snippet. A região começa com `aria-busy="true"` e `aria-live="polite"`. A animação (barras com brilho e o texto “Gerando código…”) e a marca “Fonte: Gerando...” já estão visíveis. O nome no chrome começa como `Código de exemplo`. `prefers-reduced-motion: reduce` deixa as barras paradas.

## Quando a geração começa

`main.js` injeta `assets/js/code-generator.js` no primeiro pointerdown, keydown, scroll acima de 40px, ou aos 15 segundos. O gerador então sorteia `php`, `python` ou `typescript`, troca o nome no chrome para `Exemplo em PHP`, `Exemplo em Python` ou `Exemplo em TypeScript`, e chama o proxy.

A animação sai quando entra o texto da IA, o fallback ou a mensagem de erro.

Se `sessionStorage` tiver `diego_code_gen_quota_until` no futuro, não chama a rede e troca a animação pelo código local de reserva.

## Contrato HTTP

`POST /generate-code.php` e `POST /api/generate-code.php` executam o mesmo script.

Pedido JSON:

| Campo | Regra |
| --- | --- |
| `prompt` | String obrigatória, 1 a 8000 caracteres |
| `model` | Um de `models/gemini-2.5-flash`, `models/gemini-1.5-pro`, `models/gemini-1.5-flash`. Ausente vira `models/gemini-2.5-flash` |

Respostas:

| Situação | HTTP | Corpo |
| --- | --- | --- |
| Outro método | 405 | `{ "error": "Method not allowed" }` |
| JSON inválido | 400 | `{ "error": "Invalid JSON body" }` |
| Prompt inválido | 400 | `{ "error": "Invalid prompt" }` |
| Modelo fora da lista | 400 | `{ "error": "Invalid model" }` |
| Chave ausente | 503 | `{ "error": "API key not configured" }` |
| Rede até o Google falhou | 502 | `{ "error": "Upstream request failed" }` |
| Google devolveu erro | status do Google | `{ "error", "status" }` |
| Texto vazio ou bloqueado | 502 | `{ "error": "Empty response from API", "reason" }` |
| Sucesso | 200 | `{ "text" }` |

A chave vai no header `x-goog-api-key` da chamada servidor a servidor. O timeout é 30 segundos. O corpo não inclui a chave.

## O que o browser faz com `text`

- Remove cercas Markdown.
- Em PHP, normaliza `$` colado ao nome e recusa `$` seguido de espaço ou dígito. Código que falha nessa checagem não entra no cartão.
- Sucesso mostra o texto e a marca “Fonte: IA”.
- Erro recuperável (401, 403, 429, 502, 503, quota, chave ausente) mostra o fallback local.
- Quota (429) grava cooldown em `sessionStorage`. O tempo vem do texto “retry in Ns” quando a mensagem traz isso; senão, 60 segundos, com piso de 20.
- Erro de modelo (404, 429, “not found”) avança para o próximo item da lista de modelos.

O prompt pede um exemplo curto em tom de piada sobre vibecode, em português falado, sem nome de cliente e sem aula. A carreira do dono do site não é o assunto da piada.

## Critérios de aceite

1. A primeira pintura não contém snippet de código. Mostra a animação, “Gerando código…” e “Fonte: Gerando...”. Sem JavaScript, isso permanece. O nome no chrome começa como `Código de exemplo`.
2. `GET /generate-code.php` responde 405.
3. `POST` com `{"prompt":""}` responde 400.
4. `POST` com modelo `models/outro` responde 400.
5. `POST` válido sem `GEMINI_API_KEY` responde 503 e o cartão, depois do gatilho, continua mostrando código (o fallback).
6. A resposta de sucesso não contém a chave.
7. Nenhuma request do browser para `generativelanguage.googleapis.com` é necessária para o cartão funcionar. A CSP não libera essa origem em `connect-src`.
8. Ao terminar o pedido, a animação sai e o cartão mostra o código da IA ou o fallback.

## Fora de escopo

Histórico de gerações, escolha de linguagem pelo visitante, streaming.
