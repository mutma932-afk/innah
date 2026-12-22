// SisaBagi — Interaktivitas Ringan Client-Side (tanpa push notification)
document.addEventListener('DOMContentLoaded', () => {
    // 1. Toggle menu navigasi mobile
    const toggle = document.querySelector('[data-nav-toggle]');
    const navLinks = document.querySelector('[data-nav-links]');
    if (toggle && navLinks) {
        toggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    // 2. Hitung sisa waktu pengambilan secara pasif di layar yang sedang dibuka
    const countdownEls = document.querySelectorAll('[data-batas-waktu]');
    const updateCountdowns = () => {
        const now = Date.now();
        countdownEls.forEach((el) => {
            const target = Date.parse(el.dataset.batasWaktu);
            if (isNaN(target)) return;
            const diffMin = Math.floor((target - now) / 60000);
            if (diffMin <= 0) {
                el.textContent = 'Waktu habis';
                return;
            }
            const jam = Math.floor(diffMin / 60);
            const mnt = diffMin % 60;
            el.textContent = jam > 0
                ? (mnt > 0 ? `${jam} jam ${mnt} mnt lagi` : `${jam} jam lagi`)
                : `${mnt} menit lagi`;
        });
    };
    if (countdownEls.length > 0) {
        updateCountdowns();
        setInterval(updateCountdowns, 30000);
    }

    // 3. Kalkulasi total harga & penghematan otomatis pada form pemesanan
    const qtyInput = document.querySelector('[data-qty-input]');
    const totalEl = document.querySelector('[data-total-harga]');
    const hematEl = document.querySelector('[data-total-hemat]');
    if (qtyInput && totalEl) {
        const hargaSurplus = Number(qtyInput.dataset.hargaSurplus || 0);
        const hargaAsli = Number(qtyInput.dataset.hargaAsli || 0);
        const formatRp = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');
        const recalc = () => {
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
            totalEl.textContent = formatRp(qty * hargaSurplus);
            if (hematEl) {
                hematEl.textContent = formatRp(Math.max(0, qty * (hargaAsli - hargaSurplus)));
            }
        };
        qtyInput.addEventListener('input', recalc);
        recalc();
    }

    // 4. Tombol salin kode pengambilan
    const copyBtns = document.querySelectorAll('[data-copy-code]');
    copyBtns.forEach((btn) => {
        btn.addEventListener('click', async () => {
            const code = btn.dataset.copyCode;
            try {
                await navigator.clipboard.writeText(code);
                const old = btn.textContent;
                btn.textContent = 'Kode Tersalin!';
                setTimeout(() => { btn.textContent = old; }, 1800);
            } catch {
                prompt('Salin kode pengambilan ini:', code);
            }
        });
    });

    // 5. Konfirmasi aksi sensitif (hapus / batalkan / nonaktifkan)
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
});
