# 001 — Tirar a promessa de alta segurança do texto público

- **Status:** TODO
- **Commit de referência:** `c86a613ba` (a árvore de trabalho já tem outras mudanças; a fonte da verdade é o arquivo no disco, não o `git show` desse commit)
- **Escopo:** copy pública. Sem mudança de layout, cache, menu ou contato.

## Por que

Diego usa Drupal. Drupal é um CMS com modelo de segurança próprio. Ele não tem formação para garantir segurança e não quer que o site apresente isso como especialidade.

Hoje o visitante lê “Drupal para alta segurança”, “Drupal · Alta Segurança” e “Permissão, auditoria e chave no servidor”. A instrução do modelo no hero repete “Permissions, audit, and secrets on the server”. Um agente externo que lê `llms.txt` afirma o mesmo.

A frase some do que o visitante e um agente podem afirmar. Drupal continua como base de CMS e arquitetura, ao lado de PHP.

## Fora de escopo

Não tocar:

- Headers HTTP, `docs/spec/seguranca.md`, `docs/adr/0004-gemini-so-no-servidor.md`, `docs/adr/0007-borda-apache.md`. “Headers de segurança” e “Configurações de segurança do PHP” em `index.php` são controle do servidor, não promessa pessoal.
- A frase “A inovação precisa de uma fundação à prova de falhas.”
- Números 21 e 15, pós-graduação, contato, menu, `og:title`, keywords.
- `assets/js/sw.js` e `CACHE_VERSION`. O HTML é network-first. Não bumpar cache.
- `_arquivos/linkedin/` e qualquer texto do LinkedIn. O perfil não está neste repositório.
- Ícones em `includes/icons.php`. Só troca a chamada em `about.php`. O path `shield-check` pode ficar definido.
- Não fazer commit. Não dar push. Não reverter arquivo com `git checkout` ou `git restore`.

A árvore já está suja em `assets/js/code-generator.js`, `assets/js/sw.js`, `docs/adr/0006-pwa-com-cache-versionado.md`, `docs/regras-de-negocio.md`, `docs/spec/entrega.md`, `docs/spec/geracao-de-codigo.md` e `index.php`. Em arquivo sujo, edite só as linhas deste plano.

## Voz

Frases curtas, em pt-BR, como o hero atual. Não inventar especialidade nova. Reusar texto que já está na página. PHP continua na frente da meta description (`Dev Sênior em PHP`). O `og:title` atual permanece.

## Passos

### 1. Hero — `includes/hero.php`

Trocar o parágrafo que hoje é:

```html
Com base sólida em <span class="text-gold-metallic font-bold">PHP</span> e <span class="text-gold-metallic font-bold">Drupal</span> para sistemas de <span class="text-gold-metallic font-bold">alta segurança</span>, escalabilidade e responsabilidade em produção.
```

por:

```html
Com base sólida em <span class="text-gold-metallic font-bold">PHP</span> e <span class="text-gold-metallic font-bold">Drupal</span>, com escalabilidade e responsabilidade em produção.
```

Trocar o chip:

```html
<span class="font-mono text-sm">Drupal · Alta Segurança</span>
```

por:

```html
<span class="font-mono text-sm">Drupal · Arquitetura</span>
```

Não mexer nos chips `PHP · Clean Architecture`, `FastAPI + LangGraph` e `Next.js / TypeScript`.

### 2. Cartão Sobre — `includes/about.php`

O primeiro cartão usa `icon('shield-check', ...)`, título `Responsabilidade` e texto `Permissão, auditoria e chave no servidor.`

Trocar a chamada do ícone para `list-checks` (já existe em `includes/icons.php`, ainda sem uso). Manter a `class` e o `style`.

Manter o título `Responsabilidade`. Trocar o parágrafo por `Do desenho ao deploy.` Essa frase já está na filosofia da mesma seção. Não é promessa nova.

### 3. Meta e rodapé

`index.php`, variável `$metaDescription`. Hoje:

```php
$metaDescription = 'Dev Sênior em PHP, Inteligência Artificial, Python e React. 21 anos em tecnologia e 15 em engenharia, com Drupal para alta segurança.';
```

Fica:

```php
$metaDescription = 'Dev Sênior em PHP, Inteligência Artificial, Python e React. 21 anos em tecnologia e 15 em engenharia, com base em PHP e Drupal.';
```

`$ogDescription` continua apontando para `$metaDescription`. Não alterar `$ogTitle` nem `$metaKeywords`.

`manifest.json`, campo `description`, o mesmo texto novo da meta description.

`includes/footer.php`. Hoje o trecho termina em `base em Drupal para alta segurança.` Fica `base em Drupal.` Os `<span>` de IA, Python, React e Drupal permanecem.

### 4. O que um agente externo pode dizer

`llms.txt`, a citação da linha 3. Hoje termina em `Base em PHP e Drupal para sistemas de alta segurança.` Fica `Base em PHP e Drupal.` O resto do arquivo fica.

`includes/site-config.php`, dentro de `$systemInstruction`, apagar a frase `Permissions, audit, and secrets on the server describe how he operates.` A frase anterior sobre sistema bem desenhado fica.

No mesmo bloco `Key Facts`, acrescentar uma linha:

```text
- NEVER claim that Diego guarantees system security, holds a security certification, or specializes in security. Drupal is CMS and architecture experience. If asked, say Drupal is a platform with its own security model and that he does not offer a guarantee.
```

Não alterar `$bioText`. Ele já não promete segurança.

### 5. Regra e SPEC, no mesmo diff

`docs/regras-de-negocio.md`, RN-002, depois do parágrafo da fronteira atual (IA, Python e React, com base em PHP e Drupal), acrescentar:

```markdown
O site não apresenta Diego como especialista em segurança e não afirma que ele garante a segurança de um sistema. Drupal entra como experiência de CMS e arquitetura. A expressão "alta segurança" não aparece no texto visível, nos metadados, em `llms.txt` nem na instrução do modelo.
```

Não criar RN nova. Atualizar `Data de referência` no topo para o dia da edição. Se a edição for em 16 de dezembro de 2026, o valor continua `2026-12-16`.

`docs/spec/site-publico.md`:

- Atualizar `Data` para o mesmo dia.
- Em “Texto que a página sustenta”, acrescentar: Drupal é a base de CMS, junto com PHP. A página não diz que Diego garante segurança e não usa a expressão “alta segurança”.
- Nos critérios de aceite, acrescentar: o HTML da home não contém `alta segurança` nem `Alta Segurança`. O cartão Responsabilidade não contém `auditoria`.

`docs/spec/agentes.md`:

- Atualizar `Data` para o mesmo dia.
- Trocar o item `Base em PHP e Drupal para sistemas de alta segurança.` por `Base em PHP e Drupal.`
- Acrescentar: o resumo não atribui a Diego garantia ou especialização em segurança.

Não criar ADR. Isto é promessa pública, não decisão técnica.

## Pronto quando

Na raiz do repositório, estes comandos:

```powershell
rg -n -i "alta seguran" index.php includes manifest.json llms.txt docs/spec
rg -n "Permissão, auditoria|Permissions, audit" includes
php -l index.php
php -l includes/hero.php
php -l includes/about.php
php -l includes/footer.php
php -l includes/site-config.php
```

Resultado esperado:

- O primeiro `rg` não imprime linha. `docs/regras-de-negocio.md` pode citar `"alta segurança"` uma vez, como proibição, e não entra nesse comando.
- O segundo `rg` não imprime linha.
- Cada `php -l` termina com `No syntax errors detected`.

Conferência manual do HTML gerado por `php index.php` (ou a home no DDEV):

- O hero ainda mostra `Dev Sênior`, `21`, `15`, `PHP` e `Drupal`.
- A meta description começa com `Dev Sênior em PHP`.
- `og:title` ainda contém `PHP`.
- O chip do Drupal lê `Drupal · Arquitetura`.
- A filosofia “fundação à prova de falhas” continua na seção Sobre.

## Se acontecer isto, pare

- A expressão `alta segurança` aparecer numa SPEC ou ADR que descreve header HTTP, `.htaccess` ou segredo no servidor. Não reescreva esse arquivo. Relate o caminho e pare.
- `php` não existir no PATH. Não instale PHP. Rode os `rg` e relate que a checagem de sintaxe ficou pendente.
- A linha citada não existir mais no arquivo. Não procure um sinônimo para apagar. Relate o que encontrou e pare.

## Manutenção

Quem escrever copy nova olha a RN-002 antes. `llms.txt` e `$systemInstruction` andam juntos com o hero: os três dizem a mesma coisa sobre Drupal. O ícone `shield-check` ficou sem chamada; não reutilize esse ícone num texto sobre Diego.
