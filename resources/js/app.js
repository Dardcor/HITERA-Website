import {
    createIcons,
    ArrowLeft, ArrowRight, ArrowUpRight, Bell, Briefcase, Car, Check, CheckCircle,
    CheckCircle2, CheckSquare, ChevronLeft, ChevronRight, Clipboard, Clock, Dumbbell,
    Droplet, Edit3, Eye, EyeOff, Gamepad2, Globe, GraduationCap, Heart, HeartPulse,
    Info, AlertCircle, AlertTriangle, LayoutDashboard, ListTodo, Loader2, Lock, LogOut,
    MapPin, Menu, Minus, Moon, Plus, Receipt, Save, Search, Settings, Shield,
    ShoppingBag, Smartphone, Sun, Trash2, TrendingDown, TrendingUp, User, Utensils,
    Wallet, X, Zap,
} from 'lucide';

createIcons({
    icons: {
        ArrowLeft, ArrowRight, ArrowUpRight, Bell, Briefcase, Car, Check, CheckCircle,
        CheckCircle2, CheckSquare, ChevronLeft, ChevronRight, Clipboard, Clock, Dumbbell,
        Droplet, Edit3, Eye, EyeOff, Gamepad2, Globe, GraduationCap, Heart, HeartPulse,
        Info, AlertCircle, AlertTriangle, LayoutDashboard, ListTodo, Loader2, Lock, LogOut,
        MapPin, Menu, Minus, Moon, Plus, Receipt, Save, Search, Settings, Shield,
        ShoppingBag, Smartphone, Sun, Trash2, TrendingDown, TrendingUp, User, Utensils,
        Wallet, X, Zap,
    },
});

// ---------- Tema (ThemeContext) ----------
// Server merender data-theme dari settings user; untuk tamu pakai localStorage.
(function initTheme() {
    const serverTheme = document.documentElement.getAttribute('data-theme');
    const stored = localStorage.getItem('hitera-theme');
    if (!document.body.dataset.authenticated) {
        const theme = stored || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('hitera-theme', theme);
    } else if (serverTheme) {
        localStorage.setItem('hitera-theme', serverTheme);
    }
})();

// ---------- Toast (Toast.tsx) ----------
const toastIcons = {
    success: 'check-circle',
    error: 'alert-circle',
    info: 'info',
    warning: 'alert-triangle',
};
const toastBorders = {
    success: 'border-[var(--accent-green)] text-[var(--accent-green)]',
    error: 'border-[var(--accent-red)] text-[var(--accent-red)]',
    info: 'border-[var(--accent-blue)] text-[var(--accent-blue)]',
    warning: 'border-[var(--accent-yellow)] text-[var(--accent-yellow)]',
};

window.hiteraToast = function (message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const el = document.createElement('div');
    el.className = `pointer-events-auto flex items-center justify-between min-w-[280px] max-w-md px-4 py-3 rounded-[var(--radius-sm)] border shadow-lg animate-in slide-in-from-bottom-4 duration-300 bg-[var(--bg-card)] ${toastBorders[type] || toastBorders.success}`;
    el.innerHTML = `
        <div class="flex items-center gap-3">
            <i data-lucide="${toastIcons[type] || toastIcons.success}" style="width:18px;height:18px"></i>
            <span class="text-sm font-medium text-[var(--text-primary)]"></span>
        </div>
        <button class="ml-4 p-1 hover:bg-white/10 rounded transition-colors" aria-label="Tutup">
            <i data-lucide="x" style="width:14px;height:14px" class="text-[var(--text-muted)]"></i>
        </button>`;
    el.querySelector('span').textContent = message;
    el.querySelector('button').addEventListener('click', () => el.remove());
    container.appendChild(el);
    createIcons({ icons: { CheckCircle, AlertCircle, Info, AlertTriangle, X } });
    setTimeout(() => el.remove(), 4000);
};

// Flash message dari server -> toast
document.querySelectorAll('[data-toast]').forEach((el) => {
    window.hiteraToast(el.dataset.toast, el.dataset.toastType || 'success');
});

// ---------- Modal (Modal.tsx) ----------
function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeModal(modal) {
    modal.classList.add('hidden');
    document.body.style.overflow = 'unset';
}
document.querySelectorAll('[data-modal-open]').forEach((btn) => {
    btn.addEventListener('click', () => openModal(btn.dataset.modalOpen));
});
document.querySelectorAll('[data-modal]').forEach((modal) => {
    modal.querySelectorAll('[data-modal-close]').forEach((el) => {
        el.addEventListener('click', () => closeModal(modal));
    });
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('[data-modal]:not(.hidden)').forEach(closeModal);
    }
});

// ---------- Konfirmasi hapus (confirm() di sumber) ----------
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
});

// ---------- Toggle password (Input.tsx) ----------
document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = btn.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.querySelectorAll('svg, i').forEach((icon) => icon.classList.toggle('hidden'));
    });
});

// ---------- Sidebar collapse (Sidebar.tsx) ----------
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebar-toggle');
if (sidebar && sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
        const collapsed = sidebar.classList.toggle('sidebar-collapsed');
        sidebar.classList.toggle('w-20', collapsed);
        sidebar.classList.toggle('w-64', !collapsed);
        sidebar.querySelectorAll('.sidebar-label').forEach((el) => el.classList.toggle('hidden', collapsed));
        const logo = document.getElementById('sidebar-logo');
        if (logo) logo.classList.toggle('hidden', collapsed);
        document.getElementById('sidebar-icon-menu')?.classList.toggle('hidden', !collapsed);
        document.getElementById('sidebar-icon-close')?.classList.toggle('hidden', collapsed);
        const header = document.getElementById('sidebar-header');
        if (header) {
            header.classList.toggle('justify-center', collapsed);
            header.classList.toggle('justify-between', !collapsed);
            header.classList.toggle('px-6', !collapsed);
            header.classList.toggle('py-6', !collapsed);
        }
        sidebar.querySelectorAll('.sidebar-link').forEach((el) => {
            el.classList.toggle('justify-center', collapsed);
        });
    });
}

// ---------- Form transaksi: toggle jenis + kategori (TransaksiForm.tsx) ----------
const transaksiForm = document.getElementById('transaksi-form');
if (transaksiForm) {
    const jenisInput = transaksiForm.querySelector('[name="jenis"]');
    const kategoriSelect = transaksiForm.querySelector('[name="kategori"]');
    const options = JSON.parse(transaksiForm.dataset.kategori || '{}');
    transaksiForm.querySelectorAll('[data-jenis]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const jenis = btn.dataset.jenis;
            jenisInput.value = jenis;
            transaksiForm.querySelectorAll('[data-jenis]').forEach((b) => {
                const active = b.dataset.jenis === jenis;
                b.className = 'flex-1 py-2 text-sm font-bold rounded-md transition-all ' + (active
                    ? (jenis === 'pemasukan' ? 'bg-[var(--accent-green)] text-[#0a0a0f]' : 'bg-[var(--accent-red)] text-white')
                    : 'text-[var(--text-muted)] hover:text-[var(--text-primary)]');
            });
            kategoriSelect.innerHTML = '';
            (options[jenis] || []).forEach((opt) => {
                const o = document.createElement('option');
                o.value = opt.value;
                o.textContent = opt.label;
                kategoriSelect.appendChild(o);
            });
        });
    });
}

// ---------- Form kesehatan: counter (KesehatanForm.tsx) ----------
document.querySelectorAll('[data-counter]').forEach((wrap) => {
    const input = wrap.querySelector('input[type="hidden"]');
    const display = wrap.querySelector('[data-counter-value]');
    const min = parseInt(wrap.dataset.min || '0', 10);
    const max = parseInt(wrap.dataset.max || '999', 10);
    const step = parseInt(wrap.dataset.step || '1', 10);
    wrap.querySelector('[data-counter-dec]')?.addEventListener('click', () => {
        input.value = Math.max(min, parseInt(input.value || '0', 10) - step);
        display.textContent = input.value;
    });
    wrap.querySelector('[data-counter-inc]')?.addEventListener('click', () => {
        input.value = Math.min(max, parseInt(input.value || '0', 10) + step);
        display.textContent = input.value;
    });
});

// ---------- Form tugas: prioritas + clear deadline (TugasForm.tsx) ----------
const tugasForm = document.getElementById('tugas-form');
if (tugasForm) {
    const prioritasInput = tugasForm.querySelector('[name="prioritas"]');
    const activeClasses = {
        tinggi: 'bg-[var(--accent-red)] text-white',
        sedang: 'bg-[var(--accent-yellow)] text-[#0a0a0f]',
        rendah: 'bg-[var(--accent-blue)] text-[#0a0a0f]',
    };
    tugasForm.querySelectorAll('[data-prioritas]').forEach((btn) => {
        btn.addEventListener('click', () => {
            prioritasInput.value = btn.dataset.prioritas;
            tugasForm.querySelectorAll('[data-prioritas]').forEach((b) => {
                const active = b.dataset.prioritas === btn.dataset.prioritas;
                b.className = 'flex-1 py-2 text-xs font-bold rounded-md transition-all capitalize ' + (active
                    ? activeClasses[b.dataset.prioritas]
                    : 'text-[var(--text-muted)] hover:text-[var(--text-primary)]');
            });
        });
    });
}
document.querySelectorAll('[data-clear-input]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.clearInput);
        if (input) input.value = '';
        btn.classList.add('hidden');
    });
});

// ---------- Pengaturan notifikasi: auto-submit toggle & jam ----------
document.querySelectorAll('[data-auto-submit]').forEach((input) => {
    input.addEventListener('change', () => input.closest('form')?.submit());
});
document.querySelectorAll('[data-time-picker]').forEach((wrap) => {
    wrap.addEventListener('click', (e) => {
        const input = wrap.querySelector('input[type="time"]');
        if (input && e.target !== input) {
            try { input.showPicker(); } catch { input.focus(); }
        }
    });
});

// ---------- Lokasi: geolocation (lokasi/page.tsx) ----------
const lokasiToggle = document.getElementById('lokasi-toggle');
if (lokasiToggle) {
    const statusEl = document.getElementById('lokasi-status');
    const checkLocation = () => {
        if (!statusEl) return;
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => { statusEl.textContent = `Lokasi saat ini: ${pos.coords.latitude}, ${pos.coords.longitude}`; },
                () => { statusEl.textContent = 'Lokasi saat ini: Gagal mengambil lokasi'; }
            );
        } else {
            statusEl.textContent = 'Lokasi saat ini: Browser tidak mendukung Geolocation';
        }
    };
    if (lokasiToggle.checked) checkLocation();
    lokasiToggle.addEventListener('change', () => {
        if (lokasiToggle.checked) checkLocation();
        lokasiToggle.closest('form')?.submit();
    });
}

// ---------- Loading page: redirect setelah 2 detik ----------
if (document.body.dataset.loadingRedirect) {
    setTimeout(() => { window.location.href = '/dashboard'; }, 2000);
}

// ---------- PWA service worker ----------
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
