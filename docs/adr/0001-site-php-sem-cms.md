# ADR-0001: O site público é PHP, sem CMS em runtime

- **Status:** Aceito
- **Data:** 2026-12-14

## Contexto

O repositório carregava sinais de Drupal 11: `.ddev/config.yaml` com `type: drupal11`, `sites/default/settings.php` gerado pelo DDEV e um `.htaccess` com regras herdadas do Drupal. O README antigo descrevia o portfólio como um site Drupal com Drush. A página que o Apache entrega não inicializa o kernel do Drupal.

Com `type: drupal11`, cada `ddev start` reescreve `sites/default` (`settings.php`, `settings.ddev.php`, `.gitignore` e o mount de `files/`). Esses arquivos não entram no render da home.

## Decisão

O site público é uma página PHP composta por includes. `index.php` define metadados, envia headers e inclui header, hero, sobre, skills e footer. Não há bootstrap de CMS, tema ou banco para renderizar o portfólio.

DDEV sobe o Apache e o PHP locais com `type: php`. Esse tipo não gerencia settings de CMS e não recria `sites/`.

## Consequências

- Mudança de conteúdo ou layout entra em `index.php` e `includes/`.
- Regras de rewrite que apontam para `core/install.php` não participam da página pública.
- Documentação e agentes devem tratar Drupal como resíduo, não como stack vigente.
- O tipo do DDEV permanece `php`. Voltar para `drupal*` faz o `ddev start` recriar `sites/`.
- MariaDB no DDEV não alimenta o HTML do portfólio.

## Evidência

- `index.php` inclui `includes/site-config.php`, `header.php`, `hero.php`, `about.php`, `skills.php` e `footer.php`.
- Não há chamada a Drupal nesse fluxo.
- `.ddev/config.yaml` usa `type: php`.
