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
            php: 'Exemplo em PHP',
            python: 'Exemplo em Python',
            typescript: 'Exemplo em TypeScript'
        };
        this.quotaCooldownKey = 'diego_code_gen_quota_until';
        this.requestTimeoutMs = 9000;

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

    updateTerminalFilename() {
        const el = document.getElementById('terminal-filename');
        if (el) {
            el.textContent = this.languageFilenames[this.currentLanguageType] || 'Código de exemplo';
        }
    }

    getPrompt() {
        switch (this.currentLanguageType) {
            case 'python':
                return this.getPythonPrompt();
            case 'typescript':
                return this.getTypeScriptPrompt();
            default:
                return this.getPhpPrompt();
        }
    }

    /** Zoeira de vibecode — frase que se lê sozinha, sem aula. */
    getBioHumorContext() {
        return `Quem é o dono do site (só pra colorir, NÃO explique no código):
        Dev sênior. A piada NÃO é a carreira dele. A piada é o vibecode e o papo com a IA.

        IDIOMA: português do Brasil FALADO. Soa como mensagem no grupo.
        A frase tem que fazer sentido sozinha para quem nunca programou.
        Quem programa reconhece o vibecode. A palavra "vibecode" pode entrar se o resto da frase contar a história.

        A PIADA mora numa frase só (return / texto JSX). Cenas que valem:
        - Descreveu a vibe no chat e aceitou o que veio.
        - A IA jurou que estava pronto. Ninguém abriu para ver.
        - "Ajusta só isso" e nasceu outra coisa, mais uma desculpa.
        - O robô inventou com segurança. O humano deu ok sem ler.

        PROIBIDO (reprova na hora):
        - Piada de café, prazo ou personagem pop sem o chat com a IA
        - Jargão que só dev pega: token, re-render, MCP, RAG, role, endpoint, LangGraph, "structured output", "alucinação" solta
        - Aula, comentário explicando a graça, inglês traduzido

        Exemplos de ESPÍRITO (invente outros, não copie):
        "Descrevi a vibe. A IA entregou o app e um botão que ninguém pediu."
        "A IA jurou que estava pronto. Ninguém abriu pra ver."
        "Mandei ajusta só isso. Nasceu outro botão e uma desculpa."`;
    }

    getPhpPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet PHP engraçado em PT-BR falado, zoando vibecode, seed ${randomSeed}.

        ${this.getBioHumorContext()}

        - Máx 12 linhas; SEM <?php; nome da classe anuncia a cena (PedidoNoChat, AjustaSoIsso)
        - class + extends; experiencia=21; especialidade; focoAtual=['FastAPI','LangGraph','Next.js','IA aplicada']
        - Um método com $param; SEM comentário OU comentário ≤4 palavras sem explicar
        - return = uma frase de vibecode (máx 16 palavras). Dá pra ler em voz alta sem saber programar.

        Exemplo de TOM:
        class PedidoNoChat extends AceitaTudo {
            const experiencia = 21;
            const especialidade = ['PHP', 'Chat'];
            const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

            public function descreverVibe($pedido) {
                return "Descrevi a vibe. A IA entregou e eu dei ok sem ler.";
            }
        }`;
    }

    getPythonPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet Python engraçado em PT-BR falado, zoando vibecode, seed ${randomSeed}.

        ${this.getBioHumorContext()}

        - Máx 12 linhas; SEM markdown; TypedDict ou BaseModel; async ok
        - Nome da função anuncia a cena (pedido_no_chat, ajusta_so_isso)
        - A graça está na string, em frase que se lê sozinha
        - Sem comentário didático

        Exemplo de TOM:
        from pydantic import BaseModel

        class Recado(BaseModel):
            texto: str

        async def pedido_no_chat(_: str) -> Recado:
            return Recado(texto="A IA jurou que estava pronto. Ninguém abriu pra ver.")`;
    }

    getTypeScriptPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet React/TS engraçado em PT-BR falado, zoando vibecode, seed ${randomSeed}.

        ${this.getBioHumorContext()}

        - Máx 12 linhas; SEM markdown; interface + export function; Tailwind
        - Nome da função anuncia a cena (PedidoNoChat, AjustaSoIsso)
        - UMA frase no JSX, que se lê sozinha (máx 16 palavras)
        - Sem comentário ou ≤4 palavras inúteis

        Exemplo de TOM:
        interface Props { pedido: string }

        export function PedidoNoChat({ pedido }: Props) {
            return <p className="text-emerald-400">Descrevi a vibe. A IA entregou o app e um botão que ninguém pediu.</p>;
        }`;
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

            if (this.currentLanguageType === 'php') {
                code = this.sanitizePHPCode(code);
                if (!this.isCodeValid(code)) {
                    throw new Error('Código inválido detectado após sanitização');
                }
            }

            if (!code.trim()) {
                throw new Error('Código vazio retornado pela IA');
            }
                
            return code;
        } catch (error) {
            if (error?.name !== 'AbortError' && error?.name !== 'TimeoutError') {
                console.error(`Erro na chamada da API (${endpoint}):`, error);
            }
            throw error;
        }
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

    displayCode(code) {
        const codeContent = document.getElementById('code-content');
        if (!codeContent) return;

        const formattedCode = this.formatCode(code, this.currentLanguageType);

        codeContent.innerHTML = `<pre class="text-slate-300 whitespace-pre-wrap break-words">${formattedCode}</pre>`;
        codeContent.classList.remove('hidden');
        this.setSourceBadge('Fonte: IA');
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
            ? ['async', 'def', 'class', 'return', 'from', 'import', 'await', 'if', 'else']
            : ['interface', 'type', 'export', 'function', 'return', 'const', 'async', 'await', 'import'];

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
            .replace(/\b(class|extends|const|public|function|return)\b/g, '##KEYWORD_START##$1##KEYWORD_END##')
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
                `class AjustaSoIsso extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function pedirDeNovo($ajuste) {
        return "A IA sumiu no meio do ok. O vibecode ficou pela metade.";
    }
}`,
                `class TaPronto extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function conferir($tela) {
        return "A IA jurou que estava pronto. Aí ela mesma saiu do chat.";
    }
}`,
                `class OkSemLer extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function aceitar($resposta) {
        return "Dei ok sem ler. A IA também. Ficamos os dois no escuro.";
    }
}`
            ],
            python: [
                `from pydantic import BaseModel

class Recado(BaseModel):
    texto: str

async def ajusta_so_isso(_: str) -> Recado:
    return Recado(texto="Mandei ajusta só isso. A IA sumiu e levou o botão.")`,
                `from typing import TypedDict

class Conversa(TypedDict):
    texto: str

async def jurou_que_pronto(_: Conversa) -> Conversa:
    return {"texto": "A IA jurou que estava pronto. Ninguém abriu pra ver."}`,
                `from pydantic import BaseModel

class Recado(BaseModel):
    texto: str

async def ok_sem_ler(_: str) -> Recado:
    return Recado(texto="O robô inventou com segurança. O humano deu ok sem ler.")`
            ],
            typescript: [
                `interface Props { pedido: string }

export function AjustaSoIsso({ pedido }: Props) {
    return <p className="text-emerald-400">Mandei ajusta só isso. A IA sumiu no meio da frase.</p>;
}`,
                `export function JurouQuePronto() {
    return <p className="text-slate-300">A IA jurou que estava pronto. Aí o chat fechou sozinho.</p>;
}`,
                `interface Props { pedido: string }

export function OkSemLer({ pedido }: Props) {
    return <p className="text-emerald-400">Dei ok sem ler. O vibecode aceitou os dois.</p>;
}`
            ]
        };

        const langErrors = errorMessages[this.currentLanguageType] || errorMessages.php;
        const randomError = langErrors[Math.floor(Math.random() * langErrors.length)];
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
                `class PedidoNoChat extends AceitaTudo {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function descreverVibe($pedido) {
        return "Descrevi a vibe. A IA entregou e eu dei ok sem ler.";
    }
}`,
                `class AjustaSoIsso extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function pedirDeNovo($ajuste) {
        return "Mandei ajusta só isso. Nasceu outro botão e uma desculpa.";
    }
}`,
                `class TaPronto extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function conferir($tela) {
        return "A IA jurou que estava pronto. Ninguém abriu pra ver.";
    }
}`,
                `class OkSemLer extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function aceitar($resposta) {
        return "O robô inventou com a maior segurança. O humano deu ok sem ler.";
    }
}`,
                `class VibecodeFeliz extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function aceitarTudo($chat) {
        return "Pedi no chat, aceitei na hora. O botão extra veio de brinde.";
    }
}`,
                `class ConfiaNoChat extends PedidoNoChat {
    const experiencia = 21;
    const especialidade = ['PHP', 'Chat'];
    const focoAtual = ['FastAPI', 'LangGraph', 'Next.js', 'IA aplicada'];

    public function acreditar($frase) {
        return "Confia, disse o chat. A gente confiou. O botão não fazia nada.";
    }
}`
            ],
            python: [
                `from pydantic import BaseModel

class Recado(BaseModel):
    texto: str

async def pedido_no_chat(_: str) -> Recado:
    return Recado(texto="A IA jurou que estava pronto. Ninguém abriu pra ver.")`,
                `from pydantic import BaseModel

class Recado(BaseModel):
    texto: str

async def ajusta_so_isso(_: str) -> Recado:
    return Recado(texto="Mandei ajusta só isso. Nasceu outro botão e uma desculpa.")`,
                `from typing import TypedDict

class Conversa(TypedDict):
    texto: str

async def ok_sem_ler(_: Conversa) -> Conversa:
    return {"texto": "O robô inventou com segurança. O humano deu ok sem ler."}`,
                `from pydantic import BaseModel

class Recado(BaseModel):
    texto: str

async def vibecode_feliz(_: str) -> Recado:
    return Recado(texto="Descrevi a vibe. A IA entregou o app e um botão que ninguém pediu.")`,
                `from typing import TypedDict

class Conversa(TypedDict):
    texto: str

async def confia_no_chat(_: Conversa) -> Conversa:
    return {"texto": "Confia, disse o chat. A gente confiou. O botão não fazia nada."}`
            ],
            typescript: [
                `interface Props { pedido: string }

export function PedidoNoChat({ pedido }: Props) {
    return <p className="text-emerald-400">Descrevi a vibe. A IA entregou o app e um botão que ninguém pediu.</p>;
}`,
                `interface Props { ajuste: string }

export function AjustaSoIsso({ ajuste }: Props) {
    return <p className="text-emerald-400">Mandei ajusta só isso. Nasceu outro botão e uma desculpa.</p>;
}`,
                `export function JurouQuePronto() {
    return <p className="text-slate-300">A IA jurou que estava pronto. Ninguém abriu pra ver.</p>;
}`,
                `interface Props { resposta: string }

export function OkSemLer({ resposta }: Props) {
    return <p className="text-emerald-400">O robô inventou com segurança. O humano deu ok sem ler.</p>;
}`,
                `export function VibecodeFeliz() {
    return <p className="text-emerald-400">Pedi no chat, aceitei na hora. O botão extra veio de brinde.</p>;
}`
            ]
        };

        const langFallbacks = fallbackCodes[this.currentLanguageType] || fallbackCodes.php;
        const randomCode = langFallbacks[Math.floor(Math.random() * langFallbacks.length)];
        this.displayCode(randomCode);
        this.setSourceBadge('Fonte: Fallback');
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
        if (loading) {
            loading.classList.remove('flex');
            loading.classList.add('hidden');
        }
        if (display) display.removeAttribute('aria-busy');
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
        if (!source) return;
        source.textContent = text;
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