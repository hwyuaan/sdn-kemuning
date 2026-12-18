import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('siteHeader');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    // Sticky header shadow
    const onScroll = () => {
        if (!header) return;
        header.classList.toggle('shadow-sm', window.scrollY > 12);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Mobile navigation drawer
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            navMenu.classList.toggle('hidden');
            navMenu.classList.toggle('flex');
        });

        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    navMenu.classList.add('hidden');
                    navMenu.classList.remove('flex');
                    navToggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    // Scroll reveal animations
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );
        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated statistics counter
    const statEls = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window && statEls.length > 0) {
        const countObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const rawText = el.textContent.trim();
                    const parsed = rawText.match(/^(\d+)(.*)$/);
                    const target = parsed ? parseInt(parsed[1], 10) : parseInt(el.dataset.count || '0', 10);
                    const suffix = parsed ? parsed[2] : (el.dataset.suffix || '');
                    const duration = 1100;
                    const start = performance.now();

                    const step = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        el.textContent = Math.round(eased * target) + suffix;
                        if (progress < 1) {
                            requestAnimationFrame(step);
                        }
                    };
                    requestAnimationFrame(step);
                    obs.unobserve(el);
                });
            },
            { threshold: 0.4 }
        );
        statEls.forEach((el) => countObserver.observe(el));
    }

    // Interactive Animated Student Stage
    const stage = document.getElementById('studentStage');
    const speechEl = document.getElementById('studentSpeech');
    const confettiLayer = document.getElementById('confettiLayer');
    const moodButtons = document.querySelectorAll('[data-stage-mood]');

    const moodMessages = {
        wave: [
            'Halo! Selamat datang di SDN Kemuning!',
            'Yuk semangat belajar bersama kami!',
        ],
        study: [
            'Membaca buku membuka jendela dunia!',
            'Setiap hari penuh ilmu baru di kelas!',
        ],
        cheer: [
            'Hore! SDN Kemuning cerdas & berprestasi!',
            'Ayo berkarya dan raih cita-cita!',
        ],
    };

    const spawnConfetti = () => {
        if (!confettiLayer) return;
        const colors = ['#dc2626', '#f59e0b', '#0284c7', '#10b981', '#ec4899'];
        for (let i = 0; i < 22; i++) {
            const piece = document.createElement('span');
            piece.className = 'confetti-piece';
            piece.style.left = `${45 + (Math.random() * 20 - 10)}%`;
            piece.style.top = `${52 + (Math.random() * 14 - 7)}%`;
            piece.style.backgroundColor = colors[i % colors.length];
            piece.style.setProperty('--tx', `${(Math.random() - 0.5) * 280}px`);
            piece.style.setProperty('--ty', `${-80 - Math.random() * 170}px`);
            piece.style.setProperty('--rot', `${Math.random() * 540 - 270}deg`);
            confettiLayer.appendChild(piece);
            piece.addEventListener('animationend', () => piece.remove());
        }
    };

    const applyStageMood = (mood) => {
        if (!stage) return;
        stage.classList.remove('is-waving', 'is-studying', 'is-cheering');
        if (mood === 'wave') stage.classList.add('is-waving');
        if (mood === 'study') stage.classList.add('is-studying');
        if (mood === 'cheer') {
            stage.classList.add('is-cheering');
            spawnConfetti();
        }

        moodButtons.forEach((btn) => {
            const isActive = btn.dataset.stageMood === mood;
            btn.classList.toggle('bg-red-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-red-600', isActive);
            btn.classList.toggle('bg-white/90', !isActive);
            btn.classList.toggle('text-slate-700', !isActive);
            btn.classList.toggle('border-slate-900/10', !isActive);
        });

        if (speechEl && moodMessages[mood]) {
            const list = moodMessages[mood];
            const nextText = list[Math.floor(Math.random() * list.length)];
            speechEl.textContent = nextText;
        }
    };

    moodButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            applyStageMood(btn.dataset.stageMood || 'wave');
        });
    });

    if (stage) {
        stage.addEventListener('mousemove', (e) => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const rect = stage.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            stage.style.transform = `perspective(900px) rotateY(${x * 5}deg) rotateX(${-y * 4}deg)`;
        });

        stage.addEventListener('mouseleave', () => {
            stage.style.transform = 'perspective(900px) rotateY(0deg) rotateX(0deg)';
        });

        const svgWrap = document.getElementById('studentSvgWrap');
        if (svgWrap) {
            svgWrap.addEventListener('click', () => {
                applyStageMood('cheer');
                setTimeout(() => applyStageMood('wave'), 2200);
            });
        }
    }

    // Dokumentasi Aktivitas Siswa Carousel / Slider
    const docTrack = document.getElementById('docTrack');
    const docPrev = document.getElementById('docPrev');
    const docNext = document.getElementById('docNext');
    const docDotsWrap = document.getElementById('docDots');

    if (docTrack) {
        const slides = Array.from(docTrack.querySelectorAll('.doc-slide'));
        let autoTimer = null;

        const getStepWidth = () => {
            if (slides.length === 0) return 360;
            const style = window.getComputedStyle(docTrack);
            const gap = parseFloat(style.columnGap || style.gap || '24') || 24;
            return slides[0].getBoundingClientRect().width + gap;
        };

        const getActiveIndex = () => {
            const step = getStepWidth();
            if (step <= 0) return 0;
            return Math.min(slides.length - 1, Math.max(0, Math.round(docTrack.scrollLeft / step)));
        };

        const updateDots = () => {
            if (!docDotsWrap) return;
            const activeIdx = getActiveIndex();
            docDotsWrap.querySelectorAll('button').forEach((dot, idx) => {
                const isActive = idx === activeIdx;
                dot.classList.toggle('w-7', isActive);
                dot.classList.toggle('bg-red-600', isActive);
                dot.classList.toggle('w-2.5', !isActive);
                dot.classList.toggle('bg-slate-300', !isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        };

        const scrollToSlide = (index) => {
            if (slides.length === 0) return;
            const clamped = ((index % slides.length) + slides.length) % slides.length;
            const targetLeft = clamped * getStepWidth();
            docTrack.scrollTo({ left: targetLeft, behavior: 'smooth' });
        };

        if (docDotsWrap && slides.length > 0) {
            docDotsWrap.innerHTML = '';
            slides.forEach((_, idx) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'h-2.5 w-2.5 cursor-pointer rounded-full bg-slate-300 transition-all duration-300';
                dot.setAttribute('aria-label', `Lihat dokumentasi ke-${idx + 1}`);
                dot.addEventListener('click', () => scrollToSlide(idx));
                docDotsWrap.appendChild(dot);
            });
            updateDots();
        }

        if (docPrev) {
            docPrev.addEventListener('click', () => {
                const current = getActiveIndex();
                scrollToSlide(current === 0 ? slides.length - 1 : current - 1);
            });
        }

        if (docNext) {
            docNext.addEventListener('click', () => {
                const maxScroll = docTrack.scrollWidth - docTrack.clientWidth - 4;
                if (docTrack.scrollLeft >= maxScroll) {
                    scrollToSlide(0);
                } else {
                    scrollToSlide(getActiveIndex() + 1);
                }
            });
        }

        docTrack.addEventListener('scroll', () => {
            window.requestAnimationFrame(updateDots);
        }, { passive: true });

        const startAuto = () => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || slides.length <= 1) return;
            stopAuto();
            autoTimer = window.setInterval(() => {
                const maxScroll = docTrack.scrollWidth - docTrack.clientWidth - 4;
                if (docTrack.scrollLeft >= maxScroll) {
                    scrollToSlide(0);
                } else {
                    scrollToSlide(getActiveIndex() + 1);
                }
            }, 4500);
        };

        const stopAuto = () => {
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        const sliderWrap = document.getElementById('docSliderWrap');
        if (sliderWrap) {
            sliderWrap.addEventListener('mouseenter', stopAuto);
            sliderWrap.addEventListener('mouseleave', startAuto);
            sliderWrap.addEventListener('focusin', stopAuto);
            sliderWrap.addEventListener('focusout', startAuto);
            sliderWrap.addEventListener('touchstart', stopAuto, { passive: true });
        }

        window.addEventListener('resize', updateDots);
        startAuto();
    }

    // Mini Photo Slider inside Documentation Cards ([data-card-slider])
    document.querySelectorAll('[data-card-slider]').forEach((cardSlider) => {
        const track = cardSlider.querySelector('[data-card-track]');
        const prevBtn = cardSlider.querySelector('[data-card-prev]');
        const nextBtn = cardSlider.querySelector('[data-card-next]');
        const dotsWrap = cardSlider.querySelector('[data-card-dots]');
        if (!track) return;

        const items = Array.from(track.children);
        const controls = cardSlider.querySelectorAll('[data-card-prev], [data-card-next], [data-card-dots]');

        if (items.length <= 1) {
            controls.forEach((el) => el.classList.add('hidden'));
            return;
        }

        const getIndex = () => {
            const width = track.clientWidth;
            if (width <= 0) return 0;
            return Math.min(items.length - 1, Math.max(0, Math.round(track.scrollLeft / width)));
        };

        const renderDots = () => {
            if (!dotsWrap) return;
            const active = getIndex();
            dotsWrap.querySelectorAll('button').forEach((dot, idx) => {
                const isActive = idx === active;
                dot.classList.toggle('w-4', isActive);
                dot.classList.toggle('bg-white', isActive);
                dot.classList.toggle('w-1.5', !isActive);
                dot.classList.toggle('bg-white/60', !isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        };

        const goTo = (index) => {
            const target = ((index % items.length) + items.length) % items.length;
            track.scrollTo({ left: target * track.clientWidth, behavior: 'smooth' });
        };

        if (dotsWrap) {
            dotsWrap.innerHTML = '';
            items.forEach((_, idx) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'h-1.5 w-1.5 cursor-pointer rounded-full bg-white/60 transition-all duration-200';
                dot.setAttribute('aria-label', `Foto ke-${idx + 1}`);
                dot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    goTo(idx);
                });
                dotsWrap.appendChild(dot);
            });
            renderDots();
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                goTo(getIndex() - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                goTo(getIndex() + 1);
            });
        }

        track.addEventListener('scroll', () => {
            window.requestAnimationFrame(renderDots);
        }, { passive: true });
        window.addEventListener('resize', renderDots);
    });

    // PPDB Modal
    const ppdbModal = document.getElementById('ppdbModal');
    const openModalBtns = document.querySelectorAll('[data-open-ppdb]');
    const closeModalBtn = document.getElementById('closePpdbModal');
    const ppdbForm = document.getElementById('ppdbForm');
    const ppdbFeedback = document.getElementById('ppdbFeedback');

    const openModal = () => {
        if (!ppdbModal) return;
        ppdbModal.classList.remove('hidden');
        ppdbModal.classList.add('flex');
        ppdbModal.setAttribute('aria-hidden', 'false');
    };

    const closeModal = () => {
        if (!ppdbModal) return;
        ppdbModal.classList.add('hidden');
        ppdbModal.classList.remove('flex');
        ppdbModal.setAttribute('aria-hidden', 'true');
    };

    openModalBtns.forEach((btn) => btn.addEventListener('click', openModal));
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (ppdbModal) {
        ppdbModal.addEventListener('click', (e) => {
            if (e.target === ppdbModal) closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    if (ppdbForm && ppdbFeedback) {
        ppdbForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const parentName = document.getElementById('parentName')?.value.trim() || 'Bapak/Ibu';
            const childName = document.getElementById('childName')?.value.trim() || 'Calon Siswa';
            ppdbFeedback.textContent = `Terima kasih, ${parentName}! Prapendaftaran untuk ${childName} telah tercatat sebagai simulasi. Silakan kunjungi panitia PPDB SDN Kemuning untuk verifikasi berkas.`;
            ppdbFeedback.classList.remove('hidden');
            ppdbForm.reset();
        });
    }
});
