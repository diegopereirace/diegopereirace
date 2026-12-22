# ADR-0013: Service worker na raiz, com escopo `/`

- **Status:** Aceito
- **Data:** 2026-12-22
- **Complementa:** [0006](0006-pwa-com-cache-versionado.md)

## Contexto

O worker estava em `/assets/js/sw.js`. Sem o header `Service-Worker-Allowed`, o escopo padrão fica na pasta do arquivo. CSS, fonte, logo e o HTML da home não passavam pelo `fetch` do worker, embora o precache e as estratégias descrevessem esses pedidos.

## Decisão

O arquivo passa a ser `/sw.js`. O registro em `main.js` usa esse caminho, e o escopo padrão cobre `/`. Antes de registrar, a página desfaz um registro antigo cujo script ainda é `/assets/js/sw.js`. Esse URL antigo responde 404.

O worker não escuta mensagem da página. `skipWaiting` já ocorre na instalação.

## Consequências

- Pedido GET da home, de CSS, fonte e logo da mesma origem pode ser interceptado.
- Visitante com o worker antigo perde esse registro na próxima visita com o gatilho adiado.
- Troca de CSS ou JS continua exigindo `?v=` e `CACHE_VERSION`.

## Evidência

- `sw.js`
- `registerServiceWorker()` em `assets/js/main.js`
- rewrite de `/assets/js/sw.js` no `.htaccess`
