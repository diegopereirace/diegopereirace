# ADRs

Registro retrospectivo. Cada ADR descreve uma decisão que o código já aplica. Status **Aceito** significa que a decisão está em vigor, não que houve uma reunião nesta data.

| ADR | Título | Status |
| --- | --- | --- |
| [0001](0001-site-php-sem-cms.md) | O site público é PHP, sem CMS em runtime | Aceito |
| [0002](0002-conteudo-declarado-em-php.md) | Conteúdo e navegação vivem em PHP | Aceito |
| [0003](0003-ui-sem-cdn-de-runtime.md) | UI sem CDN de CSS, fonte ou ícone | Aceito |
| [0004](0004-gemini-so-no-servidor.md) | A chave Gemini não sai do servidor | Aceito |
| [0005](0005-trabalho-adiado-no-cliente.md) | Analytics, gerador e service worker esperam interação | Aceito |
| [0006](0006-pwa-com-cache-versionado.md) | PWA com cache versionado e estratégias por tipo | Aceito |
| [0007](0007-borda-apache.md) | Apache bloqueia arquivo sensível e define headers | Aceito |
| [0008](0008-texto-publico-sem-confidencial.md) | Texto público não cita cliente nem produto interno | Aceito |
| [0009](0009-menu-capaz-de-submenu.md) | O menu sabe renderizar submenu; a config atual é plana | Aceito |
| [0010](0010-descoberta-para-agentes.md) | Agentes leem `llms.txt` e `ard.json`, com 404 se o arquivo sumir | Aceito |
| [0011](0011-terminal-sem-snippet-fixo.md) | O terminal abre na animação, sem snippet fixo | Aceito |
| [0012](0012-gerador-comeca-no-parse.md) | O gerador do hero começa no parse | Aceito |
| [0013](0013-service-worker-na-raiz.md) | Service worker na raiz, com escopo `/` | Aceito |

Formato: contexto, decisão, consequências, evidência no código. Uma decisão nova entra como o próximo número. Não reescrever um ADR aceito; substituir com outro ADR que aponte o anterior.
