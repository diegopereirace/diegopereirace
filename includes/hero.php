<section id="home" class="relative pt-20 lg:pt-32 pb-16 overflow-hidden" aria-labelledby="hero-heading">
    <!-- Background decorations -->
    <div class="hero-orbs absolute top-0 left-0 w-full h-full overflow-hidden -z-10" aria-hidden="true">
        <div class="hero-orb absolute top-20 right-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
        <div class="hero-orb hero-orb-alt absolute bottom-10 left-10 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col-reverse lg:flex-row items-center gap-8">
        <div class="w-full lg:w-1/2 text-center lg:text-left mt-10 lg:mt-0 lg:pl-0">
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-6 animate-fade-in" role="status">
                <span class="w-2 h-2 rounded-full bg-emerald-400 mr-2 animate-pulse" aria-hidden="true"></span>
                21 anos em tecnologia · 15 em engenharia
            </div>
            <h1 id="hero-heading" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-2 animate-fade-in-up delay-100">
                Dev <span class="hero-underline">Sênior</span>
            </h1>
            <p class="text-lg sm:text-xl text-slate-400 font-medium mb-6 animate-fade-in-up delay-200">
                IA · Python &amp; React · Arquiteto Drupal
            </p>
            <p class="text-lg text-slate-400 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed animate-fade-in-up delay-300">
                <span class="text-emerald-400 font-bold">21 anos</span> em tecnologia e <span class="text-emerald-400 font-bold">15</span> em engenharia de software, na fronteira da <span class="text-emerald-400 font-bold">Inteligência Artificial</span>, <span class="text-emerald-400 font-bold">Python</span> e <span class="text-emerald-400 font-bold">React</span> — LLMs, dados e interfaces dinâmicas.
                Com base sólida em <span class="text-emerald-400 font-bold">PHP</span> e <span class="text-emerald-400 font-bold">Drupal</span> para sistemas de <span class="text-emerald-400 font-bold">alta segurança</span>, escalabilidade e responsabilidade em produção.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 animate-fade-in-up delay-400">
                <a href="#about" class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-lg border border-slate-700 transition-all duration-300">
                    Minha experiência
                </a>
            </div>
            
            <div class="mt-12 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-slate-400">
                <div class="flex items-center gap-2 animate-fade-in-up delay-100">
                    <?php echo icon('droplet', 'style="width: 20px; height: 20px;"'); ?>
                    <span class="font-mono text-sm">Drupal · Alta Segurança</span>
                </div>
                <div class="flex items-center gap-2 animate-fade-in-up delay-200">
                    <span class="font-mono text-xs text-slate-400" style="width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center;" aria-hidden="true">&lt;?</span>
                    <span class="font-mono text-sm">PHP · Clean Architecture</span>
                </div>
                <div class="flex items-center gap-2 animate-fade-in-up delay-300">
                    <?php echo icon('workflow', 'style="width: 20px; height: 20px;"'); ?>
                    <span class="font-mono text-sm">FastAPI + LangGraph</span>
                </div>
                <div class="flex items-center gap-2 animate-fade-in-up delay-400">
                    <?php echo icon('code-2', 'style="width: 20px; height: 20px;"'); ?>
                    <span class="font-mono text-sm">Next.js / TypeScript</span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex justify-center lg:justify-end animate-slide-in-right">
            <div class="relative w-full">
                <div class="hero-glow absolute inset-0 bg-gradient-to-tr from-emerald-500 to-blue-500 rounded-2xl transform rotate-3 blur opacity-30" aria-hidden="true"></div>
                
                <!-- Code Terminal Card -->
                <div class="relative bg-slate-900 rounded-2xl shadow-2xl border border-slate-700 overflow-hidden">
                    <!-- Terminal Header -->
                    <div class="bg-slate-800 px-4 py-3 flex items-center justify-between border-b border-slate-700">
                        <div class="flex gap-2" aria-hidden="true">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <?php echo icon('laptop', 'class="text-slate-400" style="width: 16px; height: 16px;"'); ?>
                            <span id="terminal-filename" class="text-sm text-slate-400 font-mono">DiegoPereira.php</span>
                        </div>
                        <span class="w-6 h-6" aria-hidden="true"></span>
                    </div>
                    
                    <!-- Code Content -->
                    <div id="code-display" class="p-4 font-mono text-xs leading-relaxed min-h-[400px] max-h-[500px] overflow-x-auto overflow-y-auto relative" role="region" aria-label="Código de exemplo gerado por IA" aria-live="polite">
                        <div id="code-loading" class="absolute inset-0 flex items-center justify-center bg-slate-900 hidden">
                            <div class="text-center">
                                <div class="w-12 h-12 border-4 border-emerald-500 border-t-transparent rounded-full animate-spin mx-auto mb-4" role="status" aria-label="Carregando código"></div>
                                <p class="text-slate-400">Gerando código...</p>
                            </div>
                        </div>

                        <div id="code-content"><pre class="text-slate-300 whitespace-pre-wrap break-words"><?php
$staticCode = <<<'CODE'
class Agente {
    public function atender(): string
    {
        return 'Confia — disse o modelo';
    }
}
CODE;
echo htmlspecialchars($staticCode, ENT_QUOTES | ENT_HTML5, 'UTF-8');
?></pre></div>
                    </div>
                    
                    <!-- Footer with AI badge -->
                    <div class="bg-slate-800 px-4 py-2 border-t border-slate-700 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                            <span class="text-xs text-slate-400">Gerado com IA</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 font-mono" id="code-source" aria-live="polite"></span>
                            <span class="text-xs text-slate-400 font-mono" id="code-timestamp"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>