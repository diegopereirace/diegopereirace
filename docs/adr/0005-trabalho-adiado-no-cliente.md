# ADR-0005: Analytics, gerador e service worker esperam interação

- **Status:** Aceito. O snippet estático da primeira pintura foi substituído por [0011](0011-terminal-sem-snippet-fixo.md). O adiamento abaixo continua.
- **Data:** 2026-12-14

## Contexto

A primeira pintura do hero precisa do HTML, do CSS e do trecho estático de código. Analytics, a chamada ao Gemini e o registro do service worker disputam rede e main thread sem mudar o que o visitante lê no primeiro segundo.

## Decisão

`scheduleDeferredWork()` em `assets/js/main.js` dispara uma vez, no primeiro destes eventos: pointerdown, keydown, scroll acima de 40px, ou 15 segundos. Aí carrega o gtag (`G-V8Q40NWWTR`), `code-generator.js` e registra `/assets/js/sw.js`.

O hero já mostra um snippet PHP estático antes disso. Quem não interage e sai antes dos 15 segundos não gera código nem envia analytics.

## Consequências

- PageSpeed enxerga menos JS no carregamento inicial.
- A troca do snippet pela resposta da IA é posterior à primeira pintura.
- O service worker só controla a visita seguinte, e só em contexto seguro (HTTPS, localhost, `127.0.0.1`, host `.ddev.site` ou `.local`).

## Evidência

- `scheduleDeferredWork()`, `loadAnalytics()`, `loadCodeGenerator()`, `registerServiceWorker()` em `assets/js/main.js`.
- Snippet estático em `includes/hero.php`.
