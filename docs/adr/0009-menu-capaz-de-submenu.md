# ADR-0009: O menu sabe renderizar submenu; a config atual é plana

- **Status:** Aceito
- **Data:** 2026-12-14

## Contexto

O topo precisa caber Home, Sobre, Skills, um destino externo de portfólio e o atalho de contato. A feature `specs/001-unified-projects-submenu` pede um pai **Projetos** com dois filhos (case interno e Hugging Face). O header e o JS foram escritos para os dois formatos. A função que alimenta o menu não usa o formato aninhado.

## Decisão

`getNavLinks()` devolve a árvore. Um item com `children` não tem `href` de navegação: vira botão. O header desenha flyout no desktop (`md` e acima) e accordion no menu mobile. Item sem `children` é link. `external` ou `href` http(s) abre nova aba com `rel="noopener noreferrer"`. `primary` muda o peso visual (no mobile, vira botão).

Enquanto `getNavLinks()` não incluir `children`, o visitante vê a lista plana. O JS do flyout e do accordion não encontra os botões e não faz nada.

`tasks.md` dessa feature marca as tarefas como feitas. Isso não bate com `site-config.php` nem com a ausência de `projeto.php`. A SPEC de navegação é a descrição do que está no ar.

## Consequências

- Incluir um submenu é um item com `children` em `getNavLinks()`, sem componente novo.
- Estado ativo (`active`) só pinta se a config mandar. Hoje nenhum item manda.
- Links âncora na home são `#id`. Fora da home, `getNavLinks()` prefixa `index.php`. Nenhuma outra página chama essa função hoje.

## Evidência

- `getNavLinks()` em `includes/site-config.php`.
- Ramos `isset($link['children'])` em `includes/header.php`.
- Listeners `nav-projetos-desktop-trigger` e `nav-projetos-mobile-trigger` em `assets/js/main.js`.
