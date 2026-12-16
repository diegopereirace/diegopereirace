# ADR-0012: O gerador do hero começa no parse

- **Status:** Aceito
- **Data:** 2026-12-16
- **Substitui:** o adiamento de `code-generator.js` em [0005](0005-trabalho-adiado-no-cliente.md) e a frase correspondente em [0011](0011-terminal-sem-snippet-fixo.md)

## Contexto

A animação “Gerando código…” entra na primeira pintura, mas o script só era injetado no clique, na rolagem ou aos 15 segundos. Quando rodava, ainda esperava o evento `load`. O modelo padrão, Gemini 2.5 Flash, gastava segundos em thinking para devolver um snippet curto. O POST ainda passava pelo service worker, que abria o Cache Storage antes de falar com a rede. O visitante via as barras sem nenhum pedido em andamento.

## Decisão

`index.php` carrega `assets/js/code-generator.js` com `defer`, antes de `main.js`. O gerador chama o proxy assim que executa. Analytics e o service worker continuam no gatilho de 0005.

O proxy pede no máximo 1024 tokens de saída e, para `models/gemini-2.5-flash`, `thinkingConfig.thinkingBudget` 0. O PHP fala com o Google por cURL e espera 8 segundos, uma vez. O browser aborta aos 12 segundos. Estouro entra no reserva local. Parte marcada como `thought` não vai para o cartão.

O service worker não intercepta pedido que não seja GET, então o POST não espera o cache.

## Consequências

- A primeira pintura continua sem snippet. Sem JavaScript, a animação fica.
- Quem não rola a página vê código assim que a IA responde, em geral em poucos segundos.
- Resposta mais lenta que 12 segundos vira reserva, mesmo que o Google fosse responder depois.
- PageSpeed passa a ver o JS do gerador no carregamento inicial. O arquivo usa `defer` e não segura o parse.

## Evidência

- Os dois `<script defer>` em `index.php`.
- `init()` e `requestSignal()` em `assets/js/code-generator.js`.
- `generationConfig` e `geminiPost()` em `generate-code.php`.
- O `fetch` de `assets/js/sw.js` ignora método diferente de GET.
