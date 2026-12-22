# Portfólio Diego Pereira

Site público em PHP. Uma página (`index.php`) com cabeçalho, hero, sobre, tecnologias, projetos e contato. Canônico: [diegopereirace.com.br](https://diegopereirace.com.br/).

A página não sobe CMS. A descrição vigente está em [docs/adr/0001](docs/adr/0001-site-php-sem-cms.md).

## Documentação

| | |
| --- | --- |
| [docs/regras-de-negocio.md](docs/regras-de-negocio.md) | Regras de negócio. Alteração importante atualiza este arquivo |
| [docs/adr](docs/adr/README.md) | Decisões de arquitetura |
| [docs/spec](docs/spec/README.md) | Comportamento do site |
| [specs/001-unified-projects-submenu](specs/001-unified-projects-submenu/spec.md) | Feature do submenu **Projetos** (renderer pronto; o menu vigente tem **Projetos** como âncora simples para `#projects`) |

## Stack

- PHP 8 (`declare(strict_types=1)`), includes em `includes/`
- Tailwind CSS 3 compilado para `assets/css/app.css`
- JavaScript sem framework
- Fontes e ícones locais
- Proxy Gemini em `generate-code.php` para o terminal do hero
- Service worker e `manifest.json`

## Desenvolvimento

CSS, depois de mudar classe Tailwind:

```powershell
npm run build:css
```

Chave do gerador, se for usar o terminal com IA: `GEMINI_API_KEY` em `.env.local` ou `.env` na raiz. O Apache nega esses arquivos. Não entram no Git.

DDEV deste checkout é `type: php` (PHP 8.3, Apache). Um tipo `drupal*` recria `sites/default` a cada `ddev start`. Qualquer PHP 8 com a raiz como docroot também serve `index.php`.

Imagens derivadas: `convert-images.ps1` ou `convert-images.sh`.

## Deploy na KingHost

Push em `main` dispara `.github/workflows/deploy-kinghost.yml`: o CSS é gerado e os arquivos do site sobem por FTP. O `.env` do servidor não é enviado nem apagado.

Secrets do repositório: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`. O envio vai para `./`, a pasta que o login FTP abre e que o domínio publica.

No painel da KingHost, em Gerenciar FTP → Política de IPs, libere acesso global. Os runners do GitHub ficam fora do Brasil.

## Contato publicado no site

- E-mail: diegopereirace@gmail.com
- LinkedIn: https://linkedin.com/in/diegopereirace
