import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;
    const curtain = document.getElementById('opening-curtain');
    const openBtn = document.getElementById('open-invitation-btn');
    const nav = document.querySelector('.graduation-nav');
    const progressBar = document.querySelector('[data-scroll-progress]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const skipCurtain = document.body.dataset.rsvpSuccess === 'true' || Boolean(document.querySelector('.form-errors, .rsvp-confirmation'));

    // 1. Mở rèm thiệp mời
    let revealStarted = false;
    const unlockPage = () => {
        if (curtain) {
            curtain.classList.add('is-opened');
            curtain.setAttribute('aria-hidden', 'true');
            setTimeout(() => { curtain.hidden = true; }, 1250);
        }
        html.classList.remove('is-locked');
        initScrollReveal();
        updateScrollMotion();
    };

    if (skipCurtain && curtain) {
        curtain.hidden = true;
        curtain.setAttribute('aria-hidden', 'true');
        html.classList.remove('is-locked');
    } else if (openBtn && curtain) {
        openBtn.addEventListener('click', () => {
            unlockPage();
            if (!prefersReducedMotion) launchGoldSparkles();
        });
    } else {
        html.classList.remove('is-locked');
    }

    // Hạt ánh kim khi bấm mở thiệp
    function launchGoldSparkles() {
        const colors = ['#dfc08a', '#7a232e', '#f5e4c2', '#b88c46'];
        for (let i = 0; i < 40; i++) {
            const dot = document.createElement('span');
            const size = Math.random() * 6 + 3.5;
            dot.style.cssText = `
                position: fixed; top: 50%; left: 50%; width: ${size}px; height: ${size}px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                border-radius: 50%; pointer-events: none; z-index: 10001;
                will-change: transform, opacity;
                transition: transform 1.15s cubic-bezier(0.16, 1, 0.3, 1), opacity 1.15s ease;
            `;
            document.body.appendChild(dot);

            const angle = Math.random() * Math.PI * 2;
            const velocity = Math.random() * 280 + 70;
            const tx = Math.cos(angle) * velocity;
            const ty = Math.sin(angle) * velocity - 50;

            requestAnimationFrame(() => {
                dot.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(0.2)`;
                dot.style.opacity = '0';
            });
            setTimeout(() => dot.remove(), 1200);
        }
    }

    // 2. Hiện phần tử & hình ảnh theo nhịp khi lướt tới
    function initScrollReveal() {
        if (revealStarted) return;
        revealStarted = true;

        const targets = document.querySelectorAll('[data-reveal], [data-image-reveal]');
        targets.forEach((el, index) => {
            if (el.matches('.album-photo, .filmstrip > div')) {
                el.style.transitionDelay = `${(index % 4) * 75}ms`;
            }
        });

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            targets.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -6% 0px', threshold: 0.1 });

        targets.forEach((el) => observer.observe(el));
    }

    if (!curtain || skipCurtain) initScrollReveal();

    // 3. Chuyển động liên tục theo tốc độ cuộn tay trên điện thoại (60fps)
    const heroPhoto = document.querySelector('.graduation-hero-photo');
    const campusBanner = document.querySelector('.campus-banner');
    const campusImg = campusBanner?.querySelector('img');
    const polaroid1 = document.querySelector('.opening-polaroid-1');
    const polaroid2 = document.querySelector('.opening-polaroid-2');
    const polaroidPair = document.querySelector('.polaroid-pair');
    let ticking = false;

    const updateScrollMotion = () => {
        const scrollY = window.scrollY;
        const vh = window.innerHeight;
        const maxScroll = Math.max(1, document.documentElement.scrollHeight - vh);

        // Thanh tiến trình đọc trang
        if (progressBar) {
            progressBar.style.transform = `scaleX(${Math.min(1, scrollY / maxScroll)})`;
        }

        // Chuyển thanh điều hướng sang nền kem sáng khi rời Hero
        if (nav) {
            nav.classList.toggle('is-scrolled', scrollY > vh * 0.55);
        }

        if (!prefersReducedMotion) {
            // Hero parallax
            if (heroPhoto && scrollY < vh * 1.25) {
                const shift = scrollY * 0.2;
                const zoom = 1.04 + Math.min(0.08, scrollY / (vh * 10));
                heroPhoto.style.transform = `translate3d(0, ${shift}px, 0) scale(${zoom})`;
            }

            // Hai ảnh Polaroid trôi & xoay nhẹ ngược chiều nhau khi lướt qua
            if (polaroidPair && polaroid1 && polaroid2) {
                const rect = polaroidPair.getBoundingClientRect();
                if (rect.top < vh && rect.bottom > 0) {
                    const p = (rect.top + rect.height * 0.5 - vh * 0.5) / vh; // -0.5 → 0.5
                    polaroid1.style.setProperty('--scroll-y', `${(p * -22).toFixed(1)}px`);
                    polaroid1.style.setProperty('--scroll-r', `${(p * -2.6).toFixed(2)}deg`);
                    polaroid2.style.setProperty('--scroll-y', `${(p * 24).toFixed(1)}px`);
                    polaroid2.style.setProperty('--scroll-r', `${(p * 2.8).toFixed(2)}deg`);
                }
            }

            // Ảnh khuôn viên trường trượt sâu bên trong khung
            if (campusBanner && campusImg) {
                const rect = campusBanner.getBoundingClientRect();
                if (rect.top < vh && rect.bottom > 0) {
                    const p = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                    campusImg.style.transform = `translate3d(0, ${(p * -34 - 16).toFixed(1)}px, 0) scale(1.06)`;
                }
            }
        }

        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(updateScrollMotion);
            ticking = true;
        }
    }, { passive: true });
    updateScrollMotion();

    // 4. Đếm ngược Ngày : Giờ : Phút : Giây
    const countdownEl = document.querySelector('[data-countdown]');
    if (countdownEl) {
        const targetTime = new Date(countdownEl.dataset.countdown).getTime();
        const daysEl = countdownEl.querySelector('[data-days]');
        const hoursEl = countdownEl.querySelector('[data-hours]');
        const minutesEl = countdownEl.querySelector('[data-minutes]');
        const secondsEl = countdownEl.querySelector('[data-seconds]');
        const pad = (n) => String(Math.max(0, n)).padStart(2, '0');

        const updateCountdown = () => {
            if (Number.isNaN(targetTime)) return;
            const diff = Math.max(0, targetTime - Date.now());
            if (daysEl) daysEl.textContent = pad(Math.floor(diff / 86400000));
            if (hoursEl) hoursEl.textContent = pad(Math.floor((diff % 86400000) / 3600000));
            if (minutesEl) minutesEl.textContent = pad(Math.floor((diff % 3600000) / 60000));
            if (secondsEl) secondsEl.textContent = pad(Math.floor((diff % 60000) / 1000));
        };
        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    // 5. Ẩn / hiện số lượng người đi cùng
    const attendanceSelect = document.querySelector('[data-attendance]');
    const guestCountField = document.querySelector('[data-guest-count]');
    const partySizeSelect = document.querySelector('[data-party-size]');

    if (attendanceSelect && guestCountField) {
        const toggleGuestCount = () => {
            const isAttending = attendanceSelect.value === 'yes';
            guestCountField.hidden = !isAttending;
            if (partySizeSelect) partySizeSelect.required = isAttending;
        };
        attendanceSelect.addEventListener('change', toggleGuestCount);
        toggleGuestCount();
    }

    // 6. Lightbox xem ảnh lớn kèm chú thích
    const lightbox = document.querySelector('[data-lightbox-modal]');
    const lightboxImg = lightbox?.querySelector('img');
    const lightboxCaption = lightbox?.querySelector('[data-lightbox-caption-text]');
    const lightboxClose = document.querySelector('[data-lightbox-close]');

    const openLightbox = (src, caption) => {
        if (!lightbox || !lightboxImg) return;
        lightboxImg.src = src;
        if (lightboxCaption) lightboxCaption.textContent = caption || '';
        lightbox.hidden = false;
        requestAnimationFrame(() => lightbox.classList.add('is-open'));
    };
    const closeLightbox = () => {
        if (!lightbox) return;
        lightbox.classList.remove('is-open');
        setTimeout(() => {
            lightbox.hidden = true;
            if (lightboxImg) lightboxImg.src = '';
        }, 280);
    };

    document.querySelectorAll('[data-lightbox]').forEach((btn) => {
        btn.addEventListener('click', () => {
            openLightbox(btn.dataset.lightbox, btn.dataset.lightboxCaption);
        });
    });
    lightboxClose?.addEventListener('click', closeLightbox);
    lightbox?.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox && !lightbox.hidden) closeLightbox();
    });

    // 7. Chia sẻ thiệp (có fallback cho HTTP khi test bằng IP nội bộ)
    const toast = document.querySelector('[data-toast]');
    const showToast = (msg) => {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-visible');
        setTimeout(() => toast.classList.remove('is-visible'), 2800);
    };

    const copyLinkFallback = (text) => {
        const area = document.createElement('textarea');
        area.value = text;
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        try {
            document.execCommand('copy');
            showToast('Đã sao chép liên kết thiệp mời!');
        } catch (_) {
            showToast('Không thể sao chép tự động');
        }
        area.remove();
    };

    document.querySelector('[data-share]')?.addEventListener('click', async () => {
        const shareData = { title: document.title, url: window.location.href };
        if (navigator.share) {
            try { await navigator.share(shareData); } catch (_) {}
            return;
        }
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(window.location.href);
                showToast('Đã sao chép liên kết thiệp mời!');
                return;
            } catch (_) {}
        }
        copyLinkFallback(window.location.href);
    });
});