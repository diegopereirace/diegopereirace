
<section id="projects" class="py-20 bg-slate-800 border-t border-slate-700" aria-labelledby="projects-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal-on-scroll text-center mb-16">
            <h2 id="projects-heading" class="text-gold-metallic font-bold tracking-wide uppercase mb-2">Projetos &amp; Entregas</h2>
            <h3 class="text-3xl font-bold text-white">Entregas que marcaram minha trajetória</h3>
            <p class="mt-4 text-slate-400 max-w-2xl mx-auto">
                Cases descritos pelo tipo de solução, sem identificar clientes. Cada entrega é apresentada como histórico de atuação.
            </p>
        </div>

        <ul class="reveal-row grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($projects as $project): ?>
                <li class="reveal-on-scroll surface-lift h-full bg-slate-900/60 rounded-xl p-6 border border-slate-700 group">
                    <div class="w-12 h-12 bg-slate-950 rounded-lg flex items-center justify-center mb-4 border border-slate-700 group-hover:border-gold-main/30">
                        <?php echo icon($project['icon'], 'class="text-gold-main"'); ?>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3"><?php echo htmlspecialchars($project['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                    <p class="text-slate-400 text-sm leading-relaxed mb-4"><?php echo htmlspecialchars($project['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                    <ul class="flex flex-wrap gap-2" aria-label="Tecnologias">
                        <?php foreach ($project['stack'] as $tech): ?>
                            <li class="px-2.5 py-1 rounded-full bg-gold-surface border border-gold-line text-gold-light font-mono text-xs"><?php echo htmlspecialchars($tech, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
