let isPillExpandedManually = false;
let manualExpandScrollY = 0;
let lenisInstance = null;

function getScrollTop() {
    return lenisInstance ? lenisInstance.scroll : window.scrollY;
}

function setNavbarCollapsed(collapsed) {
    const navbar = document.getElementById('floatingNavbar');
    const cartDot = document.getElementById('collapsedCartDot');
    if (!navbar) return;

    navbar.classList.toggle('is-collapsed', collapsed);
    if (cartDot) {
        cartDot.classList.toggle('hidden', !collapsed);
        cartDot.classList.toggle('inline-flex', collapsed);
    }
}

function handleLogoClick() {
    const navbar = document.getElementById('floatingNavbar');
    if (!navbar) return;

    const currentScrollY = getScrollTop();

    if (navbar.classList.contains('is-collapsed')) {
        isPillExpandedManually = true;
        manualExpandScrollY = currentScrollY;
        setNavbarCollapsed(false);
    } else if (currentScrollY > 80) {
        isPillExpandedManually = false;
        setNavbarCollapsed(true);
        document.getElementById('mobileMenu')?.classList.add('hidden');
    } else {
        window.location.href = document.body.dataset.homeUrl;
    }
}

function toggleCartDrawer(open) {
    const drawer = document.getElementById('cartDrawer');
    if (!drawer) return;

    drawer.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);

    if (lenisInstance) {
        if (open) {
            lenisInstance.stop();
        } else {
            lenisInstance.start();
        }
    }
}

function toggleMobileMenu() {
    document.getElementById('mobileMenu')?.classList.toggle('hidden');
}

function initLenis(onScrollCallback, syncWithGsap) {
    if (typeof window.Lenis !== 'function') {
        return null;
    }

    const lenis = new window.Lenis({
        autoRaf: !syncWithGsap,
        lerp: 0.085,
        smoothWheel: true,
        wheelMultiplier: 1,
        touchMultiplier: 1,
        allowNestedScroll: true,
        stopInertiaOnNavigate: true,
        respectReducedMotion: true,
    });

    lenis.on('scroll', () => {
        if (typeof onScrollCallback === 'function') {
            onScrollCallback();
        }
        if (syncWithGsap && typeof window.ScrollTrigger !== 'undefined') {
            window.ScrollTrigger.update();
        }
    });

    if (syncWithGsap) {
        window.gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        window.gsap.ticker.lagSmoothing(0);
    }

    window.lenisInstance = lenis;
    return lenis;
}

function splitHeadingWords(heading) {
    if (heading.dataset.wordsSplit === '1') {
        return Array.from(heading.querySelectorAll('.reveal-word'));
    }

    const fullText = heading.textContent.replace(/\s+/g, ' ').trim();
    if (!fullText) return [];

    heading.setAttribute('aria-label', fullText);
    heading.dataset.wordsSplit = '1';

    const wordSpans = [];

    function wrapTextNode(node) {
        const text = node.textContent;
        if (!text || !text.trim()) return;

        const parts = text.split(/(\s+)/);
        const fragment = document.createDocumentFragment();

        parts.forEach((part) => {
            if (!part) return;
            if (/^\s+$/.test(part)) {
                fragment.appendChild(document.createTextNode(' '));
            } else {
                const mask = document.createElement('span');
                mask.className = 'reveal-word-mask';
                mask.setAttribute('aria-hidden', 'true');

                const word = document.createElement('span');
                word.className = 'reveal-word';
                word.textContent = part;

                mask.appendChild(word);
                fragment.appendChild(mask);
                wordSpans.push(word);
            }
        });

        node.parentNode.replaceChild(fragment, node);
    }

    function walk(parent) {
        Array.from(parent.childNodes).forEach((child) => {
            if (child.nodeType === Node.TEXT_NODE) {
                wrapTextNode(child);
            } else if (child.nodeType === Node.ELEMENT_NODE) {
                walk(child);
            }
        });
    }

    walk(heading);
    return wordSpans;
}

function getDirectRevealItems(group) {
    return Array.from(group.querySelectorAll('[data-reveal-item]')).filter(
        (item) => item.closest('[data-reveal-stagger]') === group
    );
}

function initScrollAnimations() {
    if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const gsap = window.gsap;
    const ScrollTrigger = window.ScrollTrigger;

    // 1. Word-by-word heading reveals
    document.querySelectorAll('[data-reveal-words]').forEach((heading) => {
        const words = splitHeadingWords(heading);
        if (!words.length) return;

        const mode = heading.dataset.revealWords;
        const wordStagger = Math.min(0.055, Math.max(0.025, 0.42 / words.length));
        const parentItem = heading.closest('[data-reveal-item]');

        gsap.set(words, { yPercent: 105, opacity: 0 });

        if (mode === 'load') {
            gsap.to(words, {
                yPercent: 0,
                opacity: 1,
                duration: 0.55,
                ease: 'power3.out',
                stagger: wordStagger,
                delay: 0.05,
                clearProps: 'transform,opacity,willChange',
            });
            return;
        }

        gsap.to(words, {
            yPercent: 0,
            opacity: 1,
            duration: 0.55,
            ease: 'power3.out',
            stagger: wordStagger,
            delay: parentItem ? 0.12 : 0,
            clearProps: 'transform,opacity,willChange',
            scrollTrigger: {
                trigger: parentItem || heading,
                start: 'top 90%',
                once: true,
            },
        });
    });

    // 2. Staggered groups (elements enter one by one)
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        const items = getDirectRevealItems(group);
        if (!items.length) return;

        const mode = group.dataset.revealStagger;
        items.forEach((item) => item.classList.add('is-revealing'));

        if (mode === 'load') {
            gsap.set(items, { y: 18, opacity: 0 });
            gsap.to(items, {
                y: 0,
                opacity: 1,
                duration: 0.5,
                ease: 'power2.out',
                stagger: 0.07,
                delay: 0.16,
                clearProps: 'transform,opacity,willChange',
                onComplete: () => {
                    items.forEach((item) => item.classList.remove('is-revealing'));
                },
            });
            return;
        }

        gsap.set(items, { y: 24, opacity: 0 });
        gsap.to(items, {
            y: 0,
            opacity: 1,
            duration: 0.55,
            ease: 'power2.out',
            stagger: 0.085,
            clearProps: 'transform,opacity,willChange',
            scrollTrigger: {
                trigger: group,
                start: 'top 88%',
                once: true,
            },
            onComplete: () => {
                items.forEach((item) => item.classList.remove('is-revealing'));
            },
        });
    });

    // 3. Standalone reveal items (not inside a stagger group)
    document.querySelectorAll('[data-reveal-item]').forEach((item) => {
        if (item.closest('[data-reveal-stagger]')) return;

        item.classList.add('is-revealing');
        gsap.set(item, { y: 24, opacity: 0 });
        gsap.to(item, {
            y: 0,
            opacity: 1,
            duration: 0.58,
            ease: 'power2.out',
            clearProps: 'transform,opacity,willChange',
            scrollTrigger: {
                trigger: item,
                start: 'top 88%',
                once: true,
            },
            onComplete: () => {
                item.classList.remove('is-revealing');
            },
        });
    });

    // 4. Footer stagger reveal (existing .footer-reveal-item markers)
    const footer = document.querySelector('footer');
    if (footer) {
        const footerItems = Array.from(footer.querySelectorAll('.footer-reveal-item'));
        if (footerItems.length) {
            footerItems.forEach((item) => item.classList.add('is-revealing'));
            gsap.set(footerItems, { y: 18, opacity: 0 });
            gsap.to(footerItems, {
                y: 0,
                opacity: 1,
                duration: 0.5,
                ease: 'power2.out',
                stagger: 0.08,
                clearProps: 'transform,opacity,willChange',
                scrollTrigger: {
                    trigger: footer,
                    start: 'top 92%',
                    once: true,
                },
                onComplete: () => {
                    footerItems.forEach((item) => item.classList.remove('is-revealing'));
                },
            });
        }
    }

    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    }, { once: true });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-email-user][data-email-domain]').forEach((element) => {
        const email = `${element.dataset.emailUser}@${element.dataset.emailDomain}`;
        element.textContent = email;

        if (element.tagName === 'A') {
            element.href = `mailto:${email}`;
        }
    });

    const floatingNavbar = document.getElementById('floatingNavbar');
    const hasGsapScrollTrigger = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

    if (hasGsapScrollTrigger) {
        window.gsap.registerPlugin(window.ScrollTrigger);
        window.ScrollTrigger.config({ ignoreMobileResize: true, limitCallbacks: true });
    }

    function handleScrollNavbar() {
        const currentScrollY = getScrollTop();

        if (currentScrollY <= 80) {
            isPillExpandedManually = false;
            setNavbarCollapsed(false);
        } else {
            if (isPillExpandedManually && Math.abs(currentScrollY - manualExpandScrollY) > 40) {
                isPillExpandedManually = false;
                document.getElementById('mobileMenu')?.classList.add('hidden');
            }

            if (!isPillExpandedManually) {
                setNavbarCollapsed(true);
            }
        }
    }

    lenisInstance = initLenis(handleScrollNavbar, hasGsapScrollTrigger);

    handleScrollNavbar();
    if (!lenisInstance) {
        window.addEventListener('scroll', handleScrollNavbar, { passive: true });
    }

    initScrollAnimations();

    document.addEventListener('click', (event) => {
        const anchor = event.target.closest('a[href*="#"]');
        if (anchor && lenisInstance && !anchor.hasAttribute('download') && (!anchor.target || anchor.target === '_self')) {
            try {
                const url = new URL(anchor.href, window.location.href);
                if (
                    url.origin === window.location.origin &&
                    url.pathname === window.location.pathname &&
                    url.hash.length > 1
                ) {
                    const target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
                    if (target) {
                        event.preventDefault();
                        lenisInstance.scrollTo(target, { offset: -84 });
                        history.pushState(null, '', url.hash);
                    }
                }
            } catch {
                // Ignore malformed hrefs and fall back to default browser navigation
            }
        }

        if (floatingNavbar && !floatingNavbar.contains(event.target) && getScrollTop() > 80) {
            isPillExpandedManually = false;
            setNavbarCollapsed(true);
            document.getElementById('mobileMenu')?.classList.add('hidden');
        }
    });
});
