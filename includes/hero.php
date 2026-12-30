<section id="home" class="relative pt-20 lg:pt-32 pb-16 overflow-hidden" aria-labelledby="hero-heading">
    <!-- Background decorations -->
    <div class="hero-stain" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center gap-8">
        <div class="w-full lg:w-1/2 text-center lg:text-left mt-10 lg:mt-0 lg:pl-0">
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-gold-surface border border-gold-line text-gold-main text-xs font-semibold uppercase tracking-wider mb-6 animate-fade-in" role="status">
                <span class="w-2 h-2 rounded-full bg-gold-main mr-2 animate-pulse" aria-hidden="true"></span>
                <?php echo htmlspecialchars($ui['heroBadge'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
            </div>
            <h1 id="hero-heading" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-2 animate-fade-in-up delay-100">
                <?php echo htmlspecialchars($ui['heroName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                <span class="block"><?php echo htmlspecialchars($ui['heroRole'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?> <span class="hero-underline"><?php echo htmlspecialchars($ui['heroRoleAccent'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span></span>
            </h1>
            <p class="text-lg sm:text-xl text-slate-400 font-medium mb-6 animate-fade-in-up delay-200">
                <?php echo htmlspecialchars($ui['heroStack'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                <span class="block mt-2 text-base"><?php echo htmlspecialchars($ui['heroRemote'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
            </p>
            <p class="text-lg text-slate-400 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed animate-fade-in-up delay-300">
                <?php if ($locale === 'en'): ?>
                <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadYearsTech'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> in technology and <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadYearsEng'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> in software engineering, on the frontier of <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadPython'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> and <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadReact'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> — LLMs, data and dynamic interfaces.
                With a solid base in <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> and <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, with scalability and responsibility in production.
                <?php else: ?>
                <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadYearsTech'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> em tecnologia e <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadYearsEng'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> em engenharia de software, na fronteira da <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadPython'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> e <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadReact'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> — LLMs, dados e interfaces dinâmicas.
                Com base sólida em <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> e <span class="text-gold-metallic font-bold"><?php echo htmlspecialchars($ui['heroLeadDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, com escalabilidade e responsabilidade em produção.
                <?php endif; ?>
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 animate-fade-in-up delay-400">
                <a href="#contact" class="hero-cta px-8 py-4 btn-accent-green font-semibold rounded-lg transition-all duration-300">
                    <?php echo htmlspecialchars($ui['ctaContact'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                </a>
                <a href="#projects" class="hero-cta px-8 py-4 bg-slate-800 hover:bg-gold-surface text-white hover:text-gold-light font-semibold rounded-lg border border-slate-700 hover:border-gold-line transition-all duration-300">
                    <?php echo htmlspecialchars($ui['ctaProjects'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                </a>
            </div>
            
            <div class="mt-12 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-slate-400">
                <div class="flex items-center gap-2 animate-fade-in-up delay-100">
                    <?php echo icon('droplet', 'style="width: 20px; height: 20px;"'); ?>
                    <span class="font-mono text-sm"><?php echo htmlspecialchars($ui['heroChipDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                </div>
                <div class="flex items-center gap-2 animate-fade-in-up delay-200">
                    <span class="font-mono text-xs text-slate-400" style="width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center;" aria-hidden="true">&lt;?</span>
                    <span class="font-mono text-sm"><?php echo htmlspecialchars($ui['heroChipPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                </div>
                <div class="flex items-center gap-2 animate-fade-in-up delay-300">
                    <?php echo icon('workflow', 'style="width: 20px; height: 20px;"'); ?>
                    <span class="font-mono text-sm"><?php echo htmlspecialchars($ui['heroChipFastapi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                </div>
                <div class="flex items-center gap-2 animate-fade-in-up delay-400">
                    <?php echo icon('code-2', 'style="width: 20px; height: 20px;"'); ?>
                    <span class="font-mono text-sm"><?php echo htmlspecialchars($ui['heroChipNext'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex justify-center lg:justify-end animate-slide-in-right">
            <div class="relative w-full">
                <div class="hero-glow absolute inset-0 rounded-2xl transform rotate-3 blur opacity-30" aria-hidden="true"></div>
                
                <!-- Code Terminal Card -->
                <div class="terminal-card relative bg-slate-900 rounded-2xl shadow-2xl border border-slate-700 overflow-hidden">
                    <!-- Terminal Header -->
                    <div class="bg-slate-800 px-4 py-3 flex items-center justify-between border-b border-slate-700">
                        <div class="flex gap-2" aria-hidden="true">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <?php echo icon('laptop', 'class="text-slate-400" style="width: 16px; height: 16px;"'); ?>
                            <span id="terminal-filename" class="text-sm text-slate-400 font-mono"><?php echo htmlspecialchars($ui['terminalIdle'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                        </div>
                        <span class="w-6 h-6" aria-hidden="true"></span>
                    </div>
                    
                    <!-- Code Content -->
                    <div id="code-display" class="p-4 font-mono text-xs leading-relaxed min-h-[400px] max-h-[500px] overflow-x-auto overflow-y-auto relative" role="region" aria-label="<?php echo htmlspecialchars($ui['terminalRegion'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" aria-live="polite" aria-busy="true">
                        <div id="code-loading" class="code-load absolute inset-0 z-10 flex" role="status">
                            <div class="code-load-lines" aria-hidden="true">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <p class="code-load-label"><?php echo htmlspecialchars($ui['terminalLoading'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                        </div>

                        <div id="code-content" class="hidden"></div>
                    </div>
                    
                    <!-- Footer with AI badge -->
                    <div class="bg-slate-800 px-4 py-2 border-t border-slate-700 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-gold-main animate-pulse"></div>
                            <span class="text-xs text-slate-400"><?php echo htmlspecialchars($ui['terminalGenerated'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 font-mono" id="code-source" aria-live="polite"><?php echo htmlspecialchars($ui['terminalSource'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                            <span class="text-xs text-slate-400 font-mono" id="code-timestamp"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
