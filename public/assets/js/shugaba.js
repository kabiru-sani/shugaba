(function () {
    'use strict';

    function initShugabaUI() {
        const header = document.getElementById('sg-header');
        const backTop = document.getElementById('sg-back-top');

        function handleScroll() {
            const y = window.scrollY || window.pageYOffset;
            if (header) {
                header.classList.toggle('is-scrolled', y > 36);
            }
            if (backTop) {
                backTop.classList.toggle('visible', y > 420);
            }
        }

        handleScroll();
        window.addEventListener('scroll', handleScroll, { passive: true });

        if (backTop && !backTop.dataset.bound) {
            backTop.dataset.bound = '1';
            backTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Mobile Drawer
        const toggleBtn = document.getElementById('sg-mobile-toggle');
        const closeBtn = document.getElementById('sg-drawer-close');
        const drawer = document.getElementById('sg-drawer');
        const backdrop = document.getElementById('sg-drawer-backdrop');

        function openDrawer() {
            if (!drawer || !backdrop) return;
            drawer.classList.add('open');
            backdrop.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeDrawer() {
            if (!drawer || !backdrop) return;
            drawer.classList.remove('open');
            backdrop.classList.remove('open');
            document.body.style.overflow = '';
        }

        if (toggleBtn && !toggleBtn.dataset.bound) {
            toggleBtn.dataset.bound = '1';
            toggleBtn.addEventListener('click', openDrawer);
        }
        if (closeBtn && !closeBtn.dataset.bound) {
            closeBtn.dataset.bound = '1';
            closeBtn.addEventListener('click', closeDrawer);
        }
        if (backdrop && !backdrop.dataset.bound) {
            backdrop.dataset.bound = '1';
            backdrop.addEventListener('click', closeDrawer);
        }

        // Hero 3-Facet Portrait Switcher & Subtle Luxury Parallax
        const heroStage = document.getElementById('sg-hero-stage');
        const heroMainImg = document.getElementById('sg-hero-main-img');
        const heroCardTitle = document.getElementById('sg-hero-card-title');
        const heroCardSub = document.getElementById('sg-hero-card-sub');
        const heroSwitcher = document.getElementById('sg-hero-switcher');

        if (heroSwitcher && heroMainImg && !heroSwitcher.dataset.bound) {
            heroSwitcher.dataset.bound = '1';
            const pills = Array.from(heroSwitcher.querySelectorAll('[data-hero-portrait]'));
            let activeIndex = Math.max(0, pills.findIndex(function (p) { return p.classList.contains('active'); }));
            let autoTimer = null;
            let isPaused = false;

            // Preload all 3 portraits so auto-slide crossfades seamlessly
            pills.forEach(function (pill) {
                if (pill.dataset.heroPortrait) {
                    const preload = new Image();
                    preload.src = pill.dataset.heroPortrait;
                }
            });

            function activateSlide(index) {
                if (!pills.length) return;
                const nextIndex = (index + pills.length) % pills.length;
                const pill = pills[nextIndex];
                const nextSrc = pill.dataset.heroPortrait;
                if (!nextSrc) return;

                activeIndex = nextIndex;
                pills.forEach(function (p, i) { p.classList.toggle('active', i === activeIndex); });

                if (heroMainImg.getAttribute('src') === nextSrc) return;

                heroMainImg.classList.add('is-fading');
                window.setTimeout(function () {
                    heroMainImg.src = nextSrc;
                    if (heroCardTitle && pill.dataset.heroTitle) heroCardTitle.textContent = pill.dataset.heroTitle;
                    if (heroCardSub && pill.dataset.heroSub) heroCardSub.textContent = pill.dataset.heroSub;
                    heroMainImg.classList.remove('is-fading');
                }, 180);
            }

            function startAutoSlide() {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                stopAutoSlide();
                autoTimer = window.setInterval(function () {
                    if (!isPaused && !document.hidden) {
                        activateSlide(activeIndex + 1);
                    }
                }, 4500);
            }

            function stopAutoSlide() {
                if (autoTimer) {
                    window.clearInterval(autoTimer);
                    autoTimer = null;
                }
            }

            pills.forEach(function (pill, idx) {
                pill.addEventListener('click', function () {
                    activateSlide(idx);
                    startAutoSlide();
                });
            });

            [heroStage, heroSwitcher].forEach(function (el) {
                if (!el) return;
                el.addEventListener('mouseenter', function () { isPaused = true; });
                el.addEventListener('mouseleave', function () { isPaused = false; });
                el.addEventListener('focusin', function () { isPaused = true; });
                el.addEventListener('focusout', function () { isPaused = false; });
            });

            startAutoSlide();
        }

        if (heroStage && !heroStage.dataset.parallaxBound && window.matchMedia('(pointer: fine) and (prefers-reduced-motion: no-preference)').matches) {
            heroStage.dataset.parallaxBound = '1';
            const layers = Array.from(heroStage.querySelectorAll('[data-parallax]'));

            heroStage.addEventListener('mousemove', function (e) {
                const rect = heroStage.getBoundingClientRect();
                const nx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                const ny = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                layers.forEach(function (el) {
                    const depth = parseFloat(el.dataset.parallax || '8');
                    el.style.transform = 'translate3d(' + (nx * depth).toFixed(1) + 'px, ' + (ny * depth).toFixed(1) + 'px, 0)';
                });
            });

            heroStage.addEventListener('mouseleave', function () {
                layers.forEach(function (el) {
                    el.style.transform = 'translate3d(0, 0, 0)';
                });
            });
        }

        // Awards Carousel & Citation Lightbox
        const track = document.getElementById('sg-awards-track');
        const prevBtn = document.getElementById('sg-awards-prev');
        const nextBtn = document.getElementById('sg-awards-next');
        const dotsWrap = document.getElementById('sg-awards-dots');

        if (track && !track.dataset.bound) {
            track.dataset.bound = '1';
            const cards = Array.from(track.querySelectorAll('.sg-award-card'));
            const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('.sg-award-dot')) : [];

            function getStepWidth() {
                if (!cards.length) return 360;
                const style = window.getComputedStyle(track);
                const gap = parseFloat(style.gap || '26');
                return cards[0].getBoundingClientRect().width + gap;
            }

            function updateDots() {
                if (!dots.length || !cards.length) return;
                const step = getStepWidth();
                const idx = Math.min(dots.length - 1, Math.max(0, Math.round(track.scrollLeft / step)));
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('active', i === idx);
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    const step = getStepWidth();
                    if (track.scrollLeft <= 10) {
                        track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
                    } else {
                        track.scrollBy({ left: -step, behavior: 'smooth' });
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    const step = getStepWidth();
                    if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10) {
                        track.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        track.scrollBy({ left: step, behavior: 'smooth' });
                    }
                });
            }

            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    track.scrollTo({ left: i * getStepWidth(), behavior: 'smooth' });
                });
            });

            track.addEventListener('scroll', updateDots, { passive: true });
            updateDots();

            // Lightbox inspection
            const lightbox = document.getElementById('sg-award-lightbox');
            const lbImg = document.getElementById('sg-lb-img');
            const lbCat = document.getElementById('sg-lb-cat');
            const lbTitle = document.getElementById('sg-lb-title');
            const lbIssuer = document.getElementById('sg-lb-issuer');
            const lbDesc = document.getElementById('sg-lb-desc');
            const lbClose = document.getElementById('sg-lb-close');

            function closeLightbox() {
                if (!lightbox) return;
                lightbox.classList.remove('open');
                document.body.style.overflow = '';
            }

            cards.forEach(function (card) {
                function openCard() {
                    if (!lightbox) return;
                    if (lbImg) {
                        lbImg.src = card.dataset.image || '';
                        lbImg.alt = card.dataset.title || '';
                    }
                    if (lbCat) lbCat.textContent = (card.dataset.category || '') + ' • ' + (card.dataset.year || '');
                    if (lbTitle) lbTitle.textContent = card.dataset.title || '';
                    if (lbIssuer) lbIssuer.textContent = card.dataset.issuer || '';
                    if (lbDesc) lbDesc.textContent = card.dataset.citation || '';
                    lightbox.classList.add('open');
                    document.body.style.overflow = 'hidden';
                }
                card.addEventListener('click', openCard);
                card.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openCard();
                    }
                });
            });

            if (lbClose) lbClose.addEventListener('click', closeLightbox);
            if (lightbox) {
                lightbox.addEventListener('click', function (e) {
                    if (e.target === lightbox) closeLightbox();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeLightbox();
            });
        }

        // Visual Journey Gallery Carousel, Category Filter & Cinema Lightbox
        const gTrack = document.getElementById('sg-gallery-track');
        const gPrev = document.getElementById('sg-gallery-prev');
        const gNext = document.getElementById('sg-gallery-next');
        const gDotsWrap = document.getElementById('sg-gallery-dots');
        const gFiltersWrap = document.getElementById('sg-gallery-filters');

        if (gTrack && !gTrack.dataset.bound) {
            gTrack.dataset.bound = '1';
            const allItems = Array.from(gTrack.querySelectorAll('.sg-gallery-item'));
            const filterBtns = gFiltersWrap ? Array.from(gFiltersWrap.querySelectorAll('[data-gallery-filter]')) : [];
            let visibleItems = allItems.slice();
            let currentLightboxIndex = 0;

            function getGalleryStep() {
                if (!visibleItems.length) return 360;
                const style = window.getComputedStyle(gTrack);
                const gap = parseFloat(style.gap || '24');
                return visibleItems[0].getBoundingClientRect().width + gap;
            }

            function renderGalleryDots() {
                if (!gDotsWrap) return;
                gDotsWrap.innerHTML = '';
                visibleItems.forEach(function (_, idx) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'sg-award-dot' + (idx === 0 ? ' active' : '');
                    btn.setAttribute('aria-label', 'Go to photo ' + (idx + 1));
                    btn.addEventListener('click', function () {
                        gTrack.scrollTo({ left: idx * getGalleryStep(), behavior: 'smooth' });
                    });
                    gDotsWrap.appendChild(btn);
                });
            }

            function syncGalleryDots() {
                if (!gDotsWrap || !visibleItems.length) return;
                const dots = Array.from(gDotsWrap.querySelectorAll('.sg-award-dot'));
                const step = getGalleryStep();
                const idx = Math.min(dots.length - 1, Math.max(0, Math.round(gTrack.scrollLeft / step)));
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('active', i === idx);
                });
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const cat = btn.dataset.galleryFilter || 'all';
                    filterBtns.forEach(function (b) {
                        b.classList.toggle('active', b === btn);
                    });
                    allItems.forEach(function (item) {
                        const show = cat === 'all' || item.dataset.category === cat;
                        item.classList.toggle('is-hidden', !show);
                    });
                    visibleItems = allItems.filter(function (item) {
                        return !item.classList.contains('is-hidden');
                    });
                    gTrack.scrollTo({ left: 0, behavior: 'smooth' });
                    renderGalleryDots();
                });
            });

            if (gPrev) {
                gPrev.addEventListener('click', function () {
                    const step = getGalleryStep();
                    if (gTrack.scrollLeft <= 10) {
                        gTrack.scrollTo({ left: gTrack.scrollWidth, behavior: 'smooth' });
                    } else {
                        gTrack.scrollBy({ left: -step, behavior: 'smooth' });
                    }
                });
            }

            if (gNext) {
                gNext.addEventListener('click', function () {
                    const step = getGalleryStep();
                    if (gTrack.scrollLeft + gTrack.clientWidth >= gTrack.scrollWidth - 10) {
                        gTrack.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        gTrack.scrollBy({ left: step, behavior: 'smooth' });
                    }
                });
            }

            gTrack.addEventListener('scroll', syncGalleryDots, { passive: true });
            renderGalleryDots();

            // Full-Screen Gallery Lightbox
            const gLightbox = document.getElementById('sg-gallery-lightbox');
            const glbImg = document.getElementById('sg-glb-img');
            const glbCat = document.getElementById('sg-glb-cat');
            const glbLoc = document.getElementById('sg-glb-loc');
            const glbCount = document.getElementById('sg-glb-count');
            const glbTitle = document.getElementById('sg-glb-title');
            const glbCaption = document.getElementById('sg-glb-caption');
            const glbClose = document.getElementById('sg-glb-close');
            const glbPrev = document.getElementById('sg-glb-prev');
            const glbNext = document.getElementById('sg-glb-next');

            function showLightboxSlide(index) {
                if (!visibleItems.length || !gLightbox) return;
                currentLightboxIndex = (index + visibleItems.length) % visibleItems.length;
                const item = visibleItems[currentLightboxIndex];
                if (glbImg) {
                    glbImg.src = item.dataset.image || '';
                    glbImg.alt = item.dataset.title || '';
                }
                if (glbCat) glbCat.textContent = item.dataset.categoryLabel || '';
                if (glbLoc) glbLoc.textContent = item.dataset.location || '';
                if (glbCount) glbCount.textContent = (currentLightboxIndex + 1) + ' / ' + visibleItems.length;
                if (glbTitle) glbTitle.textContent = item.dataset.title || '';
                if (glbCaption) glbCaption.textContent = item.dataset.caption || '';
                gLightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeGalleryLightbox() {
                if (!gLightbox) return;
                gLightbox.classList.remove('open');
                document.body.style.overflow = '';
            }

            allItems.forEach(function (item) {
                function openItem() {
                    const idx = visibleItems.indexOf(item);
                    if (idx !== -1) showLightboxSlide(idx);
                }
                item.addEventListener('click', openItem);
                item.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openItem();
                    }
                });
            });

            if (glbClose) glbClose.addEventListener('click', closeGalleryLightbox);
            if (glbPrev) glbPrev.addEventListener('click', function () { showLightboxSlide(currentLightboxIndex - 1); });
            if (glbNext) glbNext.addEventListener('click', function () { showLightboxSlide(currentLightboxIndex + 1); });
            if (gLightbox) {
                gLightbox.addEventListener('click', function (e) {
                    if (e.target === gLightbox) closeGalleryLightbox();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (!gLightbox || !gLightbox.classList.contains('open')) return;
                if (e.key === 'Escape') closeGalleryLightbox();
                if (e.key === 'ArrowLeft') showLightboxSlide(currentLightboxIndex - 1);
                if (e.key === 'ArrowRight') showLightboxSlide(currentLightboxIndex + 1);
            });
        }

        // Global Social Share Sheet (event-delegated so it works across Livewire updates & modals)
        const shareModal = document.getElementById('sg-share-modal');
        if (shareModal && !shareModal.dataset.bound) {
            shareModal.dataset.bound = '1';
            const sClose = document.getElementById('sg-share-close');
            const sTitle = document.getElementById('sg-share-title');
            const sExcerpt = document.getElementById('sg-share-excerpt');
            const sUrlInput = document.getElementById('sg-share-url-input');
            const sCopy = document.getElementById('sg-share-copy');
            const sNative = document.getElementById('sg-share-native');
            const netWa = document.getElementById('sg-share-whatsapp');
            const netX = document.getElementById('sg-share-x');
            const netFb = document.getElementById('sg-share-facebook');
            const netLi = document.getElementById('sg-share-linkedin');
            const netTg = document.getElementById('sg-share-telegram');
            const netEmail = document.getElementById('sg-share-email');

            let activeShareData = { title: '', text: '', url: '' };

            function closeShareModal() {
                shareModal.classList.remove('open');
                document.body.style.overflow = '';
            }

            function openShareModal(title, text, url) {
                activeShareData = {
                    title: title || document.title,
                    text: text || '',
                    url: url || window.location.href,
                };

                const encodedUrl = encodeURIComponent(activeShareData.url);
                const fullText = activeShareData.title + (activeShareData.text ? ' — ' + activeShareData.text : '');
                const encodedText = encodeURIComponent(fullText);
                const encodedTitle = encodeURIComponent(activeShareData.title);

                if (sTitle) sTitle.textContent = activeShareData.title;
                if (sExcerpt) sExcerpt.textContent = activeShareData.text || activeShareData.url;
                if (sUrlInput) sUrlInput.value = activeShareData.url;
                if (sCopy) sCopy.textContent = 'Copy Link';

                if (netWa) netWa.href = 'https://wa.me/?text=' + encodeURIComponent(fullText + '\n' + activeShareData.url);
                if (netX) netX.href = 'https://twitter.com/intent/tweet?text=' + encodedText + '&url=' + encodedUrl;
                if (netFb) netFb.href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodedUrl;
                if (netLi) netLi.href = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodedUrl;
                if (netTg) netTg.href = 'https://t.me/share/url?url=' + encodedUrl + '&text=' + encodedText;
                if (netEmail) netEmail.href = 'mailto:?subject=' + encodedTitle + '&body=' + encodeURIComponent(fullText + '\n\nRead more: ' + activeShareData.url);

                if (sNative) {
                    sNative.style.display = typeof navigator.share === 'function' ? 'inline-flex' : 'none';
                }

                shareModal.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('.sg-share-trigger');
                if (!trigger) return;
                e.preventDefault();
                e.stopPropagation();
                openShareModal(
                    trigger.dataset.shareTitle || document.title,
                    trigger.dataset.shareText || '',
                    trigger.dataset.shareUrl || window.location.href
                );
            });

            if (sCopy) {
                sCopy.addEventListener('click', function () {
                    const textToCopy = activeShareData.url;
                    function markCopied() {
                        sCopy.textContent = 'Copied!';
                        window.setTimeout(function () { sCopy.textContent = 'Copy Link'; }, 2000);
                    }
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(textToCopy).then(markCopied).catch(function () {
                            if (sUrlInput) { sUrlInput.select(); document.execCommand('copy'); markCopied(); }
                        });
                    } else if (sUrlInput) {
                        sUrlInput.select();
                        document.execCommand('copy');
                        markCopied();
                    }
                });
            }

            if (sNative) {
                sNative.addEventListener('click', function () {
                    if (typeof navigator.share === 'function') {
                        navigator.share(activeShareData).catch(function () {});
                    }
                });
            }

            if (sClose) sClose.addEventListener('click', closeShareModal);
            shareModal.addEventListener('click', function (e) {
                if (e.target === shareModal) closeShareModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && shareModal.classList.contains('open')) closeShareModal();
            });
        }

        // Scroll Reveal Observer
        const revealEls = document.querySelectorAll('.sg-reveal:not(.in-view)');
        if ('IntersectionObserver' in window && revealEls.length > 0) {
            const observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('in-view');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
            );
            revealEls.forEach(function (el) {
                observer.observe(el);
            });
        } else {
            revealEls.forEach(function (el) {
                el.classList.add('in-view');
            });
        }
    }

    document.addEventListener('DOMContentLoaded', initShugabaUI);
    document.addEventListener('livewire:navigated', initShugabaUI);
})();
