# ADR-0007: Apache bloqueia arquivo sensível e define headers

- **Status:** Aceito
- **Data:** 2026-12-14

## Contexto

O docroot é a raiz do repositório. Sem regra extra, o Apache serviria `.env`, SQL, log, listagem de diretório e PHP de include. O HTML também precisa dos mesmos headers de segurança quando o módulo de headers do Apache não estiver ativo.

## Decisão

O `.htaccess`:

- nega listagem (`Options -Indexes`);
- nega `.env`, extensão de log, ini, sql, backup e vários artefatos de CMS;
- devolve 403 para PHP em subdiretório, com exceção de `/api/` e de `/portfolio-py/`;
- PHP na raiz (`index.php`, `generate-code.php`, `health-check.php`) continua acessível;
- envia nosniff, `X-Frame-Options: SAMEORIGIN`, referrer `strict-origin-when-cross-origin` e a CSP do site;
- liga cache longo para imagem e fonte, um mês para CSS e JS, e desliga expires em PHP;
- comprime texto com `mod_deflate` quando o módulo existe;
- se `llms.txt` ou `.well-known/ard.json` não forem arquivo, responde 404 em vez de cair no `index.php`;
- no domínio de produção, HTTP e `www` redirecionam 301 para `https://diegopereirace.com.br/`. Host local não entra nesse redirect.

`index.php` repete os headers de segurança na resposta PHP, para o caso de o Apache não aplicar `mod_headers`.

## Consequências

- Include PHP não é URL pública. A home entra por `index.php`.
- Endpoint novo em subpasta só funciona se a exceção do rewrite for ampliada.
- A CSP está duplicada (PHP e Apache). As duas cópias precisam mudar juntas.
- Há regras de rewrite ainda escritas para o Drupal (`core/install.php`). Não fazem parte da página pública. Ver ADR-0001.

## Evidência

- `.htaccess`
- `header()` no topo de `index.php`
