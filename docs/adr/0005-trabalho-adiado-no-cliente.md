# ADR-0005: Analytics, gerador e service worker esperam interação

- **Status:** Aceito. O snippet estático da primeira pintura foi substituído por [0011](0011-terminal-sem-snippet-fixo.md). O adiamento do gerador foi substituído por [0012](0012-gerador-comeca-no-parse.md). Analytics e service worker continuam neste adiamento.
- **Data:** 2026-12-14

## Contexto

A primeira pintura do hero precisa do HTML, do CSS e do trecho estático de código. Analytics, a chamada ao Gemini e o registro do service worker disputam rede e main thread sem mudar o que o visitante lê no primeiro segundo.

## Decisão

`scheduleDeferredWork()` em `assets/js/main.js` dispara uma vez, no primeiro destes eventos: pointerdown, keydown, scroll acima de 40px, ou 15 segundos. Aí carrega o gtag (`G-V8Q40NWWTR`) e registra `/assets/js/sw.js`. O gerador do hero não espera este gatilho.

Quem não interage e sai antes dos 15 segundos não envia analytics. O gerador já começou no parse.

## Consequências

- PageSpeed não vê analytics nem o service worker no carregamento inicial. O JS do gerador entra com `defer`.
- A troca do snippet pela resposta da IA é posterior à primeira pintura.
- O service worker só controla a visita seguinte, e só em contexto seguro (HTTPS, localhost, `127.0.0.1`, host `.ddev.site` ou `.local`).

## Evidência

- `scheduleDeferredWork()`, `loadAnalytics()`, `registerServiceWorker()` em `assets/js/main.js`.
