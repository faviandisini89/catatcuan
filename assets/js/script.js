document.addEventListener('DOMContentLoaded', function () {
    // Hide loading screen and set page to loaded state
    setTimeout(function () {
        document.body.classList.add('loaded');
        
        // Initialize scroll reveal observer after loading screen fades
        initScrollReveal();
    }, 900);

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
                rootMargin: '0px 0px -50px 0px', // Trigger slightly before element reaches viewport center
                threshold: 0.08
            };

            const revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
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