# ADR-0011: O terminal abre na animação, sem snippet fixo

- **Status:** Aceito. O instante em que o gerador começa passou a [0012](0012-gerador-comeca-no-parse.md). A primeira pintura segue sendo a animação.
- **Data:** 2026-12-14
- **Substitui:** o snippet estático da primeira pintura em [0005](0005-trabalho-adiado-no-cliente.md)

## Contexto

O cartão do hero mostrava um PHP fixo até o gerador adiado começar. O visitante lia esse trecho, depois a animação, depois o código da IA ou o reserva. O trecho fixo não era o exemplo que a página quer mostrar.

## Decisão

`includes/hero.php` não inclui snippet. A primeira pintura é a animação de carregamento, com `aria-busy="true"` e a marca “Fonte: Gerando...”. O código só entra no DOM quando a IA responde, quando entra o reserva local ou quando entra a mensagem de erro.

O adiamento de analytics e service worker descrito em 0005 permanece. O gerador começa no parse, conforme [0012](0012-gerador-comeca-no-parse.md). Sem JavaScript, a animação fica.

## Consequências

- Quem sai antes do gatilho não vê código de exemplo.
- Quem espera vê a animação e, em seguida, IA ou fallback, sem um terceiro estado no meio.

## Evidência

- `#code-loading` visível e `#code-content` vazio em `includes/hero.php`.
- `displayCode()` e `displayErrorMessage()` em `assets/js/code-generator.js` escondem a animação ao publicar o texto.
