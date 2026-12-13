
<header id="main-header" class="fixed w-full z-40 transition-all duration-300 bg-transparent py-5" role="banner">
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2">
                <a href="index.php" class="flex items-center gap-2" aria-label="Ir para a página inicial">
                    <div class="p-1.5 rounded-lg">
                        <picture>
                            <source srcset="assets/imgs/logo-header.avif" type="image/avif">
                            <source srcset="assets/imgs/logo-header.webp" type="image/webp">
                            <img src="assets/imgs/logo-header.png" alt="Logo Diego Pereira" draggable="false" width="40" height="40" loading="eager" class="w-10 h-10 object-contain select-none" />
                        </picture>
                    </div>
                    <span class="text-2xl font-bold tracking-tighter text-white">
                        DIEGO PEREIRA <span class="text-emerald-400">{</span>dev<span class="text-emerald-400">}</span>
                    </span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-8" aria-label="Navegação principal">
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
                                        ? 'text-emerald-400 border-b-2 border-emerald-400 font-medium transition-colors text-sm uppercase tracking-wide pb-0.5'
                                        : 'text-slate-300 hover:text-emerald-400 font-medium transition-colors text-sm uppercase tracking-wide'; ?>"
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
                                            ? $childName . ' (abre em nova aba)'
                                            : $childName;
                                    ?>
                                    <li>
                                        <a href="<?php echo htmlspecialchars($childHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                                           class="block px-4 py-3 rounded-lg bg-slate-900 border border-slate-800 shadow-xl hover:bg-slate-800 hover:text-emerald-400 transition-colors <?php echo $childActive ? 'text-emerald-400 border-emerald-400/50' : 'text-slate-300'; ?>"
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
                           class="<?php echo $isPrimary
                               ? 'text-emerald-400 hover:text-emerald-300 font-bold transition-colors text-sm uppercase tracking-wide'
                               : 'text-slate-300 hover:text-emerald-400 font-medium transition-colors text-sm uppercase tracking-wide'; ?>"<?php if ($isExternal): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                            <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-slate-300 hover:text-white" aria-label="Abrir menu de navegação" aria-expanded="false" aria-controls="mobile-menu">
                <?php echo icon('menu', 'id="menu-icon" style="width: 28px; height: 28px;"'); ?>
                <?php echo icon('x', 'id="close-icon" class="hidden" style="width: 28px; height: 28px;"'); ?>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <nav id="mobile-menu" class="mobile-menu-panel fixed inset-0 z-10 hidden overflow-y-auto bg-slate-950 md:hidden" aria-label="Menu mobile">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-28 pb-12">
            <?php foreach ($navLinks as $link): ?>
                <?php if (isset($link['children'])): ?>
                    <?php
                        $parentActive = !empty($link['active']);
                        $parentName = $link['name'] ?? 'Projetos';
                    ?>
                    <div class="border-b border-slate-800">
                        <button type="button"
                                id="nav-projetos-mobile-trigger"
                                class="w-full py-4 text-left text-sm uppercase tracking-wide transition-colors <?php echo $parentActive
                                    ? 'text-emerald-400 font-medium'
                                    : 'text-slate-300 hover:text-emerald-400'; ?>"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="nav-projetos-mobile-panel">
                            <?php echo htmlspecialchars($parentName, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </button>
                        <div id="nav-projetos-mobile-panel" class="hidden pb-2">
                            <?php foreach ($link['children'] as $child): ?>
                                <?php
                                    $childHref = $child['href'] ?? '#';
                                    $childName = $child['name'] ?? '';
                                    $childExternal = !empty($child['external']);
                                    $childActive = !empty($child['active']);
                                    $childBadge = $child['badge'] ?? '';
                                    $childLabel = $childExternal
                                        ? $childName . ' (abre em nova aba)'
                                        : $childName;
                                ?>
                                <a href="<?php echo htmlspecialchars($childHref, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                                   class="mobile-link flex items-center justify-between gap-3 py-3 pl-4 text-sm transition-colors <?php echo $childActive
                                       ? 'text-emerald-400'
                                       : 'text-slate-400 hover:text-emerald-400'; ?>"<?php if ($childExternal): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>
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
                           class="mobile-link mt-8 inline-flex rounded-lg bg-emerald-500 px-8 py-4 font-bold text-slate-950 transition-colors hover:bg-emerald-600"<?php if ($isExternal): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                            <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </a>
                    <?php elseif ($isExternal): ?>
                        <a href="<?php echo htmlspecialchars($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                           class="mobile-link flex items-center justify-between gap-3 border-b border-slate-800 py-4 text-sm font-medium text-slate-400 transition-colors hover:text-emerald-400"
                           target="_blank" rel="noopener noreferrer"
                           aria-label="<?php echo htmlspecialchars($name . ' (abre em nova aba)', ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                            <span><?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></span>
                            <?php echo icon('external-link', 'class="w-4 h-4 shrink-0"'); ?>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo htmlspecialchars($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>"
                           class="mobile-link block border-b border-slate-800 py-4 text-sm uppercase tracking-wide text-slate-300 transition-colors hover:text-emerald-400">
                            <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </nav>
</header>
