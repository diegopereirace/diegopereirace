# ADR-0002: Conteúdo e navegação vivem em PHP

- **Status:** Aceito
- **Data:** 2026-12-14

## Contexto

O portfólio tem pouco texto e muda por edição deliberada: bio, lista de skills, instrução do gerador e itens de menu. Um CMS ou um JSON solto acrescentaria uma fonte a mais para o mesmo conteúdo.

## Decisão

`includes/site-config.php` é a fonte do texto estruturado e do menu: `$bioText`, `$skills`, `$projects`, `$systemInstruction` e `getNavLinks()`. As seções leem essas variáveis. O menu não é duplicado no header; o header itera o array.

`includes/data.php` está vazio e não entra no fluxo.

## Consequências

- Publicar um texto novo é um diff em PHP, com `htmlspecialchars` na saída.
- Não há API de conteúdo nem painel.
- A instrução de personalidade do gerador mora no mesmo arquivo que a bio. Quem edita um precisa olhar o outro para não divergir o tom.

## Evidência

- `getNavLinks()`, `$skills` e `$systemInstruction` em `includes/site-config.php`.
- `includes/skills.php` percorre `$skills`.
- `includes/header.php` percorre `$navLinks`.
