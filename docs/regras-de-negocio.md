# Regras de negócio

Fonte única do que o site promete e do que uma alteração importante precisa respeitar ou reescrever aqui. A SPEC descreve o comportamento observado. O ADR registra a decisão técnica. Esta página é a regra.

Data de referência: 2026-12-30.

## Como atualizar

Uma alteração é importante quando muda o que o visitante entende como promessa, o que o site pode afirmar, a confidencialidade, o contato público, os destinos do menu, a fronteira de segredo, o que um agente externo pode dizer, ou o que está fora de escopo.

No mesmo diff:

1. Edite a RN existente ou acrescente a próxima (`RN-011`, `RN-012`, …).
2. Aponte a SPEC ou o ADR. Não copie o critério de aceite para cá.
3. Atualize a data desta página e a data da regra tocada.

Bug que só restaura uma regra já escrita não ganha RN nova: atualize a data e o ponteiro. Estilo, refactor e bump de cache ficam de fora.

## Regras

### RN-001 Confidencialidade do texto público

Copy visível, metadados, `llms.txt` e a instrução do modelo no hero descrevem engenharia e trajetória. Não citam cliente, produto interno, persona, vertical confidencial, regra interna de cliente, gateway de pagamento nem convite de venda.

Um case com nome real só entra com página e rótulo revisados antes do menu. O gerador pode inventar exemplo genérico. Não recebe fato confidencial para enriquecer a resposta.

- SPEC: [site-publico.md](spec/site-publico.md), [agentes.md](spec/agentes.md), [geracao-de-codigo.md](spec/geracao-de-codigo.md)
- ADR: [0008](adr/0008-texto-publico-sem-confidencial.md)

### RN-002 Identidade e números públicos

O site é de Diego Pereira. A home canônica é `pt-BR` em `https://diegopereirace.com.br/`. A versão em inglês vive em `https://diegopereirace.com.br/en/` e repete os mesmos fatos públicos. Marca: `DiegoPereira{dev}` / `DIEGO PEREIRA {dev}`. Canônico do site: `https://diegopereirace.com.br/`. O título do documento abre com `Diego Pereira`. A marca visual continua `DiegoPereira{dev}`.

Números e formação fixos: 21 anos em tecnologia, 15 em engenharia de software, pós-graduação em Análise, Projeto e Gerência de Sistemas. Senioridade vale para engenharia, PHP e Drupal. IA, Python e React são fronteira atual: o site não diz “Dev Sênior em IA”, “Dev Sênior em Python” nem “Dev Sênior em React”, nem o equivalente em inglês. As duas homes declaram atuação remota só como modo de trabalho, sem disponibilidade imediata. A versão em inglês não afirma fluência oral.

O site não apresenta Diego como especialista em segurança e não afirma que ele garante a segurança de um sistema. Drupal entra como experiência de CMS e arquitetura. A expressão "alta segurança" não aparece no texto visível, nos metadados, em `llms.txt` nem na instrução do modelo.

Nos metadados de compartilhamento, o título abre com `Diego Pereira` e PHP é a experiência principal: entra no título e no começo da description, à frente de IA, Python e React. O preview de `/` usa a arte em português; o preview de `/en/` usa a arte em inglês, com a mesma identidade e PHP à frente.

- SPEC: [site-publico.md](spec/site-publico.md)
- Data: 2026-12-30

### RN-003 Contato público

| Canal | Valor | Onde |
| --- | --- | --- |
| LinkedIn | `https://linkedin.com/in/diegopereirace` | Home (rodapé e JSON-LD `sameAs`) e `llms.txt` |
| E-mail | `diegopereirace@gmail.com` | Home (rodapé e JSON-LD), `llms.txt` e instrução do modelo no hero |
| WhatsApp | `https://wa.me/558591966144` | Só nas homes `/` e `/en/` |

JSON-LD `sameAs` também lista os perfis públicos `https://github.com/diegopereirace`, `https://www.drupal.org/u/diegops` e `https://huggingface.co/diegopereirace`. Rodapé e `llms.txt` continuam só com LinkedIn, e-mail e, na home, WhatsApp.

`llms.txt` não publica o WhatsApp. LinkedIn e WhatsApp abrem em nova aba.

- SPEC: [site-publico.md](spec/site-publico.md), [agentes.md](spec/agentes.md)

### RN-004 Páginas de conteúdo

As páginas públicas de conteúdo são `/` e `/en/`. Não há blog, CMS em runtime, área logada nem formulário além dos links de contato. `projeto.php` não existe.

Os cases ficam na própria página, na seção `#projects`. Cada case é descrito pelo tipo de solução e pela stack, sem cliente, sem nome de projeto, sem persona, sem setor que identifique cliente e sem afirmar que o projeto continua no ar ou sob manutenção atual. Um case só descreve o trabalho de Diego: o que outro profissional construiu não entra como se fosse dele.

- SPEC: [site-publico.md](spec/site-publico.md), [entrega.md](spec/entrega.md)
- ADR: [0001](adr/0001-site-php-sem-cms.md), [0007](adr/0007-borda-apache.md)
- Data: 2026-12-30

### RN-005 Menu vigente

Seis destinos, nesta ordem na home em português: Home, Sobre, Skills, Projetos (`#projects`), Python para Análise de Dados (Space no Hugging Face, nova aba), CONTATO (`#contact`). Na versão em inglês: Home, About, Skills, Projects, Python para Análise de Dados, CONTACT (`#contact`). O controle de idioma fica no cabeçalho, fora desses seis destinos.

Projetos é link simples de âncora na home. Submenu só aparece quando `getNavLinks()` enviar `children`. A feature `specs/001` pede o pai **Projetos** com submenu e `projeto.php`; isso não está ligado na config. Não tratar o `tasks.md` dessa feature como o menu que a home renderiza.

- SPEC: [navegacao.md](spec/navegacao.md)
- ADR: [0009](adr/0009-menu-capaz-de-submenu.md)
- Data: 2026-12-30

### RN-006 Segredo fica no servidor

`GEMINI_API_KEY` não sai para o browser, para o HTML, para o health check nem para o Git. `.env` e `.env.local` não são publicados. O browser não precisa chamar `generativelanguage.googleapis.com` para o cartão do hero funcionar.

- SPEC: [seguranca.md](spec/seguranca.md)
- ADR: [0004](adr/0004-gemini-so-no-servidor.md), [0007](adr/0007-borda-apache.md)

### RN-007 O terminal mostra código mesmo sem IA

O cartão abre na animação de carregamento, sem snippet fixo. O pedido à IA começa assim que o HTML foi lido, sem esperar clique ou rolagem. O código entra quando a IA responde ou quando entra o reserva local. Sem JavaScript, a animação permanece. Se o proxy falhar, a resposta não chegar a tempo ou a cota estourar, a animação sai e entra o código local de reserva. Cota já em cooldown troca para o reserva assim que o gerador roda. O exemplo pedido ao modelo é curto, no idioma da página, sem nome de cliente e sem usar a carreira como assunto.

O chrome, com o script, nomeia a linguagem desta visita: `PHP desta vez`, `Python desta vez` ou `TypeScript desta vez` em `/`, e `PHP this time`, `Python this time` ou `TypeScript this time` em `/en/`. O sorteio é PHP, Python ou TypeScript. O título não apresenta o bloco como exclusivo de uma delas. Sem script, o nome segue `Código de exemplo` em `/` e `Sample code` em `/en/`.

A cena sorteada muda a cada visita: humor leve, frase que se lê sozinha, um twist que surpreende, assunto do cotidiano, da comida, do momento ou da tecnologia do dia a dia. A carreira não entra na piada. O mesmo gag não é o pedido de toda hora. O reserva local sorteia num banco largo, em cada linguagem, e não repete a cena anterior na mesma aba.

- SPEC: [geracao-de-codigo.md](spec/geracao-de-codigo.md)
- ADR: [0005](adr/0005-trabalho-adiado-no-cliente.md), [0011](adr/0011-terminal-sem-snippet-fixo.md), [0012](adr/0012-gerador-comeca-no-parse.md)
- Data: 2026-12-30

### RN-008 O que um agente externo pode afirmar

O resumo público é `llms.txt`, apontado por `/.well-known/ard.json`. Se o arquivo não estiver no disco, a URL responde 404 e não a home.

A ficha afirma identidade, 21 e 15, PHP e Drupal, fronteira atual, formação, atuação remota como modo de trabalho, cases pelo tipo de solução, o link de `/`, o link de `/en/`, LinkedIn e e-mail. Não publica WhatsApp, cliente, salário, empregador nem busca ativa.

SPECs, ADRs e este arquivo são contrato interno. Não são a ficha pública. `robots.txt` pede para não indexar `*.md`.

- SPEC: [agentes.md](spec/agentes.md)
- ADR: [0010](adr/0010-descoberta-para-agentes.md)
- Data: 2026-12-30

### RN-009 Entrega sem CDN de runtime

CSS, fonte e ícone vêm do próprio site. A home não carrega Tailwind, fonte ou ícone de CDN.

- SPEC: [entrega.md](spec/entrega.md)
- ADR: [0003](adr/0003-ui-sem-cdn-de-runtime.md)

### RN-010 Acessibilidade mínima da home

Skip link antes da marca, landmarks no header, no main e no footer, nome acessível em menu, ícone funcional e link externo. O hambúrguer permanece visível no cabeçalho com o controle de idioma, inclusive em viewport de 320 px. `prefers-reduced-motion: reduce` desliga a animação do hero, o crossfade, o caret, o brilho e o fade da fonte do terminal, a entrada de Sobre, Skills, Projetos e Contato, a barra da citação, o deslocamento de CTAs e cards, a barra de progresso, o morph do menu, a entrada do cartão do menu mobile, a rolagem suave das âncoras e a contagem. 15 e 21 já estão no HTML.

- SPEC: [site-publico.md](spec/site-publico.md), [geracao-de-codigo.md](spec/geracao-de-codigo.md), [navegacao.md](spec/navegacao.md)
- Data: 2026-12-30

### RN-011 Desenvolvimento assistido por IA

O site pode afirmar que Diego desenvolve com IA (Cursor e agentes) em Spec-Driven Development (GitHub Spec Kit), com a spec antes do código e cada mudança revisada, testada e aprovada por ele. Só um case realmente feito assim recebe essa frase. O texto não diz que a IA dispensa a revisão humana, e cada tecnologia citada num case precisa existir no projeto real.

- SPEC: [site-publico.md](spec/site-publico.md)

### RN-012 Stack desta página no rodapé

O rodapé afirma como esta página foi feita: `Feito com PHP, Tailwind CSS, JavaScript e Gemini` em `/`, e `Built with PHP, Tailwind CSS, JavaScript and Gemini` em `/en/`. A lista é a stack do site público. Não cita Drupal, React, Python, FastAPI nem outra tecnologia da carreira que o runtime desta home não usa.

- SPEC: [site-publico.md](spec/site-publico.md)

### RN-013 Barreira do material privado

Plano de carreira, baseline, monitoramento de mercado e regras de assistente externo ficam fora do site, do Git rastreado e do runtime público. A pasta `specs/` permanece ignorada. `docs/`, HTML, metadado, `llms.txt` e a instrução do hero não copiam esse material. A home não ganha painel, login nem chave desse assistente. Ação externa desse assistente, quando usada, exige autorização pontual.

- SPEC: [seguranca.md](spec/seguranca.md), [agentes.md](spec/agentes.md)
- Data: 2026-12-30
