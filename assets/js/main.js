/**
 * BODY FIT – main.js
 * Handles: table search, modals, password toggle, plan preview
 */

document.addEventListener('DOMContentLoaded', () => {

    // ─── Live Table Search ──────────────────────────────────────────────────
    const searchInput = document.getElementById('searchInput');
    const table       = document.getElementById('membersTable');

    if (searchInput && table) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    }

    // ─── Check-in Modal ─────────────────────────────────────────────────────
    const checkinBtn  = document.getElementById('checkinBtn');
    const checkinModal= document.getElementById('checkinModal');
    const modalClose  = document.getElementById('modalClose');

    if (checkinBtn && checkinModal) {
        checkinBtn.addEventListener('click', (e) => {
            e.preventDefault();
            checkinModal.classList.add('open');
        });
    }
    if (modalClose && checkinModal) {
        modalClose.addEventListener('click', () => {
            checkinModal.classList.remove('open');
        });
    }
    if (checkinModal) {
        checkinModal.addEventListener('click', (e) => {
            if (e.target === checkinModal) checkinModal.classList.remove('open');
        });
    }

    // ─── Password Visibility Toggle ─────────────────────────────────────────
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', () => {
            const targetId = icon.dataset.target;
            const input    = document.getElementById(targetId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // ─── Plan Preview (Assign Membership page) ──────────────────────────────
    const planSelect  = document.getElementById('planSelect');
    const planPreview = document.getElementById('planPreview');
    const prevPrice   = document.getElementById('prevPrice');
    const prevDays    = document.getElementById('prevDays');
    const prevDesc    = document.getElementById('prevDesc');

    if (planSelect && planPreview) {
        planSelect.addEventListener('change', () => {
            const opt = planSelect.options[planSelect.selectedIndex];
            if (!opt.value) {
                planPreview.style.display = 'none';
                return;
            }
            prevPrice.textContent = '₱' + parseFloat(opt.dataset.price).toLocaleString('en-PH', { minimumFractionDigits: 2 });
            prevDays.textContent  = opt.dataset.days;
            prevDesc.textContent  = opt.dataset.desc || '—';
            planPreview.style.display = 'block';
        });
    }

    // ─── Role Toggle (Login page) ────────────────────────────────────────────
    document.querySelectorAll('.role-btn input').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.role-btn span').forEach(s => s.style.borderColor = '');
        });
    });

    // ─── Mobile Nav Toggle ───────────────────────────────────────────────────
    const navToggle  = document.getElementById('navToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (navToggle && mobileMenu) {
        navToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
        });
        document.addEventListener('click', (e) => {
            if (!navToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.remove('open');
            }
        });
    }

    // ─── Auto-dismiss Alerts ─────────────────────────────────────────────────
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity    = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ─── Confirm Delete Links ────────────────────────────────────────────────
    // (handled inline via onclick="return confirm(...)" in views)

});
