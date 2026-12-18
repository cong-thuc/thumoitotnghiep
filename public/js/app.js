(() => {
    const openingCurtain = document.getElementById('opening-curtain');
    const openInvitationButton = document.getElementById('open-invitation-btn');
    const page = document.documentElement;
    const hasRsvpSuccess = document.body?.dataset.rsvpSuccess === 'true';
    const pageSections = [...document.querySelectorAll('body > :not(#opening-curtain)')];

    const setInvitationLocked = (locked) => {
        page.classList.toggle('is-locked', locked);
        pageSections.forEach((section) => { section.inert = locked; });
    };

    if (hasRsvpSuccess) {
        setInvitationLocked(false);
        if (window.location.hash === '#xac-nhan') {
            window.requestAnimationFrame(() => document.getElementById('xac-nhan')?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
        }
    } else if (openingCurtain && openInvitationButton) {
        setInvitationLocked(true);
        openInvitationButton.focus({ preventScroll: true });

        // The opening screen is a one-button modal, so keep keyboard focus on its action.
        openingCurtain.addEventListener('keydown', (event) => {
            if (event.key === 'Tab') {
                event.preventDefault();
                openInvitationButton.focus();
            }
        });

        openInvitationButton.addEventListener('click', () => {
            if (openingCurtain.classList.contains('is-opening')) return;
            openInvitationButton.disabled = true;
            openingCurtain.classList.add('is-opening');

            const burst = document.createElement('div');
            burst.className = 'sparkle-burst';
            burst.setAttribute('aria-hidden', 'true');
            for (let index = 0; index < 30; index += 1) {
                const particle = document.createElement('span');
                const angle = (Math.PI * 2 * index) / 30 + (Math.random() - 0.5) * 0.35;
                const distance = 70 + Math.random() * Math.min(window.innerWidth, window.innerHeight) * 0.42;
                particle.className = 'sparkle-particle';
                particle.style.setProperty('--sparkle-x', `${Math.cos(angle) * distance}px`);
                particle.style.setProperty('--sparkle-y', `${Math.sin(angle) * distance}px`);
                particle.style.setProperty('--sparkle-size', `${3 + Math.random() * 6}px`);
                particle.style.setProperty('--sparkle-delay', `${Math.random() * 0.18}s`);
                burst.appendChild(particle);
            }
            openingCurtain.appendChild(burst);

            window.setTimeout(() => {
                openingCurtain.remove();
                setInvitationLocked(false);
                document.querySelector('.site-header a')?.focus({ preventScroll: true });
            }, 1250);
        });
    }

    const attendance = document.querySelector('[data-attendance]');
    const guestCount = document.querySelector('[data-guest-count]');
    const partySize = document.querySelector('[data-party-size]');

    const updateAttendance = () => {
        if (!attendance || !guestCount || !partySize) return;
        const coming = attendance.value === 'yes';
        guestCount.hidden = !coming;
        partySize.required = coming;
    };
    attendance?.addEventListener('change', updateAttendance);
    updateAttendance();

    const imageRevealTargets = [...document.querySelectorAll('[data-image-reveal]')];
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (imageRevealTargets.length && 'IntersectionObserver' in window && !prefersReducedMotion) {
        page.classList.add('has-image-reveal');
        const imageRevealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-image-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

        imageRevealTargets.forEach((target, index) => {
            target.style.setProperty('--image-reveal-delay', `${(index % 5) * 65}ms`);
            imageRevealObserver.observe(target);
        });
    }

    const countdown = document.querySelector('[data-countdown]');
    if (countdown) {
        const outputs = {
            days: countdown.querySelector('[data-days]'),
            hours: countdown.querySelector('[data-hours]'),
            minutes: countdown.querySelector('[data-minutes]'),
            seconds: countdown.querySelector('[data-seconds]'),
        };
        let countdownTimer;
        const renderCountdown = () => {
            const target = new Date(countdown.dataset.countdown);
            const remaining = target.getTime() - Date.now();
            if (!Number.isFinite(target.getTime())) return;
            if (remaining <= 0) {
                Object.values(outputs).forEach((output) => { if (output) output.textContent = '00'; });
                const label = countdown.closest('.countdown-block')?.querySelector('.section-kicker');
                if (label) label.textContent = 'NGÀY VUI ĐÃ DIỄN RA';
                window.clearInterval(countdownTimer);
                return;
            }
            const totalSeconds = Math.floor(remaining / 1000);
            const values = {
                days: Math.floor(totalSeconds / 86400),
                hours: Math.floor((totalSeconds % 86400) / 3600),
                minutes: Math.floor((totalSeconds % 3600) / 60),
                seconds: totalSeconds % 60,
            };
            Object.entries(values).forEach(([unit, value]) => {
                if (outputs[unit]) outputs[unit].textContent = String(value).padStart(2, '0');
            });
        };
        renderCountdown();
        countdownTimer = window.setInterval(renderCountdown, 1000);
    }

    const toast = document.querySelector('[data-toast]');
    let toastTimeout;
    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimeout);
        toastTimeout = window.setTimeout(() => toast.classList.remove('is-visible'), 2800);
    };

    const inviteLinkGenerator = document.querySelector('[data-invite-generator]');
    if (inviteLinkGenerator) {
        const inviteeInput = inviteLinkGenerator.querySelector('[data-invitee-name]');
        const inviteLinkRow = inviteLinkGenerator.querySelector('[data-invitee-link-row]');
        const inviteLink = inviteLinkGenerator.querySelector('[data-invitee-link]');
        const copyInviteLinkButton = inviteLinkGenerator.querySelector('[data-copy-invitee-link]');
        const buildInviteLink = () => {
            const name = inviteeInput?.value.trim() || '';
            if (!name || !inviteLink || !inviteLinkRow) {
                if (inviteLink) inviteLink.value = '';
                if (inviteLinkRow) inviteLinkRow.hidden = true;
                return;
            }
            const url = new URL(inviteLinkGenerator.dataset.invitationUrl, window.location.href);
            url.searchParams.set('to', name);
            inviteLink.value = url.toString();
            inviteLinkRow.hidden = false;
        };

        inviteeInput?.addEventListener('input', buildInviteLink);
        copyInviteLinkButton?.addEventListener('click', async () => {
            if (!inviteLink?.value) return;
            const originalLabel = copyInviteLinkButton.textContent;
            try {
                await navigator.clipboard.writeText(inviteLink.value);
            } catch {
                inviteLink.focus();
                inviteLink.select();
                if (!document.execCommand('copy')) return;
            }
            copyInviteLinkButton.textContent = 'Đã sao chép ✓';
            window.setTimeout(() => { copyInviteLinkButton.textContent = originalLabel; }, 2200);
        });
    }

    document.querySelectorAll('[data-copy-guest-invite]').forEach((button) => {
        button.addEventListener('click', async () => {
            const link = button.closest('[data-guest-invite-row]')?.querySelector('[data-guest-invite-url]');
            if (!link?.value) return;
            const originalLabel = button.textContent.trim();
            try {
                await navigator.clipboard.writeText(link.value);
            } catch {
                link.focus();
                link.select();
                if (!document.execCommand('copy')) return;
            }
            button.textContent = 'Đã sao chép ✓';
            window.setTimeout(() => { button.textContent = originalLabel; }, 2200);
        });
    });

    document.querySelector('[data-share]')?.addEventListener('click', async () => {
        const shareData = { title: document.title, text: 'Mời bạn đến chung vui trong lễ tốt nghiệp của mình!', url: window.location.href };
        try {
            if (navigator.share) await navigator.share(shareData);
            else {
                await navigator.clipboard.writeText(window.location.href);
                showToast('Đã sao chép đường dẫn thiệp mời.');
            }
        } catch (error) {
            if (error.name !== 'AbortError') showToast('Bạn có thể sao chép đường dẫn trên thanh địa chỉ để chia sẻ.');
        }
    });

    const lightbox = document.querySelector('[data-lightbox-modal]');
    const lightboxImage = lightbox?.querySelector('img');
    const closeLightbox = () => { if (lightbox) lightbox.hidden = true; };
    document.querySelectorAll('[data-lightbox]').forEach((button) => button.addEventListener('click', () => {
        if (!lightbox || !lightboxImage) return;
        lightboxImage.src = button.dataset.lightbox;
        lightboxImage.alt = button.querySelector('img')?.alt || 'Ảnh kỷ niệm';
        lightbox.hidden = false;
        lightbox.querySelector('button')?.focus();
    }));
    lightbox?.querySelector('[data-lightbox-close]')?.addEventListener('click', closeLightbox);
    lightbox?.addEventListener('click', (event) => { if (event.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeLightbox(); });
})();
