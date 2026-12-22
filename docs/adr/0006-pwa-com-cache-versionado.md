# ADR-0006: PWA com cache versionado e estratégias por tipo

- **Status:** Aceito
- **Data:** 2026-12-16

## Contexto

O site é uma página pública, repetida, com CSS, JS, fontes e logo estáveis. Cache do browser sozinho não cobre visita offline nem separa HTML dinâmico de asset imutável.

## Decisão

`manifest.json` pede exibição `standalone`, tema `#0f172a` e idioma `pt-BR`. O service worker usa o nome `portfolio-diego-pereira-v1.0.61`. Na ativação apaga caches `portfolio-*` de outra versão. Pedido que não é GET não é interceptado. O arquivo e o escopo estão em [0013](0013-service-worker-na-raiz.md).

Estratégia, só para a mesma origem:

| Pedido | Estratégia |
| --- | --- |
| Imagem, fonte, CSS, JS | Cache first |
| HTML, PHP, caminho `/api/`, só GET | Network first, cache se a rede falhar |
| O resto | Stale while revalidate |

O precache lista logo, `main.js?v=37`, `code-generator.js?v=29`, `app.css?v=48` e as fontes Fraunces e Source Sans 3. Falha de um URL não aborta os outros (`Promise.allSettled`).

## Consequências

- Trocar CSS ou JS sem subir `CACHE_VERSION` e a query `?v=` serve asset velho a quem já tem o worker.
- PHP de conteúdo não fica preso em cache-first.
- Request de outra origem (Analytics) não é interceptado.

## Evidência

- `sw.js`
- `manifest.json`
- Registro condicional em `assets/js/main.js`
