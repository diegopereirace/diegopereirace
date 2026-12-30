<section id="projects" class="py-20 bg-slate-800 border-t border-slate-700" aria-labelledby="projects-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal-on-scroll text-center mb-16">
            <h2 id="projects-heading" class="text-gold-metallic font-bold tracking-wide uppercase mb-2"><?php echo htmlspecialchars($ui['projectsEyebrow'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h2>
            <h3 class="text-3xl font-bold text-white"><?php echo htmlspecialchars($ui['projectsTitle'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h3>
            <p class="mt-4 text-slate-400 max-w-2xl mx-auto">
                <?php echo htmlspecialchars($ui['projectsLead'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
            </p>
        </div>

        <div class="reveal-on-scroll" data-projects-carousel>
            <div class="projects-viewport relative">
                <ul
                    class="projects-track flex overflow-x-auto -mx-4 sm:-mx-6 lg:-mx-8"
                    data-projects-track
                    tabindex="0"
                    role="region"
                    aria-roledescription="<?php echo htmlspecialchars($ui['projectsCarouselRole'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                    aria-label="<?php echo htmlspecialchars($ui['projectsCarousel'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                >
                    <?php foreach ($projects as $index => $project): ?>
                        <li class="projects-slide<?php echo $index === 0 ? ' is-active' : ''; ?>" data-projects-slide>
                            <article class="projects-card surface-lift flex flex-col h-full bg-slate-900/60 rounded-xl p-6 border border-slate-700 group">
                                <div class="flex items-start justify-between gap-4 mb-4">
                                    <div class="card-icon w-12 h-12 bg-slate-950 rounded-lg flex items-center justify-center border border-slate-700 group-hover:border-gold-main/30 transition-colors">
                                        <?php echo icon($project['icon'], 'class="text-gold-main"'); ?>
                                    </div>
                                    <span class="font-mono text-xs text-slate-500 group-hover:text-gold-main/80 transition-colors duration-500" aria-hidden="true">
                                        <?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?>
                                    </span>
                                </div>
                                <h4 class="text-xl font-bold text-white mb-3"><?php echo htmlspecialchars($project['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                                <p class="text-slate-400 text-sm leading-relaxed mb-6"><?php echo htmlspecialchars($project['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                                <ul class="mt-auto flex flex-wrap gap-2" aria-label="<?php echo htmlspecialchars($ui['projectsTech'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                                    <?php foreach ($project['stack'] as $tech): ?>
                                        <li class="stack-pill px-2.5 py-1 rounded-full bg-gold-surface border border-gold-line text-gold-light font-mono text-xs"><?php echo htmlspecialchars($tech, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </article>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="projects-ui flex items-center justify-between sm:justify-center gap-4 sm:gap-6 mt-6" data-projects-ui>
                <button type="button" class="skills-nav projects-nav" data-projects-prev aria-label="<?php echo htmlspecialchars($ui['projectsPrev'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <?php echo icon('chevron-left', 'width="20" height="20"'); ?>
                </button>

                <div class="flex items-center gap-3">
                    <div class="skills-dots projects-dots" role="tablist" aria-label="<?php echo htmlspecialchars($ui['projectsSelect'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                        <?php foreach ($projects as $index => $project): ?>
                            <button
                                type="button"
                                class="skills-dot projects-dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                                data-projects-dot="<?php echo (int) $index; ?>"
                                aria-label="<?php echo htmlspecialchars($ui['projectsGoTo'] . ' ' . $project['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                                <?php echo $index === 0 ? 'aria-current="true"' : ''; ?>
                            ></button>
                        <?php endforeach; ?>
                    </div>
                    <span class="font-mono text-xs text-slate-400 tabular-nums" data-projects-counter aria-live="polite">
                        01 / <?php echo str_pad((string) count($projects), 2, '0', STR_PAD_LEFT); ?>
                    </span>
                </div>

                <button type="button" class="skills-nav projects-nav" data-projects-next aria-label="<?php echo htmlspecialchars($ui['projectsNext'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <?php echo icon('chevron-right', 'width="20" height="20"'); ?>
                </button>
            </div>
        </div>
    </div>
</section>
