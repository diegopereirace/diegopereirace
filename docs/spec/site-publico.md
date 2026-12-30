# SPEC: Site público

- **Status:** Vigente
- **Data:** 2026-12-30
- **ADRs:** [0001](../adr/0001-site-php-sem-cms.md), [0002](../adr/0002-conteudo-declarado-em-php.md), [0008](../adr/0008-texto-publico-sem-confidencial.md)

## Objetivo

A home em português e a versão em inglês apresentam Diego Pereira como dev sênior, com trajetória, stack e um canal de contato. O endereço canônico do site é `https://diegopereirace.com.br/`. `/en/` tem canonical próprio. Pedido a `/index.php` redireciona para `/`. Pedido a `/en` ou `/en.php` redireciona para `/en/`. Caminho inexistente responde 404.

## Página

`index.php` e `en.php` montam, nesta ordem:

| Região | Âncora | Papel |
| --- | --- | --- |
| Cabeçalho fixo | — | Marca e menu. Ver [navegacao.md](navegacao.md) |
| Hero | `#home` | Nome no `h1` junto da senioridade, subtítulo de stack, resumo, CTAs de contato (`#contact`) e de projetos (`#projects`), terminal. No viewport estreito o título e os CTAs vêm antes do terminal. Ver [geracao-de-codigo.md](geracao-de-codigo.md) |
| Sobre | `#about` | Nome, carreira, quatro princípios, contadores 15 e 21 |
| Skills | `#skills` | Cinco grupos de tecnologia e o bloco de entrega com spec |
| Projetos | `#projects` | Cases anônimos por tipo de solução. Itens de `$projects` em `includes/site-config.php` |
| Rodapé | `#contact` | Frase da stack desta página, LinkedIn, e-mail, WhatsApp, ano |

A segunda página de conteúdo é `/en/`. `projeto.php` não existe.

## Identidade visível

- Título do documento em `/`: `Diego Pereira · Dev Sênior em PHP e Drupal`. Em `/en/`: `Diego Pereira · Senior Developer in PHP and Drupal`.
- Marca no header e no rodapé: `DIEGO PEREIRA {dev}`.
- Tema escuro (`color-scheme: dark`, fundo slate, acento dourado `#E5B85B`).
- Idioma do documento: `pt-BR` em `/`, `en` em `/en/`.
- As duas páginas declaram `hreflang` `pt-BR`, `en` e `x-default` apontando para `/`.

## Texto que a página sustenta

- O Sobre em `/` abre com `Sou Diego Pereira, dev sênior.` Em `/en/`, com o equivalente em inglês.
- 21 anos em tecnologia e 15 em engenharia de software.
- A página não declara modo de trabalho, disponibilidade imediata nem busca ativa.
- Pós-graduação em Análise, Projeto e Gerência de Sistemas.
- Senioridade vale para engenharia, PHP e Drupal. Fronteira atual: IA, Python e React. Nenhum texto público diz “Dev Sênior em IA”, “Dev Sênior em Python” ou “Dev Sênior em React”.
- Drupal é a base de CMS, junto com PHP. A página não diz que Diego garante segurança e não usa a expressão “alta segurança”.
- Grupos de skill, nesta ordem: Base PHP & Drupal, IA em produção, Backend, Interface, Plataforma. Os itens são os de `$skills` em `includes/site-config.php`.
- Cases, nesta ordem: Portais e sites institucionais em Drupal, Intranets e sistemas internos, Manutenção e evolução de sites legados, Sistema de gestão de propostas comerciais, Plataforma de triagem de leads com IA. Nenhum case nomeia cliente, projeto ou persona, nem afirma que o projeto continua no ar ou sob manutenção. Um case feito com IA pode dizer que foi desenvolvido com o Cursor em Spec-Driven Development e aprovado por Diego (RN-011).
- Contato: LinkedIn `https://linkedin.com/in/diegopereirace`, e-mail `diegopereirace@gmail.com`, WhatsApp `https://wa.me/558591966144`.
- O rodapé mostra `©` seguido do ano corrente e de `Diego Pereira`, e a frase da stack desta página: `Feito com PHP, Tailwind CSS, JavaScript e Gemini` em `/`, `Built with PHP, Tailwind CSS, JavaScript and Gemini` em `/en/`. Essa lista é a stack desta página, não a carreira.

A página não nomeia cliente, produto interno nem vertical confidencial.

## Metadados

A home envia description, keywords, canonical, shortlink, Open Graph e Twitter Card. O shortlink aponta para o canonical da própria página: `/` ou `/en/`. O título de compartilhamento em `/` é `Diego Pereira · PHP · IA · Python & React · 21 anos em tecnologia`. Em `/en/` é `Diego Pereira · PHP · AI · Python & React · 21 years in technology`. A description de `/` abre com `Dev Sênior em PHP`; a de `/en/` abre com `Senior Developer in PHP`. Keywords começam por PHP e incluem `Diego Pereira` e `diegopereirace`. A imagem de preview de `/` é `https://diegopereirace.com.br/assets/imgs/og.jpg` (JPEG, 1200×630, menos de 600 KB), com logo, “Diego Pereira” e “Dev Sênior · PHP & Drupal · IA, Python & React”. A de `/en/` é `https://diegopereirace.com.br/assets/imgs/og-en.jpg`, no mesmo formato, com “Senior Developer · PHP & Drupal · AI, Python & React”. As duas artes ficam sem cliente e sem promessa de segurança. O `<head>` traz JSON-LD com `Person` e `WebSite`. `Person` tem nome, `alternateName` `DiegoPereira{dev}` e `diegopereirace`, cargo “Desenvolvedor Web Sênior”, `url` canônico, `email` `mailto:diegopereirace@gmail.com` e `sameAs` com LinkedIn, GitHub, Drupal.org e Hugging Face. `WebSite` usa o nome `Diego Pereira`, a URL canônica e aponta para o mesmo `Person`. Os atributos dessas metatags saem com aspas: o filtro `remove_quotes` do PageSpeed fica desligado, porque o leitor do WhatsApp não lê a tag sem elas. `theme-color` é `#0f172a`.

## Acessibilidade

- Link “Pular para o conteúdo principal” aponta para `#main-content` e fica visível no foco.
- Header, main e footer têm papéis de banner, main e contentinfo.
- Seções têm heading associado por `aria-labelledby`.
- Menu, ícones funcionais e links externos têm nome acessível. Ícone decorativo sai com `aria-hidden="true"`.
- `prefers-reduced-motion: reduce` desliga as animações do hero, o crossfade, o caret, o brilho e o fade da fonte do terminal, a entrada de Sobre, Skills, Projetos e Contato, a barra da citação, o deslocamento de CTAs e cards, o reflexo diagonal dos cards de Skills e Projetos e dos botões do hero e do CONTATO no menu mobile, a barra de progresso, o morph do menu, a entrada do cartão do menu mobile, a rolagem suave das âncoras e a contagem. O número final permanece no HTML antes de qualquer script. Com movimento permitido, ao entrar na vista esses blocos ganham opacidade e sobem 12px em menos de um segundo, no celular e no desktop. O que já está na vista permanece visível, também ao mudar a largura. No celular cada bloco empilhado entra na sua vez e a faixa de Skills entra junta. No desktop os itens da mesma linha seguem em sequência, no ritmo das colunas daquela faixa. Sem o script, ficam visíveis. Hover com deslocamento vale em ponteiro fino; no toque o card ativo do carrossel e o `:active` dos CTAs dão o retorno. Com movimento permitido e ponteiro que aceita hover, uma faixa dourada diagonal atravessa uma vez, da esquerda para a direita, o card de Skills ou de Projetos sob o ponteiro. O card de Skills repete esse reflexo no foco visível por teclado. O reflexo fica atrás do texto. A subida, a borda dourada e a sombra desses cards permanecem. Com movimento permitido, o mesmo reflexo atravessa uma vez “Entrar em contato”, “Ver projetos” e o CONTATO do menu mobile, no hover de ponteiro que aceita hover e no foco visível por teclado. Em “Entrar em contato” e no CONTATO do menu mobile a faixa é branca translúcida; em “Ver projetos” a faixa é dourada, igual à dos cards. O CONTATO do menu desktop mantém a linha inferior. A subida e as cores de hover desses botões permanecem.

## Critérios de aceite

1. Abrir `/` devolve a home com as seis regiões e as âncoras `#home`, `#about`, `#skills`, `#projects` e `#contact`.
2. O título visível do hero contém o nome `Diego Pereira` e “Dev Sênior” em `/`, ou “Senior Developer” em `/en/`.
3. Os contadores mostram 15 e 21 mesmo com JavaScript desligado.
4. LinkedIn e WhatsApp abrem em nova aba com `rel="noopener noreferrer"`. O e-mail é `mailto:diegopereirace@gmail.com`.
5. Tab a partir do topo alcança o skip link antes da marca.
6. Nenhum texto renderizado cita nome de cliente ou de produto confidencial.
7. O HTML da home traz `og:title`, `og:description`, `og:url` e `og:image` com aspas nos atributos. Em `/`, `og:image` aponta para `https://diegopereirace.com.br/assets/imgs/og.jpg`. Em `/en/`, aponta para `https://diegopereirace.com.br/assets/imgs/og-en.jpg`. O shortlink coincide com o canonical da página.
8. `og:title` contém `PHP`. A description de `/` começa com `Dev Sênior em PHP`. A de `/en/` começa com `Senior Developer in PHP`. O `<title>` abre com `Diego Pereira`.
9. O HTML da home não contém `alta segurança` nem `Alta Segurança`. O cartão Responsabilidade não contém `auditoria`.
10. O Sobre apresenta `Sou Diego Pereira, dev sênior`. O JSON-LD lista os quatro `sameAs` da RN-003.
11. No viewport estreito, o título e os CTAs do hero aparecem antes do terminal.
12. `/en/` repete 21, 15, os cinco cases e os três canais da RN-003. O HTML das duas homes não contém `Atuação remota`, `O trabalho é remoto`, `Remote work` nem `The work is remote`.

## Fora de escopo

Blog, CMS, área logada, formulário de contato além dos links do rodapé.
