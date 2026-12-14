// Animasi tambahan untuk tampilan Satu Data Pontianak
window.satudataSiap = true;

document.addEventListener('DOMContentLoaded', function () {
    var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var bisaMengamati = 'IntersectionObserver' in window;

    // 1. Bayangan pada navbar saat halaman di-scroll
    var navbar = document.querySelector('.navbar');
    function cekScroll() {
        if (navbar) {
            navbar.classList.toggle('berbayang', window.scrollY > 8);
        }
    }
    window.addEventListener('scroll', cekScroll, { passive: true });
    cekScroll();

    // 2. Elemen .reveal muncul saat masuk ke layar
    var daftarReveal = document.querySelectorAll('.reveal');
    if (kurangiGerak || !bisaMengamati) {
        daftarReveal.forEach(function (el) {
            el.classList.add('tampil');
        });
    } else {
        var pengamatReveal = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (item) {
                if (item.isIntersecting) {
                    item.target.classList.add('tampil');
                    pengamatReveal.unobserve(item.target);
                }
            });
        }, { threshold: 0.15 });

        daftarReveal.forEach(function (el) {
            pengamatReveal.observe(el);
        });
    }

    // 3. Angka statistik menghitung naik dari 0
    var daftarAngka = document.querySelectorAll('[data-hitung]');

    function hitungNaik(el) {
        var target = parseInt(el.getAttribute('data-hitung'), 10);
        var durasi = 1000;
        var awal = null;

        function langkah(waktu) {
            if (awal === null) {
                awal = waktu;
            }
            var proses = Math.min((waktu - awal) / durasi, 1);
            var halus = 1 - Math.pow(1 - proses, 3);
            el.textContent = Math.round(target * halus);
            if (proses < 1) {
                requestAnimationFrame(langkah);
            }
        }
        requestAnimationFrame(langkah);
    }

    if (!kurangiGerak && bisaMengamati) {
        var pengamatAngka = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (item) {
                if (item.isIntersecting) {
                    hitungNaik(item.target);
                    pengamatAngka.unobserve(item.target);
                }
            });
        }, { threshold: 0.6 });

        daftarAngka.forEach(function (el) {
            el.textContent = '0';
            pengamatAngka.observe(el);
        });
    }
});
