# SPEC: Terminal do hero e geração de código

- **Status:** Vigente
- **Data:** 2026-12-30
- **ADRs:** [0004](../adr/0004-gemini-so-no-servidor.md), [0005](../adr/0005-trabalho-adiado-no-cliente.md), [0011](../adr/0011-terminal-sem-snippet-fixo.md), [0012](../adr/0012-gerador-comeca-no-parse.md)

## Objetivo

O hero mostra um cartão no formato de terminal. A primeira pintura é a animação de carregamento. O código só entra quando a IA responde ou quando entra o fallback local.

## Antes do script

`includes/hero.php` não renderiza snippet. A região começa com `aria-busy="true"` e `aria-live="polite"`. A animação (barras com brilho e o texto “Gerando código…” em `/`, “Generating code…” em `/en/`) e a marca de fonte em carregamento já estão visíveis. O nome no chrome começa como `Código de exemplo` em `/` e `Sample code` em `/en/`. `prefers-reduced-motion: reduce` deixa as barras paradas.

## Quando a geração começa

`index.php` e `en.php` incluem `assets/js/code-generator.js` com `defer`, antes de `main.js`. Assim que o script executa, o gerador sorteia `php`, `python` ou `typescript`, troca o nome no chrome para `PHP desta vez` / `PHP this time` e equivalentes, e chama o proxy. A troca do rótulo é imediata. A saída do carregamento, quando entra o texto da IA, do reserva ou do erro, é um crossfade de cerca de 250 ms. A marca da fonte faz um fade de cerca de 150 ms. Depois do código no cartão, um caret dourado pisca três vezes e permanece; o cartão ganha um brilho dourado único. No viewport estreito o caret e o brilho ficam um pouco menores. Com `prefers-reduced-motion: reduce`, a saída é imediata, o caret fica estático, e o brilho e o fade da fonte não ocorrem. O título marca a linguagem sorteada nesta visita e não apresenta o bloco como exclusivo de uma delas. Não espera o evento `load`, clique nem rolagem. Analytics e o service worker continuam no gatilho adiado de [0005](../adr/0005-trabalho-adiado-no-cliente.md).

A animação sai quando entra o texto da IA, o fallback ou a mensagem de erro. Se o POST passa de 12 segundos, o browser aborta e entra o reserva local.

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

A chave vai no header `x-goog-api-key` da chamada servidor a servidor. O PHP fala com o Google por cURL e espera 8 segundos, uma vez. Para `models/gemini-2.5-flash` o corpo pede `thinkingBudget` 0 e no máximo 1024 tokens de saída. O browser aborta aos 12 segundos. O corpo não inclui a chave.

## O que o browser faz com `text`

- Remove cercas Markdown.
- Em PHP, normaliza `$` colado ao nome e recusa `$` seguido de espaço ou dígito. Código que falha nessa checagem não entra no cartão.
- Sucesso mostra o texto e a marca “Fonte: IA”.
- Snippet sem `return`, com parênteses ou chaves abertos, ou com grosseria no idioma da página, não entra no cartão. O browser trata como falha recuperável e mostra o reserva.
- Erro recuperável (401, 403, 429, 502, 503, quota, chave ausente, abort em 12 segundos) mostra o fallback local.
- Quota (429) grava cooldown em `sessionStorage`. O tempo vem do texto “retry in Ns” quando a mensagem traz isso; senão, 60 segundos, com piso de 20.
- Erro de modelo (404, 429, “not found”) avança para o próximo item da lista de modelos.

O prompt sorteia uma cena por visita e pede um exemplo curto, na linguagem sorteada, no idioma da página. A cena vem do cotidiano, da comida, do momento ou da tecnologia do dia a dia (pix, áudio, senha, fim de ano, call, legenda, entrega, comida, wifi, teclado, bateria, nuvem, impressora), com humor que se lê em voz alta, um twist que surpreende e uma estrutura que muda com a cena (tipo, `match`, validador, prop padrão, dado que entra e não muda o resultado). Sem nome de cliente, sem aula e sem usar a carreira como assunto. O snippet não leva anos de experiência nem lista de stack. A visita seguinte pede outra cena, para o cartão não repetir a mesma piada. O reserva local tem um banco largo em cada linguagem, no mesmo tom, e não repete a cena anterior na mesma aba.

## Critérios de aceite

1. A primeira pintura não contém snippet de código. Mostra a animação e o texto de carregamento do locale. Sem JavaScript, isso permanece. O nome no chrome começa como `Código de exemplo` em `/` e `Sample code` em `/en/`.
2. `GET /generate-code.php` responde 405.
3. `POST` com `{"prompt":""}` responde 400.
4. `POST` com modelo `models/outro` responde 400.
5. `POST` válido sem `GEMINI_API_KEY` responde 503 e o cartão, depois do gatilho, continua mostrando código (o fallback).
6. A resposta de sucesso não contém a chave.
7. Nenhuma request do browser para `generativelanguage.googleapis.com` é necessária para o cartão funcionar. A CSP não libera essa origem em `connect-src`.
8. Ao terminar o pedido, o carregamento sai em crossfade de cerca de 250 ms (imediato com movimento reduzido) e o cartão mostra o código da IA ou o fallback. O rótulo da linguagem já trocou na hora, antes desse fade. Com movimento permitido, a fonte faz fade curto, o caret pisca e o cartão brilha uma vez.
9. Sem clique e sem rolagem, o POST sai depois do parse. A animação não espera o gatilho de 15 segundos do analytics.

## Fora de escopo

Histórico de gerações, escolha de linguagem pelo visitante, streaming.
