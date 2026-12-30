<footer id="contact" class="reveal-on-scroll bg-slate-800 py-12" role="contentinfo" aria-labelledby="footer-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <h2 id="footer-heading">
                    <a href="<?php echo htmlspecialchars($homeHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" class="inline-flex items-center gap-2">
                        <?php include __DIR__ . '/brand-mark.php'; ?>
                    </a>
                </h2>
                <p class="text-slate-400 mt-2 max-w-md">
                    <?php if ($locale === 'en'): ?>
                    Senior Developer in <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> and <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, with 21 years in technology. Current frontier: <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbPython'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> and <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbReact'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>. Remote work.
                    <?php else: ?>
                    Dev Sênior em <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> e <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbDrupal'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, com 21 anos em tecnologia. Na fronteira atual: <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbPython'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> e <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBlurbReact'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>. Atuação remota.
                    <?php endif; ?>
                </p>
            </div>

            <div class="flex space-x-6" aria-label="<?php echo htmlspecialchars($ui['socialLinks'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                <a href="https://linkedin.com/in/diegopereirace" class="contact-link text-slate-400 hover:text-blue-400 focus-visible:text-blue-400" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($ui['linkedinName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                </a>
                <a href="mailto:diegopereirace@gmail.com" class="contact-link text-slate-400 hover:text-red-400 focus-visible:text-red-400" aria-label="<?php echo htmlspecialchars($ui['emailName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <?php echo icon('mail', 'style="width: 24px; height: 24px;"'); ?>
                </a>
                <a href="https://wa.me/558591966144" class="contact-link text-slate-400 hover-accent-green" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($ui['whatsappName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <?php echo icon('whatsapp', 'style="width: 24px; height: 24px;"'); ?>
                </a>
            </div>
        </div>
        
        <div class="mt-8 border-t border-slate-700 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-400">
            <p>&copy; <?php echo date('Y'); ?> Diego Pereira</p>
            <p class="mt-2 md:mt-0"><?php echo htmlspecialchars($ui['footerBuilt'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?> <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBuiltPhp'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBuiltCss'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>, <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBuiltJs'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span> <?php echo $locale === 'en' ? 'and' : 'e'; ?> <span class="text-accent-green font-bold"><?php echo htmlspecialchars($ui['footerBuiltAi'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span></p>
        </div>
    </div>
</footer>
