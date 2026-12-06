// Interaksi halaman login & registrasi.
// Validasi di sini hanya untuk kenyamanan; validasi resmi tetap dilakukan di server (Laravel).

const $ = (id) => document.getElementById(id);

// ---- Lepas class animasi masuk setelah selesai (supaya tidak bentrok dengan animasi getar) ----
document.querySelectorAll('.anim-up').forEach((el) => {
    el.addEventListener('animationend', function done(e) {
        if (e.target !== el) return;
        el.classList.remove('anim-up');
        el.removeEventListener('animationend', done);
    });
});

// ---- Jejak kaki melayang di panel animasi ----
const pawSvg =
    '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="9" r="2.3"/><circle cx="9.5" cy="4.8" r="2.3"/><circle cx="14.5" cy="4.8" r="2.3"/><circle cx="19" cy="9" r="2.3"/><path d="M12 10.5c-3.5 0-7 4.5-7 7.5 0 2 1.6 3 3.3 3 1.5 0 2.4-.8 3.7-.8s2.2.8 3.7.8c1.7 0 3.3-1 3.3-3 0-3-3.5-7.5-7-7.5z"/></svg>';
const pawsBox = $('paws');
if (pawsBox) {
    for (let i = 0; i < 14; i++) {
        const p = document.createElement('div');
        p.className = 'paw';
        p.innerHTML = pawSvg;
        p.style.left = Math.random() * 100 + '%';
        p.style.setProperty('--s', 14 + Math.random() * 22 + 'px');
        p.style.setProperty('--t', 10 + Math.random() * 10 + 's');
        p.style.setProperty('--d', -Math.random() * 20 + 's');
        p.style.setProperty('--r', Math.random() * 60 - 30 + 'deg');
        pawsBox.appendChild(p);
    }
}

// ---- Teks berjalan (halaman login) ----
const typed = $('typed');
if (typed) {
    const words = ['grooming kucing', 'penitipan hewan', 'belanja pakan', 'perawatan anjing'];
    let wi = 0, ci = 0, del = false;
    (function type() {
        const w = words[wi];
        typed.textContent = w.slice(0, ci);
        if (!del && ci < w.length) ci++;
        else if (del && ci > 0) ci--;
        else if (!del) { del = true; return setTimeout(type, 1400); }
        else { del = false; wi = (wi + 1) % words.length; }
        setTimeout(type, del ? 40 : 85);
    })();
}

// ---- Logo bergetar saat ada kesalahan ----
const logoBox = $('logoBox');
const shakeLogo = () => {
    if (!logoBox) return;
    logoBox.classList.remove('react-shake');
    void logoBox.offsetWidth;
    logoBox.classList.add('react-shake');
};
if (logoBox) {
    logoBox.addEventListener('animationend', (e) => {
        if (e.target === logoBox) logoBox.classList.remove('react-shake');
    });
}

// ---- Tombol tampil/sembunyi kata sandi ----
document.querySelectorAll('.pw-toggle').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = btn.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.querySelector('.eye-on').classList.toggle('hidden', show);
        btn.querySelector('.eye-off').classList.toggle('hidden', !show);
        btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        input.focus();
    });
});

// Kembali dengan tombol Back (cache browser): muat ulang supaya tombol tidak terkunci
window.addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

// ---- Form ----
const form = document.querySelector('[data-auth-form]');
if (form) {
    const mode = form.dataset.authForm; // 'login' | 'register'
    const submitBtn = form.querySelector('button[type="submit"]');

    const rules = {
        login: {
            email: (v) => (/^\S+@\S+\.\S+$/.test(v) ? '' : 'Masukkan alamat email yang valid.'),
            password: (v) => (v ? '' : 'Kata sandi wajib diisi.'),
        },
        register: {
            name: (v) => (v.trim().length >= 3 ? '' : 'Nama minimal 3 karakter.'),
            email: (v) => (/^\S+@\S+\.\S+$/.test(v) ? '' : 'Masukkan alamat email yang valid.'),
            password: (v) => (v.length >= 8 ? '' : 'Kata sandi minimal 8 karakter.'),
            password_confirmation: (v) =>
                v && v === $('password').value ? '' : 'Konfirmasi kata sandi tidak cocok.',
        },
    }[mode];
    const keys = Object.keys(rules);

    function check(key, show) {
        const input = $(key);
        const field = input.closest('.field');
        const errEl = field.parentElement.querySelector('.err');
        const msg = rules[key](input.value);

        if (mode === 'register') field.classList.toggle('valid', !msg);

        if (show) {
            errEl.textContent = msg;
            errEl.classList.toggle('show', !!msg);
            input.classList.toggle('border-error', !!msg);
            if (msg) {
                field.classList.remove('shake');
                void field.offsetWidth;
                field.classList.add('shake');
            }
        } else if (!msg) {
            errEl.classList.remove('show');
            input.classList.remove('border-error');
        }
        return !msg;
    }

    function updateProgress() {
        const bar = $('progBar');
        if (!bar) return;
        const done = keys.filter((k) => !rules[k]($(k).value)).length;
        const pct = Math.round((done / keys.length) * 100);
        bar.style.width = pct + '%';
        $('progTxt').textContent = pct + '%';
    }

    keys.forEach((k) => {
        const input = $(k);
        input.addEventListener('input', () => {
            // hapus pesan error dari server begitu pengguna mulai mengetik
            check(k, false);
            if (k === 'password' && mode === 'register' && $('password_confirmation').value) {
                check('password_confirmation', false);
            }
            updateProgress();
        });
        input.addEventListener('blur', () => {
            if (input.value) check(k, true);
        });
    });

    // Nilai lama (setelah validasi server gagal): tandai kolom yang sudah benar
    keys.forEach((k) => { if ($(k).value) check(k, false); });
    updateProgress();

    // Ada pesan error dari server -> logo bergetar
    if (form.querySelector('.err.show')) setTimeout(shakeLogo, 600);

    // Efek riak pada tombol
    submitBtn.addEventListener('click', (e) => {
        const r = submitBtn.getBoundingClientRect();
        const s = Math.max(r.width, r.height);
        const rp = document.createElement('span');
        rp.className = 'ripple';
        rp.style.cssText = `width:${s}px;height:${s}px;left:${e.clientX - r.left - s / 2}px;top:${e.clientY - r.top - s / 2}px`;
        submitBtn.appendChild(rp);
        setTimeout(() => rp.remove(), 600);
    });

    let submitting = false;
    form.addEventListener('submit', (e) => {
        if (submitting) {
            e.preventDefault();
            return;
        }

        const results = keys.map((k) => check(k, true));

        if (results.includes(false)) {
            e.preventDefault();
            shakeLogo();
            return;
        }

        // Valid: tampilkan animasi kucing berputar pada tombol lalu kirim form ke server
        e.preventDefault();
        submitting = true;
        submitBtn.disabled = true;
        $('btnText').textContent = mode === 'login' ? 'Memproses...' : 'Membuat akun...';
        $('btnSpin').classList.remove('hidden');
        $('btnArrow').classList.add('hidden');

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        setTimeout(() => HTMLFormElement.prototype.submit.call(form), reduceMotion ? 0 : 550);
    });
}
