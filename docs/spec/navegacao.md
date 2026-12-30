# SPEC: Navegação

- **Status:** Vigente
- **Data:** 2026-12-30
- **ADRs:** [0002](../adr/0002-conteudo-declarado-em-php.md), [0009](../adr/0009-menu-capaz-de-submenu.md)

## Objetivo

O visitante alcança as seções da home, o portfólio Python e o contato a partir de um único menu, no desktop e no mobile.

## Config vigente

`index.php` e `en.php` chamam `getNavLinks($locale)`. A lista em `/`, nesta ordem:

| Rótulo | Destino | Notas |
| --- | --- | --- |
| Home | `#home` | |
| Sobre | `#about` | |
| Skills | `#skills` | |
| Projetos | `#projects` | Âncora simples, sem `children` |
| Python para Análise de Dados | `https://huggingface.co/spaces/diegopereirace/portfolio-py` | Nova aba |
| CONTATO | `#contact` | `primary: true` |

Em `/en/` os rótulos equivalentes são Home, About, Skills, Projects, Python for Data Analysis e CONTACT. O prefixo das âncoras é vazio nas duas homes.

O controle de idioma fica no cabeçalho, fora desses seis destinos: `EN` leva a `/en/` e `PT` leva a `/`. Não conta como sétimo item do menu.

A marca no header e no rodapé aponta para a home do locale atual. `/portfolio-py` e `/portfolio-py/` respondem 301 para `https://huggingface.co/spaces/diegopereirace/portfolio-py`. O item do menu usa essa mesma URL.

## Desktop (`min-width: 1024px`)

- A navegação horizontal fica visível. O botão hambúrguer fica oculto.
- Clique numa âncora rola até o alvo (`block: start`). Com movimento permitido a rolagem é suave; com `prefers-reduced-motion: reduce` o salto é imediato. O título da seção fica abaixo do cabeçalho fixo.
- Com scroll acima de 20px o header ganha fundo, blur e borda. No topo volta a ser transparente.
- Uma barra dourada de 2px no rodapé do header acompanha a rolagem. Com movimento reduzido ela some.
- No hover e no foco, o item do menu ganha um sublinhado que cresce. A seção atual permanece sublinhada.
- Item `primary` usa peso e cor de destaque.

## Mobile

- O botão hambúrguer controla `#mobile-menu` (`aria-expanded`, rótulo abre/fecha). Os três traços viram X ao abrir. Com movimento reduzido a troca é imediata. Com o controle de idioma no cabeçalho, o hambúrguer permanece visível em viewport de 320 px.
- Aberto, um cartão aparece abaixo do header, com margem lateral. A página fica atrás, escurecida e com blur. O header permanece visível e opaco. O scroll do body trava.
- Com movimento permitido, o fundo entra em fade curto, o cartão desce 8px e os itens entram em sequência. Com `prefers-reduced-motion: reduce`, o cartão aparece na hora.
- Link com classe `mobile-link` fecha o painel. CONTATO / CONTACT é botão verde de largura total no rodapé do cartão. Link http(s) mostra ícone de saída e o nome acessível termina com “abre em nova aba” ou “opens in a new tab”.
- Escape ou toque no fundo fecha o painel. Escape devolve o foco ao botão.

## Seção atual na home

Com script, exatamente um item entre Home, Sobre/About, Skills, Projetos/Projects e CONTATO/CONTACT fica marcado nas duas barras, a desktop e a do menu mobile. No topo é Home. Depois, é a seção cuja borda superior já cruzou a linha logo abaixo do cabeçalho fixo. O item do Hugging Face não é seção atual. O link marcado expõe `aria-current="true"`. Sem script, as âncoras seguem utilizáveis e nenhuma marca é obrigatória.

No desktop, o item do Hugging Face mostra ícone de saída e o nome acessível termina com “abre em nova aba” em `/` e “opens in a new tab” em `/en/`, como no mobile.

## Submenu, quando a config tiver `children`

O renderer já implementa o contrato abaixo. A config vigente não envia `children`, então estes controles não aparecem.

- O pai é `<button>`, sem navegação.
- Desktop: painel abre por hover, por foco dentro do grupo e por Enter, Espaço ou clique. Escape fecha e devolve o foco ao botão. `aria-expanded` acompanha o estado forçado pelo teclado.
- Mobile: o pai abre e fecha um accordion e não fecha o drawer. O filho com `mobile-link` fecha o drawer.
- Filho `external` abre nova aba, com ícone e nome acessível. `badge` sai como texto secundário. `active` pinta o pai e o filho.
- Cruzar o breakpoint de 1024px fecha flyout, accordion e drawer.

## Estado em relação a specs/001

[`specs/001-unified-projects-submenu/spec.md`](../../specs/001-unified-projects-submenu/spec.md) pede um pai **Projetos** com dois filhos e uma página `projeto.php`. O header e `assets/js/main.js` já desenham esse pai quando `children` existe. `getNavLinks()` ainda devolve a tabela desta SPEC: o item **Projetos** vigente é âncora para `#projects` na home, não o pai com submenu. `projeto.php` não está no repositório. O `tasks.md` da feature marca as tarefas como concluídas; isso não descreve o menu que a home renderiza.

## Critérios de aceite

1. Em viewport ≥ 1024px a home mostra os seis rótulos da tabela. **Projetos** é link para `#projects`, não botão de submenu.
2. “Python para Análise de Dados” em `/` e “Python for Data Analysis” em `/en/` abrem o Space do Hugging Face em nova aba.
3. CONTATO / CONTACT rola até `#contact`.
4. Em viewport &lt; 1024px os mesmos destinos aparecem só depois de abrir o hambúrguer, num cartão abaixo do header, e o painel fecha ao escolher um link ou ao tocar o fundo.
5. Escape com o painel aberto fecha e foca o botão.
6. Redimensionar a janela não deixa o painel mobile visível no desktop.
7. Ao rolar a home, a marca de seção segue Home, Sobre/About, Skills, Projetos/Projects e CONTATO/CONTACT na barra larga e no menu mobile. O item do Hugging Face não recebe `aria-current`.
8. Com movimento reduzido, o clique numa âncora chega sem deslize e o título permanece visível abaixo do cabeçalho.
9. O controle de idioma aparece no cabeçalho, fora do menu, no desktop e no celular com o menu fechado.
10. Em viewport de 320 px o hambúrguer permanece visível no cabeçalho, ao lado do controle de idioma.

## Fora de escopo

Estado ativo de página interna, badge “Em andamento” e o case em `projeto.php`. Continuam requisitos da feature 001, não deste comportamento vigente.
