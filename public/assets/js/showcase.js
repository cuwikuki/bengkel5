// Etalase "Produk Terbaru": satu baris yang bisa digeser (tombol, seret, sentuh, dan jalan otomatis),
// kartu muncul saat di-scroll, miring mengikuti kursor, latar bergerak halus.
(function () {
    const wadah = document.getElementById('showcase');
    if (!wadah) return;

    const lintasan = wadah.querySelector('.showcase-lintasan');
    const progres = wadah.querySelector('.showcase-progres span');
    const tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ujung = () => lintasan.scrollWidth - lintasan.clientWidth;
    const selebarKartu = () => {
        const k = lintasan.querySelector('.showcase-item');
        return k.offsetWidth + parseFloat(getComputedStyle(lintasan).columnGap || 0);
    };

    function geserKartu(arah) {
        let tujuan = lintasan.scrollLeft + arah * selebarKartu();
        // Di ujung baris kembali ke sisi seberang
        if (arah > 0 && lintasan.scrollLeft >= ujung() - 5) tujuan = 0;
        if (arah < 0 && lintasan.scrollLeft <= 5) tujuan = ujung();
        lintasan.scrollTo({left: tujuan, behavior: tenang ? 'auto' : 'smooth'});
    }
    wadah.querySelectorAll('[data-geser]').forEach(t => t.addEventListener('click', () => geserKartu(+t.dataset.geser)));

    function perbaruiProgres() {
        const terlihat = lintasan.clientWidth / lintasan.scrollWidth;
        const posisi = ujung() > 0 ? lintasan.scrollLeft / ujung() : 0;
        progres.style.width = (terlihat * 100) + '%';
        progres.style.left = (posisi * (1 - terlihat) * 100) + '%';
    }
    lintasan.addEventListener('scroll', perbaruiProgres, {passive: true});
    addEventListener('resize', perbaruiProgres);
    perbaruiProgres();

    // Seret dengan mouse (layar sentuh sudah bisa digeser secara bawaan)
    let mulaiX = null, mulaiGeser = 0, terseret = false;
    lintasan.addEventListener('pointerdown', e => {
        if (e.pointerType !== 'mouse' || e.button !== 0 || e.target.closest('button')) return;
        mulaiX = e.clientX; mulaiGeser = lintasan.scrollLeft; terseret = false;
    });
    addEventListener('pointermove', e => {
        if (mulaiX === null) return;
        if (Math.abs(e.clientX - mulaiX) > 6) { terseret = true; lintasan.classList.add('diseret'); }
        if (terseret) lintasan.scrollLeft = mulaiGeser - (e.clientX - mulaiX);
    });
    addEventListener('pointerup', () => { mulaiX = null; lintasan.classList.remove('diseret'); });
    // Selesai menyeret tidak boleh dianggap klik ke produk
    lintasan.addEventListener('click', e => { if (terseret) { e.preventDefault(); e.stopPropagation(); terseret = false; } }, true);
    lintasan.addEventListener('dragstart', e => e.preventDefault());

    // Jalan otomatis, berhenti selama pengunjung sedang memakainya atau etalase di luar layar
    if (!tenang && 'IntersectionObserver' in window) {
        let diLayar = false, dipakai = false, lanjut;
        new IntersectionObserver(([e]) => diLayar = e.isIntersecting, {threshold: .5}).observe(lintasan);
        const tahan = () => { dipakai = true; clearTimeout(lanjut); };
        const lepas = (jeda) => { clearTimeout(lanjut); lanjut = setTimeout(() => dipakai = false, jeda); };
        const area = [lintasan, wadah.querySelector('.showcase-kendali')];
        area.forEach(a => {
            a.addEventListener('mouseenter', tahan);
            a.addEventListener('mouseleave', () => lepas(1200));
            a.addEventListener('focusin', tahan);
            a.addEventListener('focusout', () => lepas(1200));
            a.addEventListener('touchstart', tahan, {passive: true});
            a.addEventListener('touchend', () => lepas(5000), {passive: true});
        });
        setInterval(() => { if (diLayar && !dipakai && !document.hidden) geserKartu(1); }, 3500);
    }
})();

(function () {
    const etalase = document.getElementById('showcase');
    // Tanpa dukungan atau bila animasi dimatikan, semua kartu langsung tampil biasa
    if (!etalase || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const kartu = etalase.querySelectorAll('.showcase-item');
    const judul = etalase.querySelector('.section-title');
    etalase.classList.add('siap');

    const pengamat = new IntersectionObserver(entri => {
        // Kartu yang masuk layar bersamaan tampil bergiliran dari kiri ke kanan
        entri.filter(e => e.isIntersecting).forEach((e, urutan) => {
            e.target.style.setProperty('--tunda', (urutan * 130) + 'ms');
            e.target.classList.add('tampil');
            pengamat.unobserve(e.target);
        });
    }, {threshold: .18, rootMargin: '0px 0px -40px 0px'});
    pengamat.observe(judul);
    kartu.forEach(k => pengamat.observe(k));

    // Tulisan besar di latar bergeser mengikuti scroll
    const tulisan = etalase.querySelector('.showcase-tulisan');
    let menunggu = false;
    function geser() {
        menunggu = false;
        const r = etalase.getBoundingClientRect();
        if (r.bottom < 0 || r.top > innerHeight) return;
        const maju = (innerHeight - r.top) / (innerHeight + r.height);
        tulisan.style.transform = 'translate3d(' + (8 - maju * 30) + '%, 0, 0)';
    }
    addEventListener('scroll', () => { if (!menunggu) { menunggu = true; requestAnimationFrame(geser); } }, {passive: true});
    geser();

    // Efek miring & kilau hanya untuk perangkat dengan mouse
    if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    const cahaya = etalase.querySelector('.showcase-cahaya');
    etalase.addEventListener('pointermove', e => {
        const r = etalase.getBoundingClientRect();
        cahaya.style.transform = 'translate3d(' + (e.clientX - r.left) + 'px, ' + (e.clientY - r.top) + 'px, 0)';
    });
    kartu.forEach(k => {
        const p = k.querySelector('.product');
        p.addEventListener('pointermove', e => {
            const r = p.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
            p.style.setProperty('--rx', ((.5 - y) * 7) + 'deg');
            p.style.setProperty('--ry', ((x - .5) * 9) + 'deg');
            p.style.setProperty('--mx', (x * 100) + '%');
            p.style.setProperty('--my', (y * 100) + '%');
        });
        p.addEventListener('pointerleave', () => { p.style.removeProperty('--rx'); p.style.removeProperty('--ry'); });
    });
})();
