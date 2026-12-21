
<section id="skills" class="py-20 bg-slate-950 border-t border-slate-800" aria-labelledby="skills-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal-on-scroll text-center mb-16">
            <h2 id="skills-heading" class="text-gold-metallic font-bold tracking-wide uppercase mb-2">Tecnologias</h2>
            <h3 class="text-3xl font-bold text-white">Tecnologias que impulsionam minha jornada</h3>
            <p class="mt-4 text-slate-400 max-w-2xl mx-auto">
                Fronteira atual: produto com <span class="text-gold-metallic font-bold">IA</span> — <span class="text-gold-metallic font-bold">LangGraph</span>, <span class="text-gold-metallic font-bold">FastAPI</span> e <span class="text-gold-metallic font-bold">Next.js</span>.
                Regras no backend, failover entre provedores e entrega guiada por especificação.
            </p>
        </div>

        <div class="reveal-on-scroll" data-skills-carousel>
            <div class="skills-track -mx-4 sm:-mx-6 md:mx-0 md:grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 md:gap-6" data-skills-track>
                <?php foreach ($skills as $index => $skill): ?>
                    <div class="skills-slide<?php echo $index === 0 ? ' is-active' : ''; ?>" data-skills-slide>
                        <div class="skills-card surface-lift reveal-on-scroll h-full bg-slate-800/50 rounded-xl p-6 border border-slate-700 group" tabindex="0">
                            <div class="card-icon w-12 h-12 bg-slate-900 rounded-lg flex items-center justify-center mb-4 border border-slate-700 group-hover:border-gold-main/30 group-focus-visible:border-gold-main/30">
                                <?php echo icon($skill['icon'], 'class="text-gold-main"'); ?>
                            </div>
                            <h4 class="text-xl font-bold text-white mb-4"><?php echo htmlspecialchars($skill['category'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                            <ul class="space-y-2">
                                <?php foreach ($skill['techs'] as $tech): ?>
                                    <li class="flex items-center text-slate-400 text-sm">
                                        <span class="w-1.5 h-1.5 bg-gold-main rounded-full mr-2" aria-hidden="true"></span>
                                        <?php echo htmlspecialchars($tech, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="skills-ui" data-skills-ui>
                <button type="button" class="skills-nav" data-skills-prev aria-label="Grupo anterior" disabled>
                    <?php echo icon('chevron-left', 'width="20" height="20"'); ?>
                </button>
                <div class="skills-dots">
                    <?php foreach ($skills as $index => $skill): ?>
                        <button
                            type="button"
                            class="skills-dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                            data-skills-dot="<?php echo (int) $index; ?>"
                            aria-label="<?php echo htmlspecialchars($skill['category'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                            <?php echo $index === 0 ? 'aria-current="true"' : ''; ?>
                        ></button>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="skills-nav" data-skills-next aria-label="Próximo grupo">
                    <?php echo icon('chevron-right', 'width="20" height="20"'); ?>
                </button>
            </div>
        </div>
        
        <div class="mt-16 space-y-6">
            <div class="bg-gradient-to-r from-gold-surface to-slate-900 border border-gold-main/20 rounded-2xl p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="reveal-on-scroll lg:max-w-xl">
                    <p class="text-gold-main font-mono text-xs font-bold tracking-widest uppercase mb-3">Spec-Driven Development</p>
                    <h4 class="text-2xl font-bold text-white mb-3">A IA segue a spec</h4>
                    <p class="text-slate-400 leading-relaxed">No <span class="text-white font-semibold">Cursor</span> e nas IDEs com IA atuais, o agente implementa o que está escrito. A <span class="text-white font-semibold">spec</span> define o comportamento antes do código.</p>
                </div>
                <div class="reveal-row grid grid-cols-2 gap-3 w-full sm:w-auto sm:min-w-[20rem]">
                    <div class="reveal-on-scroll px-4 py-3 bg-slate-900/80 rounded-lg border border-gold-main/40">
                        <div class="text-gold-light font-mono font-bold">Cursor</div>
                        <p class="text-xs text-slate-400 mt-1">IDE do dia a dia</p>
                    </div>
                    <div class="reveal-on-scroll px-4 py-3 bg-slate-900/80 rounded-lg border border-gold-main/40">
                        <div class="text-gold-light font-mono font-bold">IDEs com IA</div>
                        <p class="text-xs text-slate-400 mt-1">agentes no editor</p>
                    </div>
                    <div class="reveal-on-scroll px-4 py-3 bg-slate-900/80 rounded-lg border border-gold-main/40">
                        <div class="text-gold-light font-mono font-bold">SDD</div>
                        <p class="text-xs text-slate-400 mt-1">spec antes do código</p>
                    </div>
                    <div class="reveal-on-scroll px-4 py-3 bg-slate-900/80 rounded-lg border border-gold-main/40">
                        <div class="text-gold-light font-mono font-bold">SPEC</div>
                        <p class="text-xs text-slate-400 mt-1">o que a IA segue</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-700 bg-slate-800/40 p-8">
                <h4 class="reveal-on-scroll text-xl font-bold text-white mb-6">Como eu entrego</h4>
                <div class="reveal-row grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('file-text', 'class="text-gold-main mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h5 class="font-semibold text-white">Regras como fonte única</h5>
                            <p class="text-sm text-slate-400 mt-1">O que o produto pode fazer está escrito e versionado.</p>
                        </div>
                    </div>
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('bot', 'class="text-gold-main mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h5 class="font-semibold text-white">Cursor e skills</h5>
                            <p class="text-sm text-slate-400 mt-1">Agente em cima da especificação, no dia a dia.</p>
                        </div>
                    </div>
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('flask-conical', 'class="text-gold-main mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h5 class="font-semibold text-white">Teste no fluxo</h5>
                            <p class="text-sm text-slate-400 mt-1">pytest, Vitest e Playwright acompanham a entrega.</p>
                        </div>
                    </div>
                </div>
                <p class="reveal-on-scroll mt-8 text-sm text-slate-400">
                    Base de 15 anos em PHP, Drupal, PostgreSQL e Clean Architecture.
                </p>
            </div>
        </div>
    </div>
</section>