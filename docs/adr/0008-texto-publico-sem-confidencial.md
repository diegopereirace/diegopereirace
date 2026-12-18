# ADR-0008: Texto público não cita cliente nem produto interno

- **Status:** Aceito
- **Data:** 2026-12-18

## Contexto

O portfólio fala de capacidade (IA em produção, FastAPI, LangGraph, Next.js, PHP, Drupal) e de tempo de carreira. Parte do trabalho real tem cliente, produto, vertical e regra interna que não podem aparecer no HTML nem numa resposta gerada no hero.

## Decisão

Copy visível, meta description, `llms.txt` e a `$systemInstruction` descrevem engenharia e trajetória. A instrução do modelo proíbe nome de cliente, de produto, de persona, vertical de negócio, detalhe de regra interna e gateway de pagamento. Também proíbe convite de venda.

Números públicos fixos: 21 anos em tecnologia, 15 em engenharia de software, pós-graduação em Análise, Projeto e Gerência de Sistemas. Contato público: `diegopereirace@gmail.com`.

Os cases da seção `#projects` da home seguem a mesma regra: tipo de solução e stack, sem cliente e sem setor que identifique cliente.

## Consequências

- Um case com nome real precisa de página e rótulo próprios, revisados antes de entrar no menu. A feature `specs/001` ainda não está ligada na config. Ver ADR-0009.
- O gerador pode inventar um exemplo genérico. Não pode ser instruído com fato confidencial para “ficar mais rico”.
- `metadata.json` ainda diz “PHP and Drupal specialist” e está atrás do texto vigente da home.

## Evidência

- `$systemInstruction` em `includes/site-config.php`.
- Textos em `includes/hero.php`, `includes/about.php`, `includes/skills.php`, `includes/projects.php`, `includes/footer.php`.
- `llms.txt`.
