# ADR-0007: Apache bloqueia arquivo sensível e define headers

- **Status:** Aceito
- **Data:** 2026-12-30

## Contexto

O docroot é a raiz do repositório. Sem regra extra, o Apache serviria `.env`, SQL, log, listagem de diretório e PHP de include. O HTML também precisa dos mesmos headers de segurança quando o módulo de headers do Apache não estiver ativo.

## Decisão

O `.htaccess`:

- nega listagem (`Options -Indexes`);
- nega `.env`, extensão de log, ini, sql, backup e arquivos ocultos;
- devolve 403 para PHP em subdiretório, com exceção de `/api/` e de `/portfolio-py/`;
- PHP na raiz (`generate-code.php`, `health-check.php`, `en.php`) continua acessível; `/index.php` redireciona para `/`, e `/` segue servido por `index.php`;
- `/en` e `/en.php` redirecionam 301 para `/en/`; `/en/` é rewrite interno para `en.php`, sem pasta `en/` e sem abrir o 403 de PHP em subdiretório;
- envia nosniff, `X-Frame-Options: SAMEORIGIN`, referrer `strict-origin-when-cross-origin` e a CSP do site;
- liga cache longo para imagem e fonte, um mês para CSS e JS, e desliga expires em PHP;
- comprime texto com `mod_deflate` quando o módulo existe;
- se `llms.txt` ou `.well-known/ard.json` não forem arquivo, responde 404;
- URL que não é arquivo nem diretório responde 404. Não há rewrite para `index.php`;
- pedido a `/index.php` redireciona 301 para `/`;
- `/portfolio-py` e `/portfolio-py/` redirecionam 301 para o Space no Hugging Face;
- no domínio de produção, HTTP e `www` redirecionam 301 para `https://diegopereirace.com.br/`. Host local não entra nesse redirect.

`index.php` repete os headers de segurança na resposta PHP, para o caso de o Apache não aplicar `mod_headers`.

## Consequências

- Include PHP não é URL pública. A home pública é `/`. O arquivo `index.php` continua sendo o script que monta o HTML.
- Endpoint novo em subpasta só funciona se a exceção do rewrite for ampliada.
- A CSP está duplicada (PHP e Apache). As duas cópias precisam mudar juntas.
- O rewrite não aponta para instalador de CMS. Ver ADR-0001.

## Evidência

- `.htaccess`
- `header()` no topo de `index.php`
