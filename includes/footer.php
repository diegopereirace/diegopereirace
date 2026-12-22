
<footer id="contact" class="reveal-on-scroll bg-slate-800 py-12" role="contentinfo" aria-labelledby="footer-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <h2 id="footer-heading">
                    <a href="index.php" class="inline-flex items-center gap-2">
                        <?php include __DIR__ . '/brand-mark.php'; ?>
                    </a>
                </h2>
                <p class="text-slate-400 mt-2 max-w-md">
                    Dev Sênior em <span class="text-accent-green font-bold">PHP</span> e <span class="text-accent-green font-bold">Drupal</span>, com 21 anos em tecnologia. Na fronteira atual: <span class="text-accent-green font-bold">IA</span>, <span class="text-accent-green font-bold">Python</span> e <span class="text-accent-green font-bold">React</span>.
                </p>
            </div>

            <div class="flex space-x-6" aria-label="Links de redes sociais">
                <a href="https://linkedin.com/in/diegopereirace" class="contact-link text-slate-400 hover:text-blue-400 focus-visible:text-blue-400" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn de Diego Pereira">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                </a>
                <a href="mailto:diegopereirace@gmail.com" class="contact-link text-slate-400 hover:text-red-400 focus-visible:text-red-400" aria-label="Enviar e-mail para Diego Pereira">
                    <?php echo icon('mail', 'style="width: 24px; height: 24px;"'); ?>
                </a>
                <a href="https://wa.me/558591966144" class="contact-link text-slate-400 hover-accent-green" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp de Diego Pereira">
                    <?php echo icon('whatsapp', 'style="width: 24px; height: 24px;"'); ?>
                </a>
            </div>
        </div>
        
        <div class="mt-8 border-t border-slate-700 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-400">
            <p>&copy; <?php echo date('Y'); ?> Diego Pereira</p>
            <p class="mt-2 md:mt-0">Feito com <span class="text-accent-green font-bold">PHP</span>, <span class="text-accent-green font-bold">Tailwind CSS</span>, <span class="text-accent-green font-bold">JavaScript</span> e <span class="text-accent-green font-bold">Gemini</span></p>
        </div>
    </div>
</footer>