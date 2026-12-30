# Documentação

Mapa do que o repositório é hoje. As regras de negócio são a fonte única do que uma alteração importante precisa atualizar. Os ADRs registram decisões já visíveis no código. As SPECs descrevem o comportamento vigente. A pasta `specs/` guarda especificações de feature no formato Spec Kit.

| Pasta | O que contém |
| --- | --- |
| [regras-de-negocio.md](regras-de-negocio.md) | Regras vigentes (RN-001 a RN-013). Alteração importante entra aqui no mesmo diff. Fonte única |
| [adr/](adr/README.md) | Decisões de arquitetura (ADR-0001 a ADR-0013) |
| [spec/](spec/README.md) | Comportamento do site em produção |
| [tecnologias-explicadas.md](tecnologias-explicadas.md) | Explicação breve de cada tecnologia exibida na seção Tecnologias do site |
| [../specs/001-unified-projects-submenu/](../specs/001-unified-projects-submenu/spec.md) | Feature do menu **Projetos**. O header e o JS já renderizam `children`; `getNavLinks()` ainda devolve lista plana e `projeto.php` não existe |

Data de referência do código: 2026-12-30.

## Como ler

1. [Regras de negócio](regras-de-negocio.md) antes de mudar promessa, contato, menu, segredo ou texto público.
2. [SPEC do site público](spec/site-publico.md) para o que o visitante vê.
3. O ADR ligado no rodapé de cada SPEC, quando a regra existir por uma decisão e não só por um detalhe de tela.
4. `specs/001-…` só quando o assunto for o submenu unificado. O [estado no código](spec/navegacao.md#estado-em-relacao-a-specs001) está na SPEC de navegação.
