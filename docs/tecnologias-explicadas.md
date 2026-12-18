# Guia de Tecnologias do Site

Resumo prático de todas as tecnologias e termos exibidos na seção **Tecnologias** do site (`includes/site-config.php` e `includes/skills.php`), pensado para consulta rápida — inclusive para o que é implementado com apoio do Cursor enquanto você acompanha e aprova.

---

## 1. Base PHP & Drupal

- **PHP**: Linguagem de programação voltada para a web que roda no servidor (backend). É a base do Drupal e do próprio portfólio.
- **Drupal**: CMS (sistema de gerenciamento de conteúdo) e framework em PHP usado para portais, intranets e sistemas corporativos complexos.
- **Composer**: Gerenciador de dependências do PHP. Instala e controla as versões das bibliotecas e módulos que o projeto usa (semelhante ao `npm` no JavaScript).
- **Drush**: Ferramenta de linha de comando (CLI) do Drupal. Permite limpar cache, rodar atualizações de banco, exportar configurações e executar tarefas administrativas pelo terminal.
- **Clean Architecture**: Forma de organizar o código separando regras de negócio de detalhes externos (banco de dados, framework, interface), para o sistema ficar mais fácil de manter e evoluir.
- **APIs REST**: Padrão de comunicação entre sistemas pela web usando HTTP (`GET`, `POST`, `PUT`, `DELETE`) e geralmente JSON. Permite que um backend converse com um app mobile, outro site ou serviço externo.

---

## 2. IA em produção

- **LangGraph**: Biblioteca em Python (da mesma família do LangChain) para montar fluxos de agentes de IA como um grafo de etapas e decisões — útil quando a IA precisa seguir passos controlados, consultar ferramentas ou voltar atrás.
- **OpenAI**: Empresa criadora dos modelos GPT (como GPT-4o / GPT-4.1). No backend, é consumida via API para gerar respostas, classificar texto ou executar ações.
- **Anthropic**: Empresa criadora dos modelos Claude. Também consumida via API, muito usada para raciocínio, escrita e código.
- **Failover**: Mecanismo de contingência. Se um provedor de IA (por exemplo, OpenAI) ficar fora do ar ou der erro/limite, o sistema troca automaticamente para outro (por exemplo, Anthropic) sem derrubar o atendimento.
- **RAG** (*Retrieval-Augmented Generation*): Técnica em que o sistema busca informações reais em uma base de dados/documentos **antes** de pedir a resposta para a IA. Reduz "alucinações" porque a IA responde com base no conteúdo recuperado.
- **Streaming**: Envio da resposta da IA aos poucos (palavra por palavra, conforme é gerada), em vez de esperar o texto inteiro ficar pronto. Dá sensação de velocidade para quem está no chat.

---

## 3. Backend

- **FastAPI**: Framework moderno em Python para criar APIs web rápidas. Gera documentação automática (Swagger/OpenAPI) e usa tipagem do Python para validar dados.
- **PostgreSQL**: Banco de dados relacional robusto e muito usado em produção. Guarda tabelas, relacionamentos, transações e também suporta JSON e buscas vetoriais (muito usado com RAG).
- **Redis**: Banco de dados em memória (muito rápido). Usado para cache, sessões, filas de tarefas e controle de limite de requisições (*rate limit*).
- **SQLModel**: Biblioteca em Python que une SQLAlchemy (banco de dados) e Pydantic (validação). Permite definir uma tabela do banco e o modelo de dados da API no mesmo lugar.
- **Pydantic**: Biblioteca de validação de dados em Python. Garante que o que chega e sai da API tem o tipo e o formato esperados (ex.: e-mail válido, número inteiro, campo obrigatório).
- **RBAC** (*Role-Based Access Control*): Controle de acesso baseado em papéis/perfis (ex.: admin, vendedor, cliente). Define o que cada perfil pode ver ou fazer no sistema.

---

## 4. Interface

- **Next.js**: Framework baseado em React para criar aplicações web completas. Cuida de rotas, renderização no servidor (SSR), performance e estrutura do projeto front-end.
- **React**: Biblioteca JavaScript para construir interfaces divididas em componentes reutilizáveis (botões, cards, formulários) que se atualizam quando os dados mudam.
- **TypeScript**: JavaScript com tipagem estática. Avisa erros de tipo antes mesmo do código rodar, deixando projetos maiores mais seguros de alterar.
- **Tailwind** (*Tailwind CSS*): Framework de CSS baseado em classes utilitárias (como `p-6`, `text-white`, `rounded-xl`). Permite estilizar direto no HTML/JSX sem ficar criando dezenas de arquivos CSS separados.
- **Zod**: Biblioteca de validação de dados em TypeScript (o equivalente ao Pydantic no mundo JS/TS). Valida formulários e respostas de API em tempo de execução.

---

## 5. Plataforma

- **Docker**: Ferramenta que empacota a aplicação e tudo o que ela precisa em *containers*. Garante que o sistema rode igual na máquina local e no servidor de produção.
- **Nginx**: Servidor web e proxy reverso muito rápido. Fica na frente da aplicação recebendo o tráfego HTTP/HTTPS, servindo arquivos estáticos e encaminhando requisições para o backend.
- **OpenTelemetry**: Padrão aberto de observabilidade. Coleta *traces* (caminho de uma requisição ponta a ponta), métricas e logs para entender onde o sistema está lento ou falhando.
- **Sentry**: Ferramenta de monitoramento de erros. Quando acontece uma exceção no backend ou no front-end em produção, ela captura o erro, o contexto e avisa a equipe.
- **Playwright**: Ferramenta de testes automatizados ponta a ponta (E2E). Abre um navegador real (Chromium, Firefox, WebKit) e simula um usuário clicando, preenchendo formulários e verificando a tela.
- **pytest**: Framework de testes automatizados em Python. Usado para testar regras de negócio, funções e endpoints da API de forma rápida e repetível.

---

## 6. Spec-Driven Development & Como eu entrego

Termos que aparecem logo abaixo dos 5 cards na seção **Tecnologias** (`includes/skills.php`):

- **Cursor**: Editor de código (IDE) com agentes de IA integrados. Lê o repositório, propõe edições, roda comandos e implementa código sob sua supervisão.
- **IDEs com IA**: Categoria de editores modernos (como Cursor, Windsurf, VS Code com Copilot) onde agentes de IA ajudam a planejar, escrever e revisar código.
- **SDD** (*Spec-Driven Development*): Desenvolvimento guiado por especificação. Em vez de sair pedindo código solto para a IA, primeiro se escreve o que o sistema deve fazer e só depois o agente implementa.
- **SPEC** (*Especificação*): Documento que descreve o comportamento esperado, regras e critérios de aceite. Serve como contrato entre você e o agente de IA.
- **Cursor e skills**: *Skills* são instruções reutilizáveis em arquivos Markdown que ensinam o agente do Cursor a executar fluxos específicos (como planejar, especificar ou revisar código) sempre do mesmo jeito.
- **Vitest**: Framework de testes automatizados para JavaScript/TypeScript (equivalente ao `pytest` no front-end). Testa componentes e funções rapidamente.
- **GitHub Spec Kit**: Conjunto de templates e comandos usados para estruturar o fluxo de SDD (`spec.md`, `plan.md`, `tasks.md`) dentro do repositório.
