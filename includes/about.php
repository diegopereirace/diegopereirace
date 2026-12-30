<section id="about" class="py-20 bg-slate-800 relative" aria-labelledby="about-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            
            <!-- Text Content -->
            <div class="order-2 lg:order-1">
                <div class="reveal-on-scroll">
                <h2 id="about-heading" class="text-accent-green font-bold tracking-wide uppercase mb-2"><?php echo htmlspecialchars($ui['aboutEyebrow'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h2>
                <h3 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    <?php echo htmlspecialchars($ui['aboutTitle'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                </h3>
                <div class="space-y-6 text-slate-300 leading-relaxed text-lg">
                    <p class="about-quote border-l-4 border-accent-green pl-4 italic bg-slate-800/50 py-2 pr-2 rounded-r">
                        "<?php echo htmlspecialchars($ui['aboutQuote'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?> <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutQuoteDegree'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>."
                    </p>
                    <p>
                        <?php if ($locale === 'en'): ?>
                        I am <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, a <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutRole'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>. <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutYearsTech'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> in technology and <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutYearsEng'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> in software engineering. The work is a well-designed system: clear analysis, stable architecture and code that holds up, from <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> and <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> to <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutPython'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, interfaces and <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>. <?php echo htmlspecialchars($ui['aboutRemote'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        <?php else: ?>
                        Sou <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutRole'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>. Há <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutYearsTech'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> em tecnologia e <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutYearsEng'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> em engenharia de software. O trabalho é sistema bem desenhado: análise clara, arquitetura estável e código que se mantém, de <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> e <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> a <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutPython'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, interfaces e <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['aboutAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>. <?php echo htmlspecialchars($ui['aboutRemote'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        <?php endif; ?>
                    </p>
                </div>
                </div>

                <div class="reveal-row mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('list-checks', 'class="text-accent-green mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h4 class="font-semibold text-white"><?php echo htmlspecialchars($ui['principleDuty'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                            <p class="text-sm text-slate-400"><?php echo htmlspecialchars($ui['principleDutyText'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                        </div>
                    </div>
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('badge-check', 'class="text-accent-green mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h4 class="font-semibold text-white"><?php echo htmlspecialchars($ui['principleOwn'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                            <p class="text-sm text-slate-400"><?php echo htmlspecialchars($ui['principleOwnText'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                        </div>
                    </div>
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('layers', 'class="text-accent-green mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h4 class="font-semibold text-white"><?php echo htmlspecialchars($ui['principlePath'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                            <p class="text-sm text-slate-400"><?php echo htmlspecialchars($ui['principlePathText'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                        </div>
                    </div>
                    <div class="reveal-on-scroll flex items-start gap-3">
                        <?php echo icon('award', 'class="text-accent-green mt-1 shrink-0" style="width: 20px; height: 20px;"'); ?>
                        <div>
                            <h4 class="font-semibold text-white"><?php echo htmlspecialchars($ui['principleYears'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                            <p class="text-sm text-slate-400"><?php echo htmlspecialchars($ui['principleYearsText'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visual/Decoration -->
            <div class="reveal-on-scroll order-1 lg:order-2">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 hover-lift">
                        <span class="text-4xl font-bold text-white block mb-2" data-count="15">15</span>
                        <span class="text-slate-400 text-sm uppercase tracking-wider"><?php echo htmlspecialchars($ui['statCoding'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                    </div>
                    <div class="bg-accent-surface p-4 rounded-2xl border border-accent-soft hover-lift">
                        <span class="text-4xl font-bold text-accent-green block mb-2" data-count="21">21</span>
                        <span class="text-accent-muted text-xs uppercase tracking-wide break-words"><?php echo htmlspecialchars($ui['statTech'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                    </div>
                    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 col-span-2 hover-lift">
                        <h4 class="text-white font-bold mb-3"><?php echo htmlspecialchars($ui['philosophyTitle'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h4>
                        <p class="text-slate-400 text-sm">
                            <?php echo htmlspecialchars($ui['philosophyText'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
