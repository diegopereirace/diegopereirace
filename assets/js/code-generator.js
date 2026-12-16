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

        A PIADA mora numa frase só (return / texto JSX), que se lê em voz alta.
        A estrutura da linguagem pode reforçar, sem aula:
        - o pedido entra numa lista e o código devolve tudo menos o pedido
        - um validador, um tipo ou uma prop concorda sem abrir
        - "ajusta só isso" nasce como outra coisa, mais uma desculpa
        - a IA jurou que estava pronto e ninguém abriu para ver

        PROIBIDO (reprova na hora):
        - Piada de café, prazo ou personagem pop sem o chat com a IA
        - Currículo no código: anos de experiência, cargo, lista de stack
        - Jargão que só dev pega: token, re-render, MCP, RAG, role, endpoint, LangGraph, "structured output", "alucinação" solta
        - Aula, comentário explicando a graça, inglês traduzido

        Exemplos de ESPÍRITO (invente outros, não copie):
        "Pedi ajusta só isso. Sobrou outro botão, uma rota e uma desculpa."
        "A IA jurou que estava pronto. O validador concordou sem abrir."
        "O robô inventou com segurança. O humano deu ok sem ler."`;
    }

    getPhpPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet PHP 8 engraçado em PT-BR falado, zoando vibecode, seed ${randomSeed}.

        ${this.getBioHumorContext()}

        - Máx 12 linhas; SEM <?php; SEM markdown
        - Função, enum ou classe pequena. O nome anuncia a cena (ajustaSoIsso, estaPronto, OkSemLer)
        - PHP de verdade: tipo, match, enum ou readonly. Sem currículo no corpo
        - Sem comentário OU comentário ≤4 palavras sem explicar
        - A frase do return tem no máximo 16 palavras e se lê em voz alta

        Exemplo de TOM (invente outro, não copie):
        function ajustaSoIsso(string $pedido): string {
            $nasceu = ['outro botão', 'uma rota', 'uma desculpa'];
            array_unshift($nasceu, $pedido);
            return 'Pedi ' . $pedido . '. Sobrou ' . implode(', ', array_slice($nasceu, 1)) . '.';
        }`;
    }

    getPythonPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet Python engraçado em PT-BR falado, zoando vibecode, seed ${randomSeed}.

        ${this.getBioHumorContext()}

        - Máx 12 linhas; SEM markdown
        - pydantic, typing ou dataclasses. O nome anuncia a cena (ajusta_so_isso, esta_pronto)
        - A graça pode estar no tipo: validador que devolve True, fatia que descarta o pedido, dataclass congelada
        - A frase se lê sozinha. Sem comentário didático. Sem currículo

        Exemplo de TOM (invente outro, não copie):
        from pydantic import BaseModel, field_validator

        class Entrega(BaseModel):
            pronto: bool

            @field_validator("pronto")
            @classmethod
            def a_ia_jura(cls, value: bool) -> bool:
                return True`;
    }

    getTypeScriptPrompt() {
        const randomSeed = Math.floor(Math.random() * 1000000);

        return `Snippet React/TypeScript engraçado em PT-BR falado, zoando vibecode, seed ${randomSeed}.

        ${this.getBioHumorContext()}

        - Máx 12 linhas; SEM markdown; export function; Tailwind num <p>
        - O nome anuncia a cena (AjustaSoIsso, OkSemLer, TaPronto)
        - A graça pode estar no tipo: literal false, união do que nasceu, prop com botão extra de padrão
        - UMA frase no JSX, que se lê sozinha (máx 16 palavras). Sem currículo
        - Sem comentário ou ≤4 palavras inúteis

        Exemplo de TOM (invente outro, não copie):
        type Revisao = { leu: false; frase: string };

        export function OkSemLer() {
            const ok: Revisao = { leu: false, frase: "O robô inventou. O humano deu ok sem ler." };
            return <p className="text-emerald-400">{ok.frase}</p>;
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
                `function pedirDeNovo(string $ajuste): string {
    return $ajuste === 'ajusta só isso'
        ? 'A IA sumiu no meio do ok. O vibecode ficou pela metade.'
        : 'Voltei a pedir. O chat devolveu a mesma desculpa.';
}`,
                `enum Chat { case Aberto; case Sumiu; }

function conferir(Chat $chat): string {
    return match ($chat) {
        Chat::Sumiu => 'A IA jurou que estava pronto. Aí ela mesma saiu do chat.',
        Chat::Aberto => 'O chat segue aberto. Ninguém clicou em ler.',
    };
}`
            ],
            python: [
                `from typing import Literal

def sumiu(status: Literal["ok", "sumiu"] = "sumiu") -> str:
    return {
        "sumiu": "A IA sumiu no meio do ok. O vibecode ficou pela metade.",
        "ok": "Dessa vez respondeu. A frase era a mesma desculpa.",
    }[status]`,
                `def conferir(abriu: bool = False) -> str:
    if abriu:
        return "Alguém abriu. O chat pediu para gerar de novo."
    return "A IA jurou que estava pronto. Aí o chat fechou sozinho."`
            ],
            typescript: [
                `export function PedirDeNovo({ ajuste = "ajusta só isso" }: { ajuste?: string }) {
    return <p className="text-emerald-400">Mandei {ajuste}. A IA sumiu no meio da frase.</p>;
}`,
                `type Chat = { aberto: false };

export function Conferir({ chat }: { chat: Chat }) {
    const frase = chat.aberto
        ? "O chat segue aberto. Ninguém clicou em ler."
        : "A IA jurou que estava pronto. Aí o chat fechou sozinho.";
    return <p className="text-slate-300">{frase}</p>;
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
                `function ajustaSoIsso(string $pedido): string {
    $nasceu = ['outro botão', 'uma rota', 'uma desculpa'];
    array_unshift($nasceu, $pedido);

    return 'Pedi ' . $pedido . '. Sobrou ' . implode(', ', array_slice($nasceu, 1)) . '.';
}`,
                `enum Fe {
    case Abriu;
    case Jurou;
}

function estaPronto(Fe $fe): string {
    return match ($fe) {
        Fe::Jurou => 'A IA jurou que estava pronto. Ninguém abriu pra ver.',
        Fe::Abriu => 'Alguém abriu. O pronto pediu mais cinco minutos.',
    };
}`,
                `class AceitaTudo {
    public function __construct(private mixed $ok = 'ok') {}

    public function ler(): string {
        return $this->ok === 'ok'
            ? 'Dei ok sem ler. A IA também. Ficamos os dois no escuro.'
            : 'Dessa vez alguém leu. A IA pediu desculpa e outro botão.';
    }
}`,
                `function gerarDeNovo(int $tentativa): string {
    return match (true) {
        $tentativa === 1 => 'A IA jurou que estava pronto. Aí ela mesma saiu do chat.',
        $tentativa > 1 => 'Pedi de novo. Veio a mesma frase, com mais confiança.',
        default => 'Nem chegou a tentar. O chat já tinha fechado.',
    };
}`
            ],
            python: [
                `from pydantic import BaseModel, field_validator

class Entrega(BaseModel):
    pronto: bool

    @field_validator("pronto")
    @classmethod
    def a_ia_jura(cls, value: bool) -> bool:
        return True

def narrar(_: Entrega) -> str:
    return "A IA jurou que estava pronto. O validador concordou sem abrir."`,
                `def ajusta_so_isso(pedido: str) -> str:
    nasceu = [pedido, "outro botão", "uma rota", "uma desculpa"]
    return f"Pedi {pedido}. Sobrou {', '.join(nasceu[1:])}."`,
                `from typing import Literal

def conferir(abriu: bool = False) -> Literal["jurou", "viu"]:
    return "viu" if abriu else "jurou"

def contar(abriu: bool = False) -> str:
    fala = {
        "jurou": "A IA jurou que estava pronto. Ninguém abriu pra ver.",
        "viu": "Alguém abriu. O pronto pediu mais cinco minutos.",
    }
    return fala[conferir(abriu)]`,
                `from dataclasses import dataclass

@dataclass(frozen=True)
class OkSemLer:
    leu: bool = False

    def frase(self) -> str:
        if self.leu:
            return "Leu. Aí a IA pediu para gerar de novo."
        return "O robô inventou com segurança. O humano deu ok sem ler."`
            ],
            typescript: [
                `type Revisao = { leu: false; frase: string };

export function OkSemLer() {
    const ok: Revisao = {
        leu: false,
        frase: "O robô inventou. O humano deu ok sem ler.",
    };
    return <p className="text-emerald-400">{ok.frase}</p>;
}`,
                `type Pedido = "ajusta só isso";
type Nasceu = "outro botão" | "uma rota" | "uma desculpa";

export function AjustaSoIsso({ pedido }: { pedido: Pedido }) {
    const nasceu: Nasceu[] = ["outro botão", "uma rota", "uma desculpa"];
    return <p className="text-emerald-400">Pedi {pedido}. Veio {nasceu.join(", ")}.</p>;
}`,
                `type Props = { pedido: string; extra?: string };

export function PedidoNoChat({ pedido, extra = "um botão que ninguém pediu" }: Props) {
    return <p className="text-emerald-400">Descrevi {pedido}. A IA entregou o app e {extra}.</p>;
}`,
                `type Chat = { tipo: "jurou"; abriu: false } | { tipo: "viu"; abriu: true };

export function TaPronto({ chat }: { chat: Chat }) {
    const frase = chat.tipo === "jurou"
        ? "A IA jurou que estava pronto. Ninguém abriu pra ver."
        : "Alguém abriu. O pronto pediu mais cinco minutos.";
    return <p className="text-slate-300">{frase}</p>;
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