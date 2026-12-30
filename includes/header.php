<header id="main-header" class="fixed w-full z-40 transition-all duration-300 bg-transparent py-5" role="banner">
    <div class="scroll-progress" aria-hidden="true"></div>
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center gap-2 sm:gap-4">
            <div class="flex items-center gap-2 min-w-0">
                <a href="<?php echo htmlspecialchars($homeHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" class="flex items-center gap-2 min-w-0" aria-label="<?php echo htmlspecialchars($ui['brandHome'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <?php include __DIR__ . '/brand-mark.php'; ?>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav id="nav-primary" class="hidden lg:flex items-center gap-4 xl:gap-8" aria-label="<?php echo htmlspecialchars($ui['navPrimary'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                <?php foreach ($navLinks as $link): ?>
                    <?php if (isset($link['children'])): ?>
                        <?php
                            $parentActive = !empty($link['active']);
                            $parentName = $link['name'] ?? 'Projetos';
                        ?>
                        <div id="nav-projetos-desktop-wrap" class="relative group nav-flyout-wrap">
                            <button type="button"
                                    id="nav-projetos-desktop-trigger"
                                    class="<?php echo $parentActive
                                        ? 'text-gold-main border-b-2 border-gold-main font-medium transition-colors text-sm uppercase tracking-wide pb-0.5'
                                        : 'text-slate-300 hover:text-gold-main font-medium transition-colors text-sm uppercase tracking-wide'; ?>"
                                    aria-expanded="false"
                                    aria-haspopup="true"
                                    aria-controls="nav-projetos-desktop-panel">
                                <?php echo htmlspecialchars($parentName, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                            </button>
                            <ul id="nav-projetos-desktop-panel"
                                class="absolute left-0 top-full pt-2 min-w-[16rem] z-50 space-y-1 hidden group-hover:block group-focus-within:block nav-flyout-panel [.nav-flyout-force-open_&]:block"
                                role="list">
                                <?php foreach ($link['children'] as $child): ?>
                                    <?php
                                        $childHref = $child['href'] ?? '#';
                                        $childName = $child['name'] ?? '';
                                        $childExternal = !empty($child['external']);
                                        $childActive = !empty($child['active']);
                                        $childBadge = $child['badge'] ?? '';
                                        $childLabel = $childExternal
                                            ? $childName . ' (' . $ui['opensNewTab'] . ')'
                                            : $childName;
                                    ?>
                                    <li>
                                        <a href="<?php echo htmlspecialchars($childHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                                           class="block px-4 py-3 rounded-lg bg-slate-900 border border-slate-800 shadow-xl hover:bg-slate-800 hover:text-gold-main transition-colors <?php echo $childActive ? 'text-gold-main border-gold-main/50' : 'text-slate-300'; ?>"
                                           <?php if ($childExternal): ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
                                           aria-label="<?php echo htmlspecialchars($childLabel, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                                            <span class="flex items-center gap-2 text-sm font-medium">
                                                <?php echo htmlspecialchars($childName, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                                                <?php if ($childExternal): ?>
                                                    <?php echo icon('external-link', 'class="w-3 h-3 shrink-0"'); ?>
                                                <?php endif; ?>
                                            </span>
                                            <?php if ($childBadge !== ''): ?>
                                                <span class="text-slate-400 text-xs"><?php echo htmlspecialchars($childBadge, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <?php
                            $href = $link['href'] ?? '#';
                            $name = $link['name'] ?? '';
                            $isExternal = !empty($link['external']) || str_starts_with($href, 'http://') || str_starts_with($href, 'https://');
                            $isPrimary = !empty($link['primary']);
                        ?>
                        <a href="<?php echo htmlspecialchars($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                           class="<?php echo $isExternal
                               ? 'inline-flex items-center gap-1.5 whitespace-nowrap text-slate-300 hover:text-gold-main font-medium transition-colors text-xs xl:text-sm uppercase tracking-wide'
                               : ($isPrimary
                                   ? 'whitespace-nowrap text-accent-green font-bold transition-colors text-xs xl:text-sm uppercase tracking-wide'
                                   : 'whitespace-nowrap text-slate-300 hover:text-gold-main font-medium transition-colors text-xs xl:text-sm uppercase tracking-wide'); ?>"<?php if ($isExternal): ?> target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($name . ' (' . $ui['opensNewTab'] . ')', ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"<?php endif; ?>>
                            <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                            <?php if ($isExternal): ?>
                                <?php echo icon('external-link', 'class="w-3.5 h-3.5 shrink-0"'); ?>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="<?php echo htmlspecialchars($langSwitchHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                   class="text-slate-300 hover:text-gold-main font-medium transition-colors text-sm uppercase tracking-wide"
                   hreflang="<?php echo $locale === 'en' ? 'pt-BR' : 'en'; ?>"
                   lang="<?php echo $locale === 'en' ? 'pt-BR' : 'en'; ?>"
                   aria-label="<?php echo htmlspecialchars($ui['langSwitchName'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($langSwitchLabel, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                </a>
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="mobile-menu-btn lg:hidden" aria-label="<?php echo htmlspecialchars($ui['menuOpen'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" aria-expanded="false" aria-controls="mobile-menu" data-label-open="<?php echo htmlspecialchars($ui['menuOpen'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>" data-label-close="<?php echo htmlspecialchars($ui['menuClose'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                    <span class="menu-toggle" aria-hidden="true"><span></span><span></span><span></span></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <nav id="mobile-menu" class="mobile-menu-panel hidden lg:hidden" aria-label="<?php echo htmlspecialchars($ui['navMobile'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
        <div class="mobile-menu-backdrop" data-menu-dismiss aria-hidden="true"></div>
        <div class="mobile-menu-card">
            <?php foreach ($navLinks as $link): ?>
                <?php if (isset($link['children'])): ?>
                    <?php
                        $parentActive = !empty($link['active']);
                        $parentName = $link['name'] ?? 'Projetos';
                    ?>
                    <div class="mobile-menu-group">
                        <button type="button"
                                id="nav-projetos-mobile-trigger"
                                class="mobile-menu-item w-full text-left <?php echo $parentActive
                                    ? 'text-gold-main font-medium'
                                    : 'text-slate-300 hover:text-gold-main'; ?>"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="nav-projetos-mobile-panel">
                            <?php echo htmlspecialchars($parentName, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </button>
                        <div id="nav-projetos-mobile-panel" class="hidden pb-1">
                            <?php foreach ($link['children'] as $child): ?>
                                <?php
                                    $childHref = $child['href'] ?? '#';
                                    $childName = $child['name'] ?? '';
                                    $childExternal = !empty($child['external']);
                                    $childActive = !empty($child['active']);
                                    $childBadge = $child['badge'] ?? '';
                                    $childLabel = $childExternal
                                        ? $childName . ' (' . $ui['opensNewTab'] . ')'
                                        : $childName;
                                ?>
                                <a href="<?php echo htmlspecialchars($childHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                                   class="mobile-link mobile-menu-item mobile-menu-item-child justify-between <?php echo $childActive
                                       ? 'text-gold-main'
                                       : 'text-slate-400 hover:text-gold-main'; ?>"<?php if ($childExternal): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>
                                   aria-label="<?php echo htmlspecialchars($childLabel, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                                    <span>
                                        <?php echo htmlspecialchars($childName, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                                        <?php if ($childBadge !== ''): ?>
                                            <span class="mt-0.5 block text-xs text-slate-500"><?php echo htmlspecialchars($childBadge, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <?php if ($childExternal): ?>
                                        <?php echo icon('external-link', 'class="w-4 h-4 shrink-0"'); ?>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <?php
                        $href = $link['href'] ?? '#';
                        $name = $link['name'] ?? '';
                        $isExternal = !empty($link['external']) || str_starts_with($href, 'http://') || str_starts_with($href, 'https://');
                        $isPrimary = !empty($link['primary']);
                    ?>
                    <?php if ($isPrimary): ?>
                        <a href="<?php echo htmlspecialchars($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                           class="mobile-link mobile-menu-cta btn-accent-green"<?php if ($isExternal): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                            <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </a>
                    <?php elseif ($isExternal): ?>
                        <a href="<?php echo htmlspecialchars($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                           class="mobile-link mobile-menu-item mobile-menu-item-external justify-between text-slate-400 hover:text-gold-main"
                           target="_blank" rel="noopener noreferrer"
                           aria-label="<?php echo htmlspecialchars($name . ' (' . $ui['opensNewTab'] . ')', ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                            <span><?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                            <?php echo icon('external-link', 'class="w-4 h-4 shrink-0"'); ?>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo htmlspecialchars($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                           class="mobile-link mobile-menu-item text-slate-300 hover:text-gold-main">
                            <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </nav>
</header>
