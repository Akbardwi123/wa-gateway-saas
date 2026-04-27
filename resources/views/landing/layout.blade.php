<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WABlast — Gateway WhatsApp API untuk Bisnis Anda</title>
    <meta name="description" content="Kirim pesan WhatsApp massal lewat API yang mudah, cepat, dan aman. Hubungkan bisnis Anda dengan pelanggan dalam hitungan menit.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

@include('landing.partials.navbar')

@yield('content')

@include('landing.partials.footer')

<script>
    // FAQ toggle
    function toggleFaq(btn) {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
            }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Smooth navbar hide on scroll
    let lastScroll = 0;
    const navbar = document.querySelector('nav');
    window.addEventListener('scroll', () => {
        const currentScroll = window.scrollY;
        if (currentScroll > lastScroll && currentScroll > 80) {
            navbar.style.transform = 'translateY(-100%)';
            navbar.style.transition = 'transform 0.3s ease';
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        lastScroll = currentScroll;
    });

    // Mobile nav toggle
    function toggleMobileNav() {
        document.getElementById('nav-mobile').classList.toggle('open');
        document.getElementById('nav-overlay').classList.toggle('open');
        document.body.style.overflow = document.getElementById('nav-mobile').classList.contains('open') ? 'hidden' : '';
    }

    // Social proof counter animation
    function animateCounters() {
        const counters = document.querySelectorAll('.proof-number[data-target]');
        counters.forEach(counter => {
            const target = +counter.dataset.target;
            const duration = 2000;
            const start = performance.now();
            const format = (n) => {
                if (n >= 1000) return (n / 1000).toFixed(n >= 10000 ? 0 : 1) + 'k';
                return n.toString();
            };
            function tick(now) {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const ease = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(ease * target);
                const label = counter.closest('.proof-item').querySelector('.proof-label').textContent;
                if (label.includes('%')) {
                    counter.textContent = current + '.9%';
                } else if (target >= 1000) {
                    counter.textContent = format(current) + '+';
                } else {
                    counter.textContent = current + '+';
                }
                if (progress < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });
    }

    // Trigger counter animation when visible
    const proofObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                animateCounters();
                proofObserver.disconnect();
            }
        });
    }, { threshold: 0.3 });
    const proofEl = document.querySelector('.social-proof');
    if (proofEl) proofObserver.observe(proofEl);
</script>
</body>
</html>
