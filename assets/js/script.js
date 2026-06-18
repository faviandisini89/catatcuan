document.addEventListener('DOMContentLoaded', function () {
    // Hide loading screen and set page to loaded state
    setTimeout(function () {
        document.body.classList.add('loaded');
        
        // Initialize scroll reveal observer after loading screen fades
        initScrollReveal();

        // Initialize AOS (Animate On Scroll)
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 700,
                easing: 'ease-out-cubic',
                once: false,
                offset: 60,
                mirror: true,
            });
        }
    }, 900);

    // --- Typing text effect for Hero section ---
    const typingEl = document.getElementById('typing-text');
    if (typingEl) {
        const words = ['Lebih Rapi', 'Lebih Mudah', 'Lebih Terarah', 'Lebih Aman'];
        let wordIdx = 0;
        let charIdx = 0;
        let isDeleting = false;
        let typingTimer;

        function typeLoop() {
            const currentWord = words[wordIdx];
            if (isDeleting) {
                charIdx--;
                typingEl.textContent = currentWord.substring(0, charIdx);
            } else {
                charIdx++;
                typingEl.textContent = currentWord.substring(0, charIdx);
            }

            let delay = isDeleting ? 60 : 110;

            if (!isDeleting && charIdx === currentWord.length) {
                // Pause at end of word
                delay = 1600;
                isDeleting = true;
            } else if (isDeleting && charIdx === 0) {
                isDeleting = false;
                wordIdx = (wordIdx + 1) % words.length;
                delay = 300;
            }

            typingTimer = setTimeout(typeLoop, delay);
        }

        typeLoop();
    }

    // Delete confirmation prompt
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Yakin ingin menghapus data ini? Data yang dihapus tidak bisa dikembalikan.')) {
                e.preventDefault();
            }
        });
    });

    // Filtering category selection options by transaction type selection
    const jenisSelect = document.getElementById('jenisTransaksi');
    const kategoriSelect = document.getElementById('kategoriSelect');

    function filterKategori() {
        if (!jenisSelect || !kategoriSelect) return;
        const jenis = jenisSelect.value;
        Array.from(kategoriSelect.options).forEach(function (opt) {
            if (!opt.value) return;
            const cocok = !jenis || opt.dataset.jenis === jenis;
            opt.hidden = !cocok;
            opt.disabled = !cocok;
        });
        const selected = kategoriSelect.options[kategoriSelect.selectedIndex];
        if (selected && selected.disabled) kategoriSelect.value = '';
    }

    if (jenisSelect && kategoriSelect) {
        jenisSelect.addEventListener('change', filterKategori);
        filterKategori();
    }

    // Animated progress bars on page load
    document.querySelectorAll('.progress-bar').forEach(function (bar) {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(function () { 
            bar.style.width = width; 
        }, 250);
    });

    // Scroll reveal observer initialization
    function initScrollReveal() {
        if ('IntersectionObserver' in window) {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -50px 0px',
                threshold: 0.08
            };

            const revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        // Elemen masuk viewport — aktifkan animasi
                        entry.target.classList.add('active');
                    } else {
                        // Elemen keluar viewport — reset agar bisa animasi lagi
                        entry.target.classList.remove('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal').forEach(function (el) {
                revealObserver.observe(el);
            });
        } else {
            // Fallback for older browsers
            document.querySelectorAll('.reveal').forEach(function (el) {
                el.classList.add('active');
            });
        }
    }
});

// Global function to toggle password fields visibility
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

// --- Navbar anchor smooth scroll + active highlight (Landing page only) ---
(function () {
    const anchors = document.querySelectorAll('.nav-anchor');
    if (!anchors.length) return;

    // Smooth scroll with navbar offset
    anchors.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const targetId = link.getAttribute('href');
            if (!targetId || !targetId.startsWith('#')) return;
            const target = document.querySelector(targetId);
            if (!target) return;
            e.preventDefault();
            const navH = document.querySelector('.navbar') ? document.querySelector('.navbar').offsetHeight : 70;
            const top  = target.getBoundingClientRect().top + window.scrollY - navH - 10;
            window.scrollTo({ top: top, behavior: 'smooth' });

            // Collapse mobile nav
            const bsCollapse = document.getElementById('mainNavbar');
            if (bsCollapse && bsCollapse.classList.contains('show')) {
                const toggler = document.querySelector('.navbar-toggler');
                if (toggler) toggler.click();
            }
        });
    });

    // Highlight active anchor on scroll
    function updateActive() {
        const navH = document.querySelector('.navbar') ? document.querySelector('.navbar').offsetHeight + 20 : 90;
        const sections = ['hero', 'tentang', 'fitur', 'cara-kerja', 'faq'];
        let current = 'hero';

        sections.forEach(function (id) {
            const el = document.getElementById(id);
            if (el && el.getBoundingClientRect().top <= navH) {
                current = id;
            }
        });

        anchors.forEach(function (link) {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', updateActive, { passive: true });
    updateActive();
})();