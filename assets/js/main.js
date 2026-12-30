// Main JavaScript file

// Otimização de scroll com throttle
let scrollTimeout;
const handleScroll = () => {
    const header = document.getElementById('main-header');
    if (!header) return;

    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    header.style.setProperty('--read', String(Math.min(1, window.scrollY / maxScroll)));
    
    if (header.classList.contains('is-menu-open')) {
        header.classList.add('bg-slate-950');
        header.classList.remove('bg-transparent', 'bg-slate-900/90', 'backdrop-blur-md', 'shadow-lg', 'border-b', 'border-slate-800');
        return;
    }

    if (window.scrollY > 20) {
        header.classList.add('bg-slate-900/90', 'backdrop-blur-md', 'shadow-lg', 'border-b', 'border-slate-800', 'py-3');
        header.classList.remove('bg-transparent', 'bg-slate-950', 'py-5');
    } else {
        header.classList.remove('bg-slate-900/90', 'bg-slate-950', 'backdrop-blur-md', 'shadow-lg', 'border-b', 'border-slate-800', 'py-3');
        header.classList.add('bg-transparent', 'py-5');
    }
};

window.addEventListener('scroll', () => {
    if (scrollTimeout) {
        window.cancelAnimationFrame(scrollTimeout);
    }
    scrollTimeout = window.requestAnimationFrame(handleScroll);
}, { passive: true });
handleScroll();

// Mobile menu
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
const mobileLinks = document.querySelectorAll('.mobile-link');

function setMobileMenuOpen(open) {
    if (!mobileMenu || !mobileMenuBtn) return;
    mobileMenu.classList.toggle('hidden', !open);
    if (open) {
        mobileMenu.classList.remove('mobile-menu-panel');
        void mobileMenu.offsetWidth;
        mobileMenu.classList.add('mobile-menu-panel');
    }
    mobileMenuBtn.classList.toggle('is-open', open);
    mobileMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    mobileMenuBtn.setAttribute('aria-label', open
        ? (mobileMenuBtn.dataset.labelClose || 'Fechar menu de navegação')
        : (mobileMenuBtn.dataset.labelOpen || 'Abrir menu de navegação'));
    document.body.classList.toggle('overflow-hidden', open);
    const header = document.getElementById('main-header');
    if (header) header.classList.toggle('is-menu-open', open);
    handleScroll();
}

if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', () => {
        const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
        setMobileMenuOpen(!isExpanded);
    });
}

if (mobileLinks.length > 0) {
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            setMobileMenuOpen(false);
        });
    });
}

const mobileMenuDismiss = mobileMenu && mobileMenu.querySelector('[data-menu-dismiss]');
if (mobileMenuDismiss) {
    mobileMenuDismiss.addEventListener('click', () => {
        setMobileMenuOpen(false);
    });
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileMenuBtn && mobileMenuBtn.getAttribute('aria-expanded') === 'true') {
        setMobileMenuOpen(false);
        mobileMenuBtn.focus();
    }
});

// Desktop Projetos flyout — keyboard toggle (FR-004)
const desktopProjetosWrap = document.getElementById('nav-projetos-desktop-wrap');
const desktopProjetosBtn = document.getElementById('nav-projetos-desktop-trigger');

function setDesktopFlyoutOpen(open) {
    if (!desktopProjetosBtn || !desktopProjetosWrap) return;
    desktopProjetosBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    desktopProjetosWrap.classList.toggle('nav-flyout-force-open', open);
}

if (desktopProjetosBtn && desktopProjetosWrap) {
    desktopProjetosBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const open = desktopProjetosBtn.getAttribute('aria-expanded') !== 'true';
        setDesktopFlyoutOpen(open);
    });

    desktopProjetosBtn.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            const open = desktopProjetosBtn.getAttribute('aria-expanded') !== 'true';
            setDesktopFlyoutOpen(open);
        }
        if (e.key === 'Escape') {
            setDesktopFlyoutOpen(false);
            desktopProjetosBtn.focus();
        }
    });

    desktopProjetosWrap.addEventListener('focusin', () => {
        desktopProjetosBtn.setAttribute('aria-expanded', 'true');
    });

    desktopProjetosWrap.addEventListener('focusout', (e) => {
        if (!desktopProjetosWrap.contains(e.relatedTarget)) {
            setDesktopFlyoutOpen(false);
        }
    });

    desktopProjetosWrap.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setDesktopFlyoutOpen(false);
            desktopProjetosBtn.focus();
        }
    });
}

// Mobile Projetos accordion
const mobileProjetosBtn = document.getElementById('nav-projetos-mobile-trigger');
const mobileProjetosPanel = document.getElementById('nav-projetos-mobile-panel');

if (mobileProjetosBtn && mobileProjetosPanel) {
    mobileProjetosBtn.addEventListener('click', () => {
        const expanded = mobileProjetosBtn.getAttribute('aria-expanded') === 'true';
        mobileProjetosBtn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        mobileProjetosPanel.classList.toggle('hidden', expanded);
    });
}

// Reset submenu state on viewport cross (research R7)
function resetNavSubmenus() {
    setDesktopFlyoutOpen(false);
    if (mobileMenuBtn && mobileMenuBtn.getAttribute('aria-expanded') === 'true') {
        setMobileMenuOpen(false);
    }
    if (mobileProjetosBtn) {
        mobileProjetosBtn.setAttribute('aria-expanded', 'false');
    }
    if (mobileProjetosPanel) {
        mobileProjetosPanel.classList.add('hidden');
    }
}

window.matchMedia('(min-width: 1024px)').addEventListener('change', resetNavSubmenus);

// Contagem dos anos no Sobre. O HTML já mostra o número final.
function animateCount(el) {
    const target = Number(el.dataset.count);
    if (!Number.isFinite(target)) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const showFinal = () => { el.textContent = String(target); };
    if (reduce.matches || !('IntersectionObserver' in window)) return;

    const duration = 800;
    let started = 0;
    let raf = 0;

    const stop = () => {
        if (raf) cancelAnimationFrame(raf);
        raf = 0;
        showFinal();
    };

    reduce.addEventListener('change', () => {
        if (reduce.matches) stop();
    });

    const run = (ts) => {
        if (reduce.matches) {
            stop();
            return;
        }
        if (!started) started = ts;
        const progress = Math.min(1, (ts - started) / duration);
        el.textContent = String(Math.round(target * progress));
        if (progress < 1) raf = requestAnimationFrame(run);
    };

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((entry) => entry.isIntersecting)) return;
        observer.disconnect();
        if (reduce.matches) return;
        raf = requestAnimationFrame(run);
    }, { threshold: 0.4 });

    observer.observe(el);
}

document.querySelectorAll('[data-count]').forEach(animateCount);

function bindHeroStain() {
    const hero = document.getElementById('home');
    const stain = hero && hero.querySelector('.hero-stain');
    if (!hero || !stain) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const coarse = window.matchMedia('(pointer: coarse)');
    const narrow = window.matchMedia('(max-width: 1023px)');
    const canFollow = () => !reduce.matches && !coarse.matches && !narrow.matches;

    const influence = 0.14;
    const maxShift = 64;
    const ease = 0.03;

    let x = 0;
    let y = 0;
    let tx = 0;
    let ty = 0;
    let raf = 0;

    const paint = () => {
        stain.style.transform = 'translate3d(calc(var(--stain-x) + ' + x.toFixed(2) + 'px), calc(var(--stain-y) + ' + y.toFixed(2) + 'px), 0) translate(-50%, -50%)';
    };

    const park = () => {
        if (raf) cancelAnimationFrame(raf);
        raf = 0;
        x = 0;
        y = 0;
        tx = 0;
        ty = 0;
        stain.style.transform = '';
    };

    const tick = () => {
        x += (tx - x) * ease;
        y += (ty - y) * ease;
        paint();
        if (Math.abs(tx - x) > 0.3 || Math.abs(ty - y) > 0.3) {
            raf = requestAnimationFrame(tick);
            return;
        }
        x = tx;
        y = ty;
        paint();
        raf = 0;
    };

    const nudge = (clientX, clientY) => {
        const box = hero.getBoundingClientRect();
        const stainBox = stain.getBoundingClientRect();
        const originX = stainBox.left + stainBox.width / 2 - x;
        const originY = stainBox.top + stainBox.height / 2 - y;
        let dx = (clientX - originX) * influence;
        let dy = (clientY - originY) * influence;
        const dist = Math.hypot(dx, dy);
        if (dist > maxShift) {
            dx = (dx / dist) * maxShift;
            dy = (dy / dist) * maxShift;
        }
        tx = dx;
        ty = dy;
        if (!raf) raf = requestAnimationFrame(tick);
    };

    hero.addEventListener('pointermove', (event) => {
        if (!canFollow()) {
            if (stain.style.transform) park();
            return;
        }
        nudge(event.clientX, event.clientY);
    }, { passive: true });

    hero.addEventListener('pointerleave', () => {
        if (!canFollow()) return;
        tx = 0;
        ty = 0;
        if (!raf) raf = requestAnimationFrame(tick);
    });

    const onMode = () => {
        if (!canFollow()) park();
    };
    reduce.addEventListener('change', onMode);
    coarse.addEventListener('change', onMode);
    narrow.addEventListener('change', onMode);
}

bindHeroStain();

function bindSkillsCarousel() {
    const root = document.querySelector('[data-skills-carousel]');
    const track = root && root.querySelector('[data-skills-track]');
    const slides = track ? [...track.querySelectorAll('[data-skills-slide]')] : [];
    if (!root || !track || slides.length === 0) return;

    const dots = [...root.querySelectorAll('[data-skills-dot]')];
    const prev = root.querySelector('[data-skills-prev]');
    const next = root.querySelector('[data-skills-next]');
    const narrow = window.matchMedia('(max-width: 767px)');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

    const centerOf = (slide) => slide.offsetLeft + slide.offsetWidth / 2;

    const nearest = () => {
        const mid = track.scrollLeft + track.clientWidth / 2;
        let index = 0;
        let best = Infinity;
        slides.forEach((slide, i) => {
            const dist = Math.abs(centerOf(slide) - mid);
            if (dist < best) {
                best = dist;
                index = i;
            }
        });
        return index;
    };

    const paint = () => {
        const mobile = narrow.matches;
        root.classList.toggle('is-ready', mobile);
        track.tabIndex = mobile ? 0 : -1;
        if (mobile) {
            track.setAttribute('role', 'region');
            track.setAttribute('aria-roledescription', root.dataset.carouselRole || 'carrossel');
            track.setAttribute('aria-label', root.dataset.carouselLabel || 'Grupos de tecnologias');
        } else {
            track.removeAttribute('role');
            track.removeAttribute('aria-roledescription');
            track.removeAttribute('aria-label');
        }

        if (!mobile || reduce.matches) {
            slides.forEach((slide) => {
                slide.style.transform = '';
                slide.style.opacity = '';
            });
        } else {
            const mid = track.scrollLeft + track.clientWidth / 2;
            slides.forEach((slide) => {
                const dist = (centerOf(slide) - mid) / (slide.offsetWidth * 1.35);
                const clamped = Math.max(-1, Math.min(1, dist));
                const abs = Math.abs(clamped);
                const rotate = (clamped * -12).toFixed(2);
                const lift = (abs * 10).toFixed(1);
                const scale = (1 - abs * 0.06).toFixed(3);
                slide.style.transform = 'perspective(1000px) rotateY(' + rotate + 'deg) translateY(' + lift + 'px) scale(' + scale + ')';
                slide.style.opacity = (1 - abs * 0.38).toFixed(3);
            });
        }

        if (!mobile) return;

        const index = nearest();
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
        dots.forEach((dot, i) => {
            const on = i === index;
            dot.classList.toggle('is-active', on);
            if (on) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
        if (prev) prev.disabled = index === 0;
        if (next) next.disabled = index === slides.length - 1;
    };

    const go = (index) => {
        const slide = slides[Math.max(0, Math.min(slides.length - 1, index))];
        if (!slide) return;
        track.scrollTo({
            left: Math.max(0, centerOf(slide) - track.clientWidth / 2),
            behavior: reduce.matches ? 'auto' : 'smooth',
        });
    };

    let raf = 0;
    track.addEventListener('scroll', () => {
        if (raf) return;
        raf = requestAnimationFrame(() => {
            raf = 0;
            paint();
        });
    }, { passive: true });

    if (prev) prev.addEventListener('click', () => go(nearest() - 1));
    if (next) next.addEventListener('click', () => go(nearest() + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => go(i)));

    track.addEventListener('keydown', (event) => {
        if (!narrow.matches) return;
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            go(nearest() + 1);
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            go(nearest() - 1);
        }
    });

    narrow.addEventListener('change', paint);
    reduce.addEventListener('change', paint);
    window.addEventListener('resize', paint, { passive: true });
    paint();
}

bindSkillsCarousel();
bindProjectsCarousel();
bindScrollReveal();

function bindProjectsCarousel() {
    const root = document.querySelector('[data-projects-carousel]');
    const track = root && root.querySelector('[data-projects-track]');
    const originals = track ? [...track.querySelectorAll('[data-projects-slide]')] : [];
    if (!root || !track || originals.length === 0) return;

    const count = originals.length;
    const makeClone = (slide) => {
        const clone = slide.cloneNode(true);
        clone.classList.remove('is-active');
        clone.setAttribute('aria-hidden', 'true');
        clone.dataset.projectsClone = 'true';
        return clone;
    };

    const beforeFrag = document.createDocumentFragment();
    const afterFrag = document.createDocumentFragment();
    originals.forEach((slide) => {
        beforeFrag.appendChild(makeClone(slide));
        afterFrag.appendChild(makeClone(slide));
    });
    track.insertBefore(beforeFrag, originals[0]);
    track.appendChild(afterFrag);

    const slides = [...track.querySelectorAll('[data-projects-slide]')];
    const dots = [...root.querySelectorAll('[data-projects-dot]')];
    const prev = root.querySelector('[data-projects-prev]');
    const next = root.querySelector('[data-projects-next]');
    const counter = root.querySelector('[data-projects-counter]');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const total = String(count).padStart(2, '0');

    const pad = (n) => String(n).padStart(2, '0');
    const centerOf = (slide) => slide.offsetLeft + slide.offsetWidth / 2;
    const setSpan = () => slides[count * 2].offsetLeft - slides[count].offsetLeft;

    const nearestDom = () => {
        const mid = track.scrollLeft + track.clientWidth / 2;
        let index = count;
        let best = Infinity;
        slides.forEach((slide, i) => {
            const dist = Math.abs(centerOf(slide) - mid);
            if (dist < best) {
                best = dist;
                index = i;
            }
        });
        return index;
    };

    const paint = () => {
        const domIndex = nearestDom();
        const logical = ((domIndex % count) + count) % count;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === domIndex));
        dots.forEach((dot, i) => {
            const on = i === logical;
            dot.classList.toggle('is-active', on);
            if (on) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
        if (counter) counter.textContent = pad(logical + 1) + ' / ' + total;
        if (prev) prev.disabled = false;
        if (next) next.disabled = false;
    };

    const jumpTo = (domIndex) => {
        const target = slides[domIndex];
        if (!target) return;
        const prevSnap = track.style.scrollSnapType;
        track.style.scrollSnapType = 'none';
        track.scrollLeft = Math.max(0, centerOf(target) - track.clientWidth / 2);
        paint();
        requestAnimationFrame(() => {
            track.style.scrollSnapType = prevSnap;
        });
    };

    const normalize = () => {
        const domIndex = nearestDom();
        if (domIndex < count) {
            const prevSnap = track.style.scrollSnapType;
            track.style.scrollSnapType = 'none';
            track.scrollLeft += setSpan();
            paint();
            requestAnimationFrame(() => {
                track.style.scrollSnapType = prevSnap;
            });
        } else if (domIndex >= count * 2) {
            const prevSnap = track.style.scrollSnapType;
            track.style.scrollSnapType = 'none';
            track.scrollLeft -= setSpan();
            paint();
            requestAnimationFrame(() => {
                track.style.scrollSnapType = prevSnap;
            });
        }
    };

    const goDom = (domIndex) => {
        const clamped = Math.max(0, Math.min(slides.length - 1, domIndex));
        const target = slides[clamped];
        if (!target) return;
        track.scrollTo({
            left: Math.max(0, centerOf(target) - track.clientWidth / 2),
            behavior: reduce.matches ? 'auto' : 'smooth',
        });
    };

    let raf = 0;
    let settleTimer = 0;
    track.addEventListener('scroll', () => {
        if (!raf) {
            raf = requestAnimationFrame(() => {
                raf = 0;
                paint();
            });
        }
        clearTimeout(settleTimer);
        settleTimer = setTimeout(normalize, 140);
    }, { passive: true });

    if (prev) prev.addEventListener('click', () => goDom(nearestDom() - 1));
    if (next) next.addEventListener('click', () => goDom(nearestDom() + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => goDom(count + i)));
    slides.forEach((slide, i) => {
        slide.addEventListener('click', () => {
            if (i !== nearestDom()) goDom(i);
        });
    });

    track.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            goDom(nearestDom() + 1);
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            goDom(nearestDom() - 1);
        }
    });

    reduce.addEventListener('change', paint);
    window.addEventListener('resize', () => {
        const logical = ((nearestDom() % count) + count) % count;
        jumpTo(count + logical);
    }, { passive: true });

    let hovered = false;
    let focused = false;
    let autoplay = 0;
    const restart = () => {
        clearInterval(autoplay);
        autoplay = setInterval(() => {
            if (hovered || focused || document.hidden || reduce.matches) return;
            goDom(nearestDom() + 1);
        }, 5000);
    };
    root.addEventListener('pointerenter', () => { hovered = true; });
    root.addEventListener('pointerleave', () => { hovered = false; restart(); });
    root.addEventListener('focusin', () => { focused = true; });
    root.addEventListener('focusout', (e) => {
        if (root.contains(e.relatedTarget)) return;
        focused = false;
        restart();
    });
    track.addEventListener('touchstart', restart, { passive: true });
    root.addEventListener('click', restart);

    jumpTo(count);
    restart();
}

function revealPlays(kind, narrow) {
    if (narrow) return kind !== 'card';
    return kind !== 'band';
}

function assertRevealPlays() {
    const cases = [
        ['card', true, false],
        ['band', true, true],
        ['block', true, true],
        ['card', false, true],
        ['band', false, false],
        ['block', false, true],
    ];
    cases.forEach(([kind, narrow, expected]) => {
        if (revealPlays(kind, narrow) !== expected) {
            throw new Error('revealPlays(' + kind + ', ' + narrow + ')');
        }
    });
}

function bindScrollReveal() {
    assertRevealPlays();
    const nodes = [...document.querySelectorAll('.reveal-on-scroll')];
    if (!nodes.length || !('IntersectionObserver' in window)) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const narrow = window.matchMedia('(max-width: 767px)');
    const kindOf = (el) => {
        if (el.classList.contains('skills-card')) return 'card';
        if (el.hasAttribute('data-skills-carousel')) return 'band';
        return 'block';
    };
    const finish = (el) => {
        el.dataset.revealed = '1';
        el.classList.add('is-in');
    };
    const showAll = () => {
        nodes.forEach((el) => {
            el.classList.remove('will-reveal');
            finish(el);
        });
    };

    if (reduce.matches) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            finish(entry.target);
            observer.unobserve(entry.target);
        });
    }, { threshold: 0 });

    const arm = (el) => {
        if (el.dataset.revealed === '1') {
            el.classList.remove('will-reveal');
            el.classList.add('is-in');
            return;
        }
        el.classList.remove('will-reveal');
        if (!revealPlays(kindOf(el), narrow.matches)) {
            el.classList.add('is-in');
            return;
        }
        const box = el.getBoundingClientRect();
        if (box.top < window.innerHeight && box.bottom > 0) {
            finish(el);
            return;
        }
        el.classList.remove('is-in');
        el.classList.add('will-reveal');
        observer.observe(el);
    };

    nodes.forEach(arm);

    reduce.addEventListener('change', () => {
        if (reduce.matches) showAll();
    });

    narrow.addEventListener('change', () => {
        observer.disconnect();
        nodes.forEach(arm);
    });
}

// Smooth scroll. Com movimento reduzido o salto é imediato.
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        target.scrollIntoView({
            behavior: reduce ? 'auto' : 'smooth',
            block: 'start'
        });
    });
});

function bindSectionSpy() {
    const ids = ['home', 'about', 'skills', 'projects', 'contact'];
    const sections = ids.map((id) => document.getElementById(id)).filter(Boolean);
    const links = [...document.querySelectorAll('#main-header a[href^="#"]')].filter((link) => {
        return ids.includes(link.getAttribute('href').slice(1));
    });
    if (sections.length === 0 || links.length === 0) return;

    const paint = (id) => {
        links.forEach((link) => {
            const on = link.getAttribute('href') === '#' + id;
            if (on) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
    };

    const currentId = () => {
        const line = (document.getElementById('main-header')?.offsetHeight || 0) + 1;
        let best = sections[0];
        let bestDist = Infinity;
        sections.forEach((section) => {
            const dist = Math.abs(section.getBoundingClientRect().top - line);
            if (dist < bestDist) {
                best = section;
                bestDist = dist;
            }
        });
        return best.id;
    };

    if (!('IntersectionObserver' in window)) {
        paint(sections[0].id);
        return;
    }

    const observer = new IntersectionObserver(() => {
        paint(currentId());
    }, { threshold: [0, 0.25, 0.5, 0.75, 1] });

    sections.forEach((section) => observer.observe(section));
    paint(currentId());
    window.addEventListener('hashchange', () => paint(currentId()));
    window.addEventListener('load', () => paint(currentId()));
}

bindSectionSpy();

function registerServiceWorker() {
    if (!('serviceWorker' in navigator)) return;
    const secure = location.protocol === 'https:' ||
        location.hostname === 'localhost' ||
        location.hostname === '127.0.0.1' ||
        location.hostname.includes('.ddev.site') ||
        location.hostname.includes('.local');
    if (!secure) return;

    navigator.serviceWorker.getRegistrations()
        .then((regs) => Promise.all(
            regs
                .filter((reg) => (reg.active || reg.waiting || reg.installing)?.scriptURL.includes('/assets/js/sw.js'))
                .map((reg) => reg.unregister())
        ))
        .then(() => navigator.serviceWorker.register('/sw.js'))
        .catch((err) => {
            console.warn('Service Worker não pôde ser registrado:', err.message);
        });
}

function loadAnalytics() {
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    window.gtag = gtag;
    gtag('js', new Date());
    gtag('config', 'G-V8Q40NWWTR');
    const script = document.createElement('script');
    script.src = 'https://www.googletagmanager.com/gtag/js?id=G-V8Q40NWWTR';
    script.async = true;
    document.head.appendChild(script);
}

function runDeferredWork() {
    if (runDeferredWork.started) return;
    runDeferredWork.started = true;
    loadAnalytics();
    registerServiceWorker();
}

function scheduleDeferredWork() {
    const onScroll = () => {
        if (window.scrollY > 40) start();
    };
    function start() {
        window.removeEventListener('pointerdown', start);
        window.removeEventListener('keydown', start);
        window.removeEventListener('scroll', onScroll);
        runDeferredWork();
    }
    window.addEventListener('pointerdown', start, { once: true, passive: true });
    window.addEventListener('keydown', start, { once: true });
    window.addEventListener('scroll', onScroll, { passive: true });
    setTimeout(start, 15000);
}

scheduleDeferredWork();

