class CodeGenerator {
    constructor() {
        this.isGenerating = false;
        this.currentCode = null;
        this.modelCandidates = [
            'models/gemini-2.5-flash',
            'models/gemini-1.5-pro',
            'models/gemini-1.5-flash'
        ];
        this.currentModelIndex = 0;
        this.currentLanguageType = 'php';
        this.languageFilenames = {
            php: 'PHP desta vez',
            python: 'Python desta vez',
            typescript: 'TypeScript desta vez'
        };
        this.quotaCooldownKey = 'diego_code_gen_quota_until';
        this.requestTimeoutMs = 12000;

        this.init();
    }

    init() {
        this.generateCode();
    }

    async generateCode() {
        if (this.isGenerating) {
            console.warn('Geração em andamento');
            return;
        }

        this.isGenerating = true;

        this.currentLanguageType = this.pickLanguageType();
        this.updateTerminalFilename();

        // Quota Gemini free-tier: não martela a API a cada refresh
        if (this.isQuotaCooldownActive()) {
            console.warn('Quota Gemini em cooldown — fallback local');
            this.displayFallbackCode();
            this.isGenerating = false;
            return;
        }

        this.showLoading();

        try {
            const prompt = this.getPrompt();
            const endpoint = this.getCurrentModelEndpoint();
            const code = await this.callGeminiAPI(prompt, endpoint);

            this.currentCode = code;
            this.displayCode(code);
            console.info('Plano A: API OK');
            this.updateTimestamp();
        } catch (error) {
            if (this.isQuotaError(error)) {
                this.startQuotaCooldown(error);
                this.handleModelFailure(error);
            }
            if (this.isRecoverableApiError(error)) {
                console.warn('API indisponível, usando fallback');
                this.displayFallbackCode();
            } else {
                console.error('Erro ao gerar código:', error);
                this.handleModelFailure(error);
                this.displayErrorMessage();
            }
        } finally {
            this.isGenerating = false;
            this.hideLoading();
        }
    }

    pickLanguageType() {
        const types = ['php', 'python', 'typescript'];
        return types[Math.floor(Math.random() * types.length)];
    }

    pickFresh(list, storageKey) {
        let last = -1;
        try {
            const raw = sessionStorage.getItem(storageKey);
            last = raw === null ? -1 : Number(raw);
        } catch {
            last = -1;
        }
        if (!Number.isInteger(last) || last < 0) {
            last = -1;
        }
        let index = Math.floor(Math.random() * list.length);
        if (list.length > 1 && index === last) {
            index = (index + 1) % list.length;
        }
        try {
            sessionStorage.setItem(storageKey, String(index));
        } catch {
            // sem sessionStorage a visita segue com o sorteio desta carga
        }
        return list[index];
    }

    scenes() {
        return [
            {
                titulo: 'Pix que não cai',
                situacao: 'A pessoa garante que manda o pix. Há três estados e nenhum é o dinheiro na conta. Cada estado tem uma desculpa curta e diferente.',
                estrutura: 'enum com três cases e match. Os três braços atrasam, com frases distintas.',
                nomePhp: 'pixACaminho',
                nomePy: 'pix_a_caminho',
                nomeTs: 'PixACaminho'
            },
            {
                titulo: 'Áudio longo no zap',
                situacao: 'Chegou um áudio de vários minutos. A resposta certa, nos dois caminhos, é pedir texto. O conteúdo do áudio não muda a decisão.',
                estrutura: 'O argumento entra e os dois ramos devolvem a mesma ideia: manda texto.',
                nomePhp: 'ouvirAudio',
                nomePy: 'ouvir_audio',
                nomeTs: 'OuvirAudio'
            },
            {
                titulo: 'Senha nova que já foi usada',
                situacao: 'A senha cumpriu símbolo, número e maiúscula. O site recusa assim mesmo, dizendo que já era conhecida. A senha fraca também não passa.',
                estrutura: 'Uma checagem de força. O caminho forte é que leva a desculpa de senha repetida.',
                nomePhp: 'senhaNova',
                nomePy: 'senha_nova',
                nomeTs: 'SenhaNova'
            },
            {
                titulo: 'Retrospectiva de dezembro',
                situacao: 'Fim de ano. A pessoa não abriu o app. Mesmo assim a retrospectiva entrega um número enorme de minutos ouvidos.',
                estrutura: 'Padrão com abriu falso e minutos altíssimos. O ramo que não abriu é o que ganha o prêmio.',
                nomePhp: 'retrospectiva',
                nomePy: 'retrospectiva',
                nomeTs: 'Retrospectiva'
            },
            {
                titulo: 'Quarenta graus e um casaquinho',
                situacao: 'Verão. Quanto mais quente, mais a previsão manda levar casaquinho. O calor não muda o conselho.',
                estrutura: 'match pela temperatura. O braço mais quente é o do casaquinho.',
                nomePhp: 'oQueVestir',
                nomePy: 'o_que_vestir',
                nomeTs: 'OQueVestir'
            },
            {
                titulo: 'Discursou mutado',
                situacao: 'Na call, o microfone estava aberto e mesmo assim ninguém ouviu. Abrir depois também já perdeu a frase.',
                estrutura: 'match no booleano. O ramo true é o discurso que ninguém ouviu.',
                nomePhp: 'discursar',
                nomePy: 'discursar',
                nomeTs: 'Discursar'
            },
            {
                titulo: 'Legenda que troca a palavra',
                situacao: 'A pessoa falou uma coisa cotidiana e a legenda automática escreveu outra, parecida e absurda. A frase mostra o que foi dito e o que apareceu.',
                estrutura: 'Troca de palavra (replace ou dicionário) visível no código. O return lê os dois lados.',
                nomePhp: 'legenda',
                nomePy: 'legenda',
                nomeTs: 'Legenda'
            },
            {
                titulo: 'Ata da reunião vazia',
                situacao: 'Ninguém entrou na reunião. A IA mesmo assim devolve decisão, prazo e um responsável. Se tiver gente, a ata inventa do mesmo jeito.',
                estrutura: 'Lista de presentes. Lista vazia ainda produz uma ata completa.',
                nomePhp: 'ata',
                nomePy: 'ata',
                nomeTs: 'Ata'
            },
            {
                titulo: 'QR do cardápio',
                situacao: 'O QR promete o cardápio e abre outra coisa, o perfil do lugar. Os dois destinos estão no tipo e discordam.',
                estrutura: 'Tipo ou objeto com dois literais diferentes: o que promete e o que abre.',
                nomePhp: 'apontarQr',
                nomePy: 'apontar_qr',
                nomeTs: 'ApontarQr'
            },
            {
                titulo: 'Cancelei e virou pausa',
                situacao: 'A pessoa aperta cancelar. O app traduz isso para uma pausa que continua cobrando. Outro clique também não encerra.',
                estrutura: 'Mapa de clique para o que o app entendeu. Cancelar não aponta para encerrar.',
                nomePhp: 'cancelar',
                nomePy: 'cancelar',
                nomeTs: 'Cancelar'
            },
            {
                titulo: 'Você ainda está aí?',
                situacao: 'A pessoa só pausou para ler. O chat pergunta se ela foi embora. Uma pausa curtíssima também gera falta.',
                estrutura: 'Número de segundos com padrão já alto. Os dois ramos dão falta em quem estava presente.',
                nomePhp: 'aindaAi',
                nomePy: 'ainda_ai',
                nomeTs: 'AindaAi'
            },
            {
                titulo: 'Foto com dedo a mais',
                situacao: 'Pediu uma foto normal de uma pessoa. Veio com dedos a mais e muita confiança. A confiança não cai quando a conta dos dedos erra.',
                estrutura: 'Tipo ou checagem: quantidade de dedos diferente de cinco e confiança verdadeira.',
                nomePhp: 'retrato',
                nomePy: 'retrato',
                nomeTs: 'Retrato'
            },
            {
                titulo: 'Pedi sem cebola',
                situacao: 'O pedido foi sem cebola. Em todo estado do prato a cebola aparece do mesmo jeito. Falar ou não falar em cebola não muda o resultado.',
                estrutura: 'Booleano ou match. O ramo que pediu sem cebola é o que confirma que ela veio.',
                nomePhp: 'semCebola',
                nomePy: 'sem_cebola',
                nomeTs: 'SemCebola'
            },
            {
                titulo: 'Receita de vinte minutos',
                situacao: 'A receita promete vinte minutos. O forno leva cerca de duas horas. O número pequeno é que dispara a demora.',
                estrutura: 'Parâmetro com padrão 20. O ramo dos minutos curtos devolve as duas horas.',
                nomePhp: 'receita',
                nomePy: 'receita',
                nomeTs: 'Receita'
            },
            {
                titulo: 'Só mais um pedaço',
                situacao: 'A pessoa jura que é só mais um pedaço. A conta do prato já está em três. O um entra e sai maior.',
                estrutura: 'Número que entra como 1 e a frase devolve esse número mais dois.',
                nomePhp: 'soMaisUm',
                nomePy: 'so_mais_um',
                nomeTs: 'SoMaisUm'
            },
            {
                titulo: 'Açaí de granola',
                situacao: 'Pediu açaí. O copo veio de granola, banana e leite em pó, com um boato de açaí no fundo. A lista mostra o que ocupou o copo.',
                estrutura: 'Lista em que açaí é o último e o menor. O return lê a lista em voz alta.',
                nomePhp: 'acai',
                nomePy: 'acai',
                nomeTs: 'Acai'
            },
            {
                titulo: 'Foto do prato',
                situacao: 'No cardápio o prato é dourado e alto. Na mesa chegou menor e sem graça. Os dois retratos estão no tipo e não combinam.',
                estrutura: 'Tipo com dois literais: o do cardápio e o que chegou.',
                nomePhp: 'fotoDoPrato',
                nomePy: 'foto_do_prato',
                nomeTs: 'FotoDoPrato'
            },
            {
                titulo: 'Meia a meia',
                situacao: 'Pediu pizza meia portuguesa e meia mussarela. Chegou a pizza inteira de um sabor só. Os dois sabores pedidos não sobrevivem juntos.',
                estrutura: 'União ou lista dos dois sabores. O return entrega um sabor único.',
                nomePhp: 'meiaAMeia',
                nomePy: 'meia_a_meia',
                nomeTs: 'MeiaAMeia'
            },
            {
                titulo: 'Wifi que só funciona na calçada',
                situacao: 'Dentro de casa o wifi some. Na calçada do vizinho, voa. Sair de casa é o que devolve a internet.',
                estrutura: 'Booleano em casa. O ramo verdadeiro é o wifi que some.',
                nomePhp: 'wifiDeCasa',
                nomePy: 'wifi_de_casa',
                nomeTs: 'WifiDeCasa'
            },
            {
                titulo: 'Teclado que manda outra frase',
                situacao: 'A pessoa escreveu já cheguei. O teclado trocou por já te amo. A troca está visível no código.',
                estrutura: 'Troca de palavra visível. O return lê o que foi escrito e o que saiu.',
                nomePhp: 'autocorretor',
                nomePy: 'autocorretor',
                nomeTs: 'Autocorretor'
            },
            {
                titulo: 'Nuvem devolveu terça',
                situacao: 'Salvou o arquivo certo. A nuvem devolve a versão de terça. O nome salvo não muda o que volta.',
                estrutura: 'Parâmetro com o arquivo certo. O return entrega a versão antiga.',
                nomePhp: 'nuvem',
                nomePy: 'nuvem',
                nomeTs: 'Nuvem'
            },
            {
                titulo: 'Captcha do semáforo',
                situacao: 'Marcou que é humano e o site pede o semáforo de novo. Errar a figura deixa passar.',
                estrutura: 'Booleano sou humano. O ramo verdadeiro é o que pede de novo.',
                nomePhp: 'captcha',
                nomePy: 'captcha',
                nomeTs: 'Captcha'
            },
            {
                titulo: 'Backup do arquivo errado',
                situacao: 'Quem fez backup deixou o arquivo certo de fora. Quem não fez perdeu justamente o que prestava.',
                estrutura: 'Booleano fiz. Os dois ramos perdem o arquivo que importava.',
                nomePhp: 'backup',
                nomePy: 'backup',
                nomeTs: 'Backup'
            },
            {
                titulo: 'Um por cento e um vídeo de gato',
                situacao: 'Com um por cento o celular acha um vídeo de gato. Quase cheio, morre no meio do pix.',
                estrutura: 'match pela porcentagem. O braço mais vazio é o do vídeo. O mais cheio é o que morre.',
                nomePhp: 'bateria',
                nomePy: 'bateria',
                nomeTs: 'Bateria'
            },
            {
                titulo: 'Uma página virou romance',
                situacao: 'Pediu uma página. A impressora imprimiu um romance. Pedir várias devolve uma folha em branco.',
                estrutura: 'Número de páginas com padrão 1. O ramo do um é o romance.',
                nomePhp: 'impressora',
                nomePy: 'impressora',
                nomeTs: 'Impressora'
            },
            {
                titulo: 'Alarme no domingo',
                situacao: 'Marcou para segunda. Tocou no domingo, em volume de show. O dia pedido não é o dia que toca.',
                estrutura: 'Parâmetro com o dia certo. O return entrega o domingo.',
                nomePhp: 'alarme',
                nomePy: 'alarme',
                nomeTs: 'Alarme'
            },
            {
                titulo: 'Busca que abre outra vida',
                situacao: 'Buscou receita de bolo. O primeiro link é a vida de um desconhecido. O termo não escolhe o resultado.',
                estrutura: 'Parâmetro com a busca. O return entrega outra coisa.',
                nomePhp: 'busca',
                nomePy: 'busca',
                nomeTs: 'Busca'
            },
            {
                titulo: 'Bluetooth do vizinho',
                situacao: 'Escolheu a caixa da sala. O som saiu na caixa do vizinho. A escolha não manda no destino.',
                estrutura: 'Parâmetro com a caixa escolhida. O return entrega a do vizinho.',
                nomePhp: 'bluetooth',
                nomePy: 'bluetooth',
                nomeTs: 'Bluetooth'
            },
            {
                titulo: 'Baixou o contrato, abriu a viagem',
                situacao: 'Baixou o contrato. Abriu a foto da viagem antiga. O nome do arquivo não decide o que abre.',
                estrutura: 'Parâmetro com o arquivo pedido. O return abre outra coisa.',
                nomePhp: 'download',
                nomePy: 'download',
                nomeTs: 'Download'
            }
        ];
    }

    sceneBrief() {
        const scene = this.scene;
        return `Cena desta visita, e só esta: ${scene.titulo}
Situação: ${scene.situacao}
Estrutura obrigatória: ${scene.estrutura}

A frase final se lê em voz alta, em português do Brasil falado, como mensagem no grupo.
Quem nunca programou entende a piada. Quem programa vê a graça na estrutura.
No máximo 16 palavras na frase falada. Invente a frase. Não devolva a situação como texto pronto.
Código completo e fechado, com return. Não escreva o seed dentro do snippet.
Tom de mensagem em grupo de família: leve, sem palavrão e sem grosseria.

Humor leve que faz dizer putz: a frase se lê em voz alta e o resultado surpreende. Assunto do cotidiano, da comida, do momento ou da tecnologia do dia a dia, como wifi, teclado, bateria, nuvem ou impressora. Sem política, sem tragédia, sem marca como se fosse cliente.
Proibido: outra cena; currículo; anos de carreira; cargo; lista de stack; nome de cliente; aula; markdown.
Proibido repetir estas fórmulas: "ajusta só isso", "jurou que estava pronto", "ok sem ler", "outro botão", "uma rota e uma desculpa".
Não use estas palavras: token, re-render, endpoint, alucinação, RAG, MCP, vibecode.`;
    }

    updateTerminalFilename() {
        const el = document.getElementById('terminal-filename');
        if (el) {
            el.textContent = this.languageFilenames[this.currentLanguageType] || 'Código de exemplo';
        }
    }

    getPrompt() {
        this.scene = this.pickFresh(this.scenes(), 'diego_code_gen_scene');
        switch (this.currentLanguageType) {
            case 'python':
                return this.getPythonPrompt();
            case 'typescript':
                return this.getTypeScriptPrompt();
            default:
                return this.getPhpPrompt();
        }
    }

    getPhpPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet PHP 8 engraçado e fácil de ler, seed ${randomSeed}.

        ${this.sceneBrief()}

        - Máx 12 linhas; SEM <?php; SEM markdown
        - Função, enum ou classe pequena. Nome: ${this.scene.nomePhp}
        - PHP de verdade, na estrutura pedida: tipo, match, enum ou readonly
        - Sem comentário, ou no máximo 4 palavras que não explicam a piada
        - A frase do return tem no máximo 16 palavras e se lê em voz alta
        - Não entregue só um return solto se a cena pediu enum, match ou troca de palavra`;
    }

    getPythonPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet Python engraçado e fácil de ler, seed ${randomSeed}.

        ${this.sceneBrief()}

        - Máx 12 linhas; SEM markdown
        - Função, dataclass ou modelo pequeno. Nome: ${this.scene.nomePy}
        - typing ou dataclasses quando a estrutura pedir tipo, padrão ou lista
        - Sem comentário didático. Sem currículo
        - A frase se lê sozinha, em no máximo 16 palavras
        - Não entregue só um return solto se a cena pediu checagem, mapa ou lista`;
    }

    getTypeScriptPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet React/TypeScript engraçado e fácil de ler, seed ${randomSeed}.

        ${this.sceneBrief()}

        - Máx 12 linhas; SEM markdown; export function; Tailwind num <p>
        - O nome anuncia a cena: ${this.scene.nomeTs}
        - A graça mora no tipo, no literal ou no valor padrão, como a cena pediu
        - UMA frase no JSX, que se lê sozinha (máx 16 palavras)
        - Sem comentário, ou no máximo 4 palavras que não explicam a piada`;
    }

    getCurrentModelEndpoint() {
        return this.modelCandidates[this.currentModelIndex] || this.modelCandidates[0];
    }

    handleModelFailure(error) {
        if (this.shouldRotateModel(error) && this.currentModelIndex < this.modelCandidates.length - 1) {
            this.currentModelIndex += 1;
            console.warn(`Modelo indisponível. Próxima tentativa usará ${this.getCurrentModelEndpoint()}`);
        }
    }

    shouldRotateModel(error) {
        const message = error?.message || '';
        return /not found|unsupported|404|429|quota|rate limit|too many requests/i.test(message);
    }

    isQuotaError(error) {
        const message = error?.message || '';
        return /429|quota|rate limit|too many requests|exceeded your current quota/i.test(message);
    }

    isRecoverableApiError(error) {
        if (error?.name === 'AbortError' || error?.name === 'TimeoutError') {
            return true;
        }
        const message = error?.message || '';
        return /403|401|503|502|429|permission denied|not configured|suspended|quota|rate limit|too many requests|exceeded your current quota/i.test(message);
    }

    isQuotaCooldownActive() {
        try {
            const until = Number(sessionStorage.getItem(this.quotaCooldownKey) || 0);
            return until > Date.now();
        } catch {
            return false;
        }
    }

    startQuotaCooldown(error) {
        const message = error?.message || '';
        const match = message.match(/retry in ([\d.]+)\s*s/i);
        const seconds = match ? Math.ceil(Number(match[1])) : 60;
        const until = Date.now() + Math.max(20, seconds) * 1000;
        try {
            sessionStorage.setItem(this.quotaCooldownKey, String(until));
        } catch {
            // sessionStorage indisponível — só evita martelar nesta sessão de página
        }
        console.warn(`Quota Gemini: cooldown ~${seconds}s`);
    }

    async callGeminiAPI(prompt, endpoint = this.getCurrentModelEndpoint()) {
        try {
            const response = await fetch('/generate-code.php', {
                method: 'POST',
                priority: 'high',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    prompt,
                    model: endpoint,
                }),
                signal: this.requestSignal(this.requestTimeoutMs),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(`API Error: ${response.status} - ${data.error || 'Unknown error'}`);
            }

            if (!data.text) {
                throw new Error(`API Error: ${response.status} - ${data.error || 'Resposta inválida da API'}`);
            }

            let code = data.text.trim();
                
            // Remove markdown code blocks se existirem
            code = code.replace(/```(?:php|python|typescript|tsx|ts)?\n?/g, '').replace(/```\n?/g, '');
            code = code.replace(/^.*\b(?:random\.)?seed\s*\([^)]*\);?\s*$/gm, '').replace(/\n{3,}/g, '\n\n').trim();

            if (this.currentLanguageType === 'php') {
                code = this.sanitizePHPCode(code);
                if (!this.isCodeValid(code)) {
                    throw new Error('Código inválido detectado após sanitização');
                }
            }

            const rude = /\b(desgraça|porra|merda|caralho|bosta|puta|fod[ae]|cacete)\b/i;
            if (!code.trim() || !/\breturn\b/.test(code) || !this.isSnippetClosed(code) || rude.test(code)) {
                throw new Error('API Error: 502 - snippet incompleto');
            }
                
            return code;
        } catch (error) {
            if (error?.name !== 'AbortError' && error?.name !== 'TimeoutError') {
                console.error(`Erro na chamada da API (${endpoint}):`, error);
            }
            throw error;
        }
    }

    isSnippetClosed(code) {
        const pairs = { '{': '}', '(': ')', '[': ']' };
        const stack = [];
        let quote = '';
        for (let i = 0; i < code.length; i++) {
            const ch = code[i];
            if (quote) {
                if (ch === '\\') {
                    i += 1;
                    continue;
                }
                if (ch === quote) quote = '';
                continue;
            }
            if (ch === '"' || ch === "'" || ch === '`') {
                quote = ch;
                continue;
            }
            if (pairs[ch]) {
                stack.push(pairs[ch]);
            } else if (ch === '}' || ch === ')' || ch === ']') {
                if (stack.pop() !== ch) return false;
            }
        }
        return quote === '' && stack.length === 0;
    }

    requestSignal(ms) {
        if (typeof AbortSignal !== 'undefined' && typeof AbortSignal.timeout === 'function') {
            return AbortSignal.timeout(ms);
        }
        const controller = new AbortController();
        setTimeout(() => controller.abort(), ms);
        return controller.signal;
    }

    sanitizePHPCode(code) {
        const letterClass = 'A-Za-z_\\x80-\\uFFFF';
        const wordClass = `${letterClass}0-9`;

        const removeInvalidBetweenDollarAndName = new RegExp(`\\$[^${letterClass}]+([${letterClass}][${wordClass}]*)`, 'g');
        const removeSpacesAfterDollar = new RegExp(`\\$\\s+([${letterClass}][${wordClass}]*)`, 'g');

        const normalize = (match, name) => `$${name}`;

        code = code.replace(removeInvalidBetweenDollarAndName, normalize);
        code = code.replace(removeSpacesAfterDollar, normalize);

        return code;
    }

    isCodeValid(code) {
        const invalidSpecialCharPattern = /\$[\s#@!&*%]/;
        const startsWithNumberPattern = /\$\d/;
        return !invalidSpecialCharPattern.test(code) && !startsWithNumberPattern.test(code);
    }

    displayCode(code, source = 'Fonte: IA') {
        const codeContent = document.getElementById('code-content');
        if (!codeContent) return;

        const formattedCode = this.formatCode(code, this.currentLanguageType);

        codeContent.innerHTML = `<pre class="text-slate-300 whitespace-pre-wrap break-words">${formattedCode}</pre>`;
        codeContent.classList.remove('hidden');
        this.setSourceBadge(source);
        this.hideLoading();
    }

    formatCode(code, lang) {
        switch (lang) {
            case 'python':
                return this.formatGenericCode(code, 'python');
            case 'typescript':
                return this.formatGenericCode(code, 'typescript');
            default:
                return this.formatPHPCode(code);
        }
    }

    formatGenericCode(code, lang) {
        let formatted = code
            .replace(/(#.*$)/gm, '##COMMENT_START##$1##COMMENT_END##')
            .replace(/(\/\/[^\n]*)/g, '##COMMENT_START##$1##COMMENT_END##')
            .replace(/("(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'|`(?:[^`\\]|\\.)*`)/g, '##STRING_START##$1##STRING_END##');

        const keywords = lang === 'python'
            ? ['async', 'def', 'class', 'return', 'from', 'import', 'await', 'if', 'else', 'yield', 'True', 'False']
            : ['interface', 'type', 'export', 'function', 'return', 'const', 'async', 'await', 'import', 'true', 'false'];

        keywords.forEach((kw) => {
            const re = new RegExp(`\\b(${kw})\\b`, 'g');
            formatted = formatted.replace(re, '##KEYWORD_START##$1##KEYWORD_END##');
        });

        formatted = formatted
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/##COMMENT_START##(.*?)##COMMENT_END##/g, '<span class="text-slate-400">$1</span>')
            .replace(/##STRING_START##(.*?)##STRING_END##/g, '<span class="text-green-400">$1</span>')
            .replace(/##KEYWORD_START##(.*?)##KEYWORD_END##/g, '<span class="text-purple-400">$1</span>');

        return formatted;
    }

    formatPHPCode(code) {
        // Aplicar syntax highlighting ANTES de escapar
        let formatted = code
            // 1. Comentários primeiro (cinza)
            .replace(/(\/\/[^\n]*)/g, '##COMMENT_START##$1##COMMENT_END##')
            // 2. Strings (verde) - aspas simples e duplas
            .replace(/("(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*')/g, '##STRING_START##$1##STRING_END##')
            // 3. Keywords (roxo)
            .replace(/\b(class|extends|const|public|private|function|return|enum|case|match|if|new|readonly|true|false|default)\b/g, '##KEYWORD_START##$1##KEYWORD_END##')
            // 4. Números (laranja)
            .replace(/\b(\d+)\b/g, '##NUMBER_START##$1##NUMBER_END##')
            // 5. Variables (rosa)
            .replace(/\$(\w+)/g, '##VAR_START##$$$1##VAR_END##')
            // 6. Brackets (cinza claro)
            .replace(/\[/g, '##BRACKET_OPEN##')
            .replace(/\]/g, '##BRACKET_CLOSE##');
        
        // Escapar HTML
        formatted = formatted
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        
        // Aplicar spans com cores
        formatted = formatted
            .replace(/##COMMENT_START##(.*?)##COMMENT_END##/g, '<span class="text-slate-400">$1</span>')
            .replace(/##STRING_START##(.*?)##STRING_END##/g, '<span class="text-green-400">$1</span>')
            .replace(/##KEYWORD_START##(.*?)##KEYWORD_END##/g, '<span class="text-purple-400">$1</span>')
            .replace(/##NUMBER_START##(.*?)##NUMBER_END##/g, '<span class="text-orange-400">$1</span>')
            .replace(/##VAR_START##(.*?)##VAR_END##/g, '<span class="text-pink-400">$1</span>')
            .replace(/##BRACKET_OPEN##/g, '<span class="text-slate-400">[</span>')
            .replace(/##BRACKET_CLOSE##/g, '<span class="text-slate-400">]</span>');
        
        // Aplicar cores específicas para nomes após keywords
        formatted = formatted
            .replace(/(<span class="text-purple-400">class<\/span>)\s+(\w+)/g, '$1 <span class="text-yellow-300">$2</span>')
            .replace(/(<span class="text-purple-400">enum<\/span>)\s+(\w+)/g, '$1 <span class="text-yellow-300">$2</span>')
            .replace(/(<span class="text-purple-400">extends<\/span>)\s+(\w+)/g, '$1 <span class="text-yellow-300">$2</span>')
            .replace(/(<span class="text-purple-400">function<\/span>)\s+(\w+)/g, '$1 <span class="text-blue-400">$2</span>')
            .replace(/(<span class="text-purple-400">const<\/span>)\s+(\w+)/g, '$1 <span class="text-cyan-300">$2</span>');
        
        return formatted;
    }

    displayErrorMessage() {
        const codeContent = document.getElementById('code-content');
        if (!codeContent) return;

        const errorMessages = {
            php: [
                `function umPorCento(int $bateria): string {
    return $bateria <= 1
        ? 'Um por cento de bateria. Hora ótima de atualizar.'
        : 'Tinha carga. Mesmo assim pediu para reiniciar agora.';
}`,
                `function grupoDaFamilia(int $figurinhas): string {
    return $figurinhas > 1
        ? 'Bom dia, mais ' . $figurinhas . ' figurinhas de flor.'
        : 'Dessa vez veio texto. O grupo estranhou.';
}`
            ],
            python: [
                `def achar_aba(abertas: int = 47, fechei: str = "a que prestava") -> str:
    return f"{abertas} abas abertas. Fechei {fechei}."`,
                `def comeco_quando(ano: int) -> str:
    return f"Ano que vem eu começo. Ano que vem já é {ano + 1}."`
            ],
            typescript: [
                `export function Cookies({ escolha = "só o essencial" }: { escolha?: string }) {
    return <p className="text-emerald-400">Cliquei em {escolha}. Entrou tudo, até o que eu não li.</p>;
}`,
                `export function Recalculando() {
    return <p className="text-slate-300">O mapa recalculou. O tio já estava na porta.</p>;
}`
            ]
        };

        const langErrors = errorMessages[this.currentLanguageType] || errorMessages.php;
        const randomError = this.pickFresh(langErrors, `diego_code_gen_error_${this.currentLanguageType}`);
        const formattedError = this.formatCode(randomError, this.currentLanguageType);

        codeContent.innerHTML = `<pre class="text-slate-300">${formattedError}</pre>`;
        codeContent.classList.remove('hidden');
        this.setSourceBadge('Fonte: Erro');
        this.hideLoading();
    }

    escapeHtml(text) {
        return text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    displayFallbackCode() {
        const fallbackCodes = {
            php: [
                `enum Pix {
    case Enviando;
    case Processando;
    case Caiu;
}

function pixACaminho(Pix $pix): string {
    return match ($pix) {
        Pix::Enviando => 'Te mando agora. O app ainda está pensando.',
        Pix::Processando => 'Processando. O banco pediu um minutinho.',
        Pix::Caiu => 'Caiu. Era o pix de outro assunto.',
    };
}`,
                `function senhaNova(string $senha): string {
    $forte = strlen($senha) >= 8 && strpbrk($senha, '!@#') !== false;

    return $forte
        ? 'Símbolo, número e maiúscula. O site disse que já foi usada.'
        : 'Falhou a regra. A de sempre também não entra.';
}`,
                `function oQueVestir(int $graus): string {
    return match (true) {
        $graus >= 35 => 'Quarenta graus. Leva um casaquinho, vai que esfria.',
        $graus >= 28 => 'Calor. A previsão pediu guarda-chuva e fé.',
        default => 'Esfriou nada. Continua verão.',
    };
}`,
                `function discursar(bool $microfoneAberto): string {
    return match ($microfoneAberto) {
        true => 'Falei cinco minutos. O botão dizia mutado.',
        false => 'Abri o microfone. A frase boa já tinha passado.',
    };
}`,
                `function legenda(string $falou): string {
    $escreveu = str_replace(['pix', 'Pix'], 'peixe', $falou);

    return 'Eu disse ' . $falou . '. A legenda serviu ' . $escreveu . '.';
}`,
                `function retrospectiva(bool $abriu = false, int $minutos = 90000): string {
    return $abriu
        ? 'Abri o app. A retrospectiva exagerou mesmo assim.'
        : 'Não abri. Ganhei ' . $minutos . ' minutos de ouvinte.';
}`,
                `function semCebola(bool $pediuSem): string {
    return $pediuSem
        ? 'Pedi sem cebola. A cebola veio de carona.'
        : 'Nem falei em cebola. Ela achou o caminho.';
}`,
                `function receita(int $minutos = 20): string {
    return $minutos <= 30
        ? 'A receita dizia vinte minutos. O forno levou duas horas.'
        : 'Avisou que demora. O forno ainda assim atrasou.';
}`,
                `function ata(array $presentes = []): string {
    return $presentes === []
        ? 'Ninguém entrou. A ata trouxe decisão, prazo e responsável.'
        : 'Teve gente. A ata inventou um responsável mesmo assim.';
}`,
                `function apontarQr(string $promete = 'cardápio', string $abre = 'o Instagram'): string {
    return 'Apontei no ' . $promete . '. Abriu ' . $abre . '.';
}`,
                `function cancelar(string $clique = 'cancelar'): string {
    $viu = match ($clique) {
        'cancelar' => 'uma pausa que cobra',
        'pausar' => 'a cobrança de sempre',
        default => 'continuar quietinho',
    };

    return 'Apertei ' . $clique . '. O app entendeu ' . $viu . '.';
}`,
                `function aindaAi(int $segundos = 8): string {
    return $segundos < 3
        ? 'Pisquei. O chat já tinha me dado falta.'
        : 'Eu estava lendo. O chat perguntou se eu ainda estava aí.';
}`,
                `function retrato(int $dedos = 6, bool $confiante = true): string {
    return $dedos === 5 && $confiante
        ? 'Foto normal. Quase desconfiei.'
        : 'Pedi uma foto simples. Vieram ' . $dedos . ' dedos, muito segura.';
}`,
                `function wifiDeCasa(bool $emCasa = true): string {
    return $emCasa
        ? 'Em casa o wifi some. Na calçada do vizinho, voa.'
        : 'Saí de casa. A internet voltou na hora.';
}`,
                `function autocorretor(string $quis = 'já cheguei'): string {
    $saiu = str_replace('já cheguei', 'já te amo', $quis);

    return 'Escrevi ' . $quis . '. O teclado mandou ' . $saiu . '.';
}`,
                `function nuvem(string $arquivo = 'o certo'): string {
    return 'Salvei ' . $arquivo . '. A nuvem devolveu a versão de terça.';
}`,
                `function captcha(bool $souHumano = true): string {
    return $souHumano
        ? 'Marquei que sou humano. Pediu o semáforo outra vez.'
        : 'Errei o ônibus. Entrei de primeira.';
}`,
                `function backup(bool $fiz = false): string {
    return $fiz
        ? 'Fiz backup. O arquivo certo ficou de fora.'
        : 'Não fiz. O único que sumiu era o que prestava.';
}`,
                `function bateria(int $porcento = 1): string {
    return match (true) {
        $porcento <= 1 => 'Um por cento. Achou um vídeo de gato.',
        $porcento >= 80 => 'Quase cheio. Morreu no meio do pix.',
        default => 'Tinha carga. A tela apagou para economizar.',
    };
}`,
                `function impressora(int $paginas = 1): string {
    return $paginas === 1
        ? 'Pedi uma página. A impressora imprimiu o romance.'
        : 'Pedi várias. Saiu uma, em branco.';
}`,
                `function alarme(string $dia = 'segunda'): string {
    return 'Marquei para ' . $dia . '. Tocou no domingo, em volume de show.';
}`,
                `function busca(string $termo = 'receita de bolo'): string {
    return 'Busquei ' . $termo . '. O primeiro link era a vida de um desconhecido.';
}`,
                `function bluetooth(string $escolhi = 'a caixa da sala'): string {
    return 'Escolhi ' . $escolhi . '. Tocou na caixa do vizinho.';
}`,
                `function download(string $arquivo = 'o contrato'): string {
    return 'Baixei ' . $arquivo . '. Abriu a foto da viagem antiga.';
}`
            ],
            python: [
                `def ouvir_audio(audio: str) -> str:
    if audio:
        return "Veio áudio longo. Não ouvi. Manda texto."
    return "Nem áudio veio. A resposta segue: manda texto."`,
                `def ata(presentes: list[str]) -> str:
    if presentes:
        return "Teve gente. A ata inventou um responsável mesmo assim."
    return "Ninguém entrou. A ata trouxe decisão, prazo e responsável."`,
                `def cancelar(clique: str = "cancelar") -> str:
    virou = {
        "cancelar": "uma pausa que cobra",
        "pausar": "a cobrança de sempre",
    }.get(clique, "continuar quietinho")
    return f"Apertei {clique}. O app entendeu {virou}."`,
                `def apontar_qr(promete: str = "cardápio", abre: str = "o Instagram") -> str:
    return f"Apontei no {promete}. Abriu {abre}."`,
                `def retrato(dedos: int = 6, confiante: bool = True) -> str:
    if dedos == 5 and confiante:
        return "Foto normal. Quase desconfiei."
    return f"Pedi uma foto simples. Vieram {dedos} dedos, muito segura."`,
                `def ainda_ai(segundos: int = 8) -> str:
    if segundos < 3:
        return "Pisquei. O chat já tinha me dado falta."
    return "Eu estava lendo. O chat perguntou se eu ainda estava aí."`,
                `def so_mais_um(pedaco: int = 1) -> str:
    return f"Era só mais {pedaco}. O prato já conta {pedaco + 2}."`,
                `def acai(copo: list[str] | None = None) -> str:
    copo = copo or ["granola", "banana", "leite em pó", "um boato de açaí"]
    return f"Pedi açaí. O copo trouxe {', '.join(copo)}."`,
                `def pix_a_caminho(estado: str = "enviando") -> str:
    desculpa = {
        "enviando": "O app ainda está pensando.",
        "processando": "O banco pediu um minutinho.",
        "caiu": "Era o pix de outro assunto.",
    }.get(estado, "O app ainda está pensando.")
    return f"Te mando agora. {desculpa}"`,
                `def senha_nova(senha: str = "Certo!2026") -> str:
    forte = len(senha) >= 8 and any(c in senha for c in "!@#")
    if forte:
        return "Símbolo, número e maiúscula. O site disse que já foi usada."
    return "Falhou a regra. A de sempre também não entra."`,
                `def o_que_vestir(graus: int = 40) -> str:
    if graus >= 35:
        return "Quarenta graus. Leva um casaquinho, vai que esfria."
    if graus >= 28:
        return "Calor. A previsão pediu guarda-chuva e fé."
    return "Esfriou nada. Continua verão."`,
                `def discursar(microfone_aberto: bool = True) -> str:
    if microfone_aberto:
        return "Falei cinco minutos. O botão dizia mutado."
    return "Abri o microfone. A frase boa já tinha passado."`,
                `def legenda(falou: str = "manda o pix") -> str:
    escreveu = falou.replace("pix", "peixe").replace("Pix", "peixe")
    return f"Eu disse {falou}. A legenda serviu {escreveu}."`,
                `def wifi_de_casa(em_casa: bool = True) -> str:
    if em_casa:
        return "Em casa o wifi some. Na calçada do vizinho, voa."
    return "Saí de casa. A internet voltou na hora."`,
                `def autocorretor(quis: str = "já cheguei") -> str:
    saiu = quis.replace("já cheguei", "já te amo")
    return f"Escrevi {quis}. O teclado mandou {saiu}."`,
                `def nuvem(arquivo: str = "o certo") -> str:
    return f"Salvei {arquivo}. A nuvem devolveu a versão de terça."`,
                `def captcha(sou_humano: bool = True) -> str:
    if sou_humano:
        return "Marquei que sou humano. Pediu o semáforo outra vez."
    return "Errei o ônibus. Entrei de primeira."`,
                `def backup(fiz: bool = False) -> str:
    if fiz:
        return "Fiz backup. O arquivo certo ficou de fora."
    return "Não fiz. O único que sumiu era o que prestava."`,
                `def bateria(porcento: int = 1) -> str:
    if porcento <= 1:
        return "Um por cento. Achou um vídeo de gato."
    if porcento >= 80:
        return "Quase cheio. Morreu no meio do pix."
    return "Tinha carga. A tela apagou para economizar."`,
                `def impressora(paginas: int = 1) -> str:
    if paginas == 1:
        return "Pedi uma página. A impressora imprimiu o romance."
    return "Pedi várias. Saiu uma, em branco."`,
                `def alarme(dia: str = "segunda") -> str:
    return f"Marquei para {dia}. Tocou no domingo, em volume de show."`,
                `def busca(termo: str = "receita de bolo") -> str:
    return f"Busquei {termo}. O primeiro link era a vida de um desconhecido."`,
                `def bluetooth(escolhi: str = "a caixa da sala") -> str:
    return f"Escolhi {escolhi}. Tocou na caixa do vizinho."`,
                `def download(arquivo: str = "o contrato") -> str:
    return f"Baixei {arquivo}. Abriu a foto da viagem antiga."`
            ],
            typescript: [
                `export function Filtro({ ligado = true }: { ligado?: boolean }) {
    const frase = ligado
        ? "Entrei na reunião. Meu rosto veio de desenho."
        : "Tirei o filtro. A reunião pediu o desenho de volta.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function ContaDeLuz({ graus = 40 }: { graus?: number }) {
    return <p className="text-emerald-400">{graus} graus. A conta de luz veio mais alta que o termômetro.</p>;
}`,
                `export function Almoco({ aviao = true }: { aviao?: boolean }) {
    const frase = aviao
        ? "Modo avião no almoço. A paz durou até a sobremesa."
        : "Deixei o zap ligado. O grupo almoçou junto.";
    return <p className="text-slate-300">{frase}</p>;
}`,
                `type Zap = { texto?: string; figurinhas: number };

export function Grupo({ zap = { figurinhas: 40 } }: { zap?: Zap }) {
    const texto = zap.texto ?? "Bom dia";
    return <p className="text-emerald-400">{texto}, mais {zap.figurinhas} figurinhas.</p>;
}`,
                `type Andamento = "saiu para entrega";

export function Rastreio({ dias = 3 }: { dias?: number }) {
    const status: Andamento = "saiu para entrega";
    return <p className="text-emerald-400">{status} há {dias} dias. O status cansou.</p>;
}`,
                `export function Carrinho({ itens }: { itens: string[] }) {
    const lista = itens.length ? itens.join(", ") : "alguma coisa";
    return <p className="text-emerald-400">O site lembra: {lista}. Eu, não.</p>;
}`,
                `type Prato = { noCardapio: "dourado e alto"; naMesa: "menor e sem graça" };

export function FotoDoPrato({ prato }: { prato: Prato }) {
    return <p className="text-emerald-400">No cardápio, {prato.noCardapio}. Na mesa, {prato.naMesa}.</p>;
}`,
                `export function MeiaAMeia({ pedi = "meia e meia" }: { pedi?: string }) {
    return <p className="text-slate-300">Pedi {pedi}. Veio a pizza inteira de um sabor só.</p>;
}`,
                `export function OuvirAudio({ audio = "quatro minutos" }: { audio?: string }) {
    const frase = audio
        ? "Veio áudio longo. Não ouvi. Manda texto."
        : "Nem áudio veio. A resposta segue: manda texto.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function PixACaminho({ estado = "enviando" }: { estado?: string }) {
    const desculpa = estado === "caiu"
        ? "Era o pix de outro assunto."
        : "O app ainda está pensando.";
    return <p className="text-emerald-400">Te mando agora. {desculpa}</p>;
}`,
                `export function SenhaNova({ senha = "Certo!2026" }: { senha?: string }) {
    const forte = senha.length >= 8 && /[!@#]/.test(senha);
    const frase = forte
        ? "Símbolo, número e maiúscula. O site disse que já foi usada."
        : "Falhou a regra. A de sempre também não entra.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function Ata({ presentes = [] }: { presentes?: string[] }) {
    const frase = presentes.length
        ? "Teve gente. A ata inventou um responsável mesmo assim."
        : "Ninguém entrou. A ata trouxe decisão, prazo e responsável.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function AindaAi({ segundos = 8 }: { segundos?: number }) {
    const frase = segundos < 3
        ? "Pisquei. O chat já tinha me dado falta."
        : "Eu estava lendo. O chat perguntou se eu ainda estava aí.";
    return <p className="text-slate-300">{frase}</p>;
}`,
                `export function WifiDeCasa({ emCasa = true }: { emCasa?: boolean }) {
    const frase = emCasa
        ? "Em casa o wifi some. Na calçada do vizinho, voa."
        : "Saí de casa. A internet voltou na hora.";
    return <p className="text-slate-300">{frase}</p>;
}`,
                `export function Autocorretor({ quis = "já cheguei" }: { quis?: string }) {
    const saiu = quis.replace("já cheguei", "já te amo");
    return <p className="text-emerald-400">Escrevi {quis}. O teclado mandou {saiu}.</p>;
}`,
                `export function Nuvem({ arquivo = "o certo" }: { arquivo?: string }) {
    return <p className="text-emerald-400">Salvei {arquivo}. A nuvem devolveu a versão de terça.</p>;
}`,
                `export function Captcha({ souHumano = true }: { souHumano?: boolean }) {
    const frase = souHumano
        ? "Marquei que sou humano. Pediu o semáforo outra vez."
        : "Errei o ônibus. Entrei de primeira.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function Backup({ fiz = false }: { fiz?: boolean }) {
    const frase = fiz
        ? "Fiz backup. O arquivo certo ficou de fora."
        : "Não fiz. O único que sumiu era o que prestava.";
    return <p className="text-slate-300">{frase}</p>;
}`,
                `export function Bateria({ porcento = 1 }: { porcento?: number }) {
    const frase = porcento <= 1
        ? "Um por cento. Achou um vídeo de gato."
        : porcento >= 80
            ? "Quase cheio. Morreu no meio do pix."
            : "Tinha carga. A tela apagou para economizar.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function Impressora({ paginas = 1 }: { paginas?: number }) {
    const frase = paginas === 1
        ? "Pedi uma página. A impressora imprimiu o romance."
        : "Pedi várias. Saiu uma, em branco.";
    return <p className="text-emerald-400">{frase}</p>;
}`,
                `export function Alarme({ dia = "segunda" }: { dia?: string }) {
    return <p className="text-slate-300">Marquei para {dia}. Tocou no domingo, em volume de show.</p>;
}`,
                `export function Busca({ termo = "receita de bolo" }: { termo?: string }) {
    return <p className="text-emerald-400">Busquei {termo}. O primeiro link era a vida de um desconhecido.</p>;
}`,
                `export function Bluetooth({ escolhi = "a caixa da sala" }: { escolhi?: string }) {
    return <p className="text-emerald-400">Escolhi {escolhi}. Tocou na caixa do vizinho.</p>;
}`,
                `export function Download({ arquivo = "o contrato" }: { arquivo?: string }) {
    return <p className="text-emerald-400">Baixei {arquivo}. Abriu a foto da viagem antiga.</p>;
}`
            ]
        };

        const langFallbacks = fallbackCodes[this.currentLanguageType] || fallbackCodes.php;
        const randomCode = this.pickFresh(langFallbacks, `diego_code_gen_fallback_${this.currentLanguageType}`);
        this.displayCode(randomCode, 'Fonte: Fallback');
    }

    showLoading() {
        const display = document.getElementById('code-display');
        const content = document.getElementById('code-content');
        const loading = document.getElementById('code-loading');
        if (content) content.classList.add('hidden');
        if (loading) {
            loading.classList.remove('hidden');
            loading.classList.add('flex');
        }
        if (display) display.setAttribute('aria-busy', 'true');
        this.setSourceBadge('Fonte: Gerando...');
    }

    hideLoading() {
        const display = document.getElementById('code-display');
        const loading = document.getElementById('code-loading');
        const content = document.getElementById('code-content');
        if (display) display.removeAttribute('aria-busy');
        if (!loading || loading.classList.contains('hidden') || loading.dataset.leaving === '1') return;

        const finish = () => {
            loading.dataset.leaving = '0';
            loading.classList.remove('flex', 'is-leaving');
            loading.classList.add('hidden');
            const card = document.querySelector('.terminal-card');
            if (card && !reduce.matches) {
                card.classList.remove('is-lit');
                void card.offsetWidth;
                card.classList.add('is-lit');
            }
        };

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (reduce.matches) {
            finish();
            return;
        }

        loading.dataset.leaving = '1';
        loading.classList.add('is-leaving');
        if (content) content.classList.add('is-entering');

        let settled = false;
        const done = () => {
            if (settled) return;
            settled = true;
            reduce.removeEventListener('change', onReduce);
            finish();
        };
        const onReduce = () => {
            if (reduce.matches) done();
        };
        reduce.addEventListener('change', onReduce);
        loading.addEventListener('transitionend', (event) => {
            if (event.propertyName === 'opacity') done();
        });
        window.setTimeout(done, 280);
    }

    updateTimestamp() {
        const timestamp = document.getElementById('code-timestamp');
        if (timestamp) {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('pt-BR', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            timestamp.textContent = `Updated: ${timeStr}`;
        }
    }

    setSourceBadge(text) {
        const source = document.getElementById('code-source');
        if (!source || source.textContent === text) return;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (reduce.matches) {
            source.textContent = text;
            return;
        }
        source.classList.add('is-fading');
        window.setTimeout(() => {
            source.textContent = text;
            source.classList.remove('is-fading');
        }, 150);
    }
}

// Inicializar quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new CodeGenerator();
    });
} else {
    new CodeGenerator();
}