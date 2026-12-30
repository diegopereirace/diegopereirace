# SPEC: Descoberta para agentes

- **Status:** Vigente
- **Data:** 2026-12-30
- **ADRs:** [0008](../adr/0008-texto-publico-sem-confidencial.md), [0010](../adr/0010-descoberta-para-agentes.md)

## Objetivo

Um agente que busca o site obtém um resumo curto e estável, sem confundir HTML da home com arquivo de descoberta ausente.

## `llms.txt`

Fica na raiz e responde `200` como texto. O conteúdo afirma:

- Diego Pereira, dev sênior em PHP e Drupal, com 21 anos em tecnologia e 15 em engenharia de software.
- Fronteira atual: IA, Python e React. Não se afirma senioridade nessas áreas.
- Formação: pós-graduação em Análise, Projeto e Gerência de Sistemas.
- Atuação remota só como modo de trabalho.
- Experiência de produto com IA conversacional: FastAPI, LangGraph e Next.js, regras no backend e failover entre provedores.
- Cases pelo tipo de solução, sem cliente.
- Links: `https://diegopereirace.com.br/`, `https://diegopereirace.com.br/en/`, `https://linkedin.com/in/diegopereirace`, `mailto:diegopereirace@gmail.com`.

Não cita cliente, produto interno nem o número de WhatsApp. O WhatsApp está no rodapé da home, não neste resumo. O resumo não atribui a Diego garantia ou especialização em segurança.

## `/.well-known/ard.json`

JSON com `specVersion` `0.91`. O host é “Diego Pereira” e a documentação é a home. A única entrada aponta `https://diegopereirace.com.br/llms.txt` como `text/markdown`, descrito como “dev sênior em PHP e Drupal, atuação remota, com IA, Python e React”, com a versão em inglês em `/en/`, e consultas de exemplo sobre identidade, FastAPI/LangGraph e contato.

## Ausência

Se `llms.txt` ou `.well-known/ard.json` não forem arquivo no disco, o Apache responde 404. Não reescreve para `index.php`.

## O que o agente não deve tratar como ficha vigente

| Fonte | Motivo |
| --- | --- |
| Texto que trate Drupal 11 como aplicação no ar | O runtime público é o PHP de `index.php`. Ver [ADR-0001](../adr/0001-site-php-sem-cms.md) |
| `metadata.json` | Descreve “PHP and Drupal specialist” e não lista a fronteira atual de IA |
| `specs/001-…` | Requisitos do submenu, não o menu renderizado. Ver [navegacao.md](navegacao.md) |
| Qualquer `*.md` via crawl | `robots.txt` pede `Disallow: /*.md$` |

As SPECs em `docs/spec/` são o contrato interno do repositório. O resumo público para agente continua sendo `llms.txt`.

## Critérios de aceite

1. `GET /llms.txt` devolve o Markdown e não a home.
2. `GET /.well-known/ard.json` devolve o JSON e o `url` da entrada é o `llms.txt` absoluto.
3. Remover o arquivo do disco (sem apagar a regra) faz essa URL responder 404.
4. O texto de `llms.txt` não contém nome de cliente nem de produto confidencial.
5. `llms.txt` cita formação, cases pelo tipo, atuação remota e `/en/`, e não contém WhatsApp.

## Fora de escopo

`llms-full.txt`, feed, ou espelhar estas SPECs numa URL pública.
