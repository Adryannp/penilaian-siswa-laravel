document.addEventListener('DOMContentLoaded', () => {
  const body = document.body;

  document.querySelector('[data-menu]')?.addEventListener('click', () => {
    body.classList.toggle('menu-buka');
  });

  document.addEventListener('click', (e) => {
    if (body.classList.contains('menu-buka') && !e.target.closest('.sidebar') && !e.target.closest('[data-menu]')) {
      body.classList.remove('menu-buka');
    }
  });

  // Konfirmasi sebelum menghapus: <form data-konfirmasi="Pesan...">
  document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (!window.confirm(form.dataset.konfirmasi)) e.preventDefault();
    });
  });

  // Toggle tampil/sembunyikan kata sandi pada halaman login & register
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = document.getElementById(targetId);
      if (!input) return;

      const tampilkan = input.type === 'password';
      input.type = tampilkan ? 'text' : 'password';
      btn.setAttribute('aria-pressed', tampilkan ? 'true' : 'false');
      btn.setAttribute('aria-label', tampilkan ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

      const ikonLihat = btn.querySelector('[data-ikon="lihat"]');
      const ikonTutup = btn.querySelector('[data-ikon="tutup"]');
      if (ikonLihat && ikonTutup) {
        ikonLihat.hidden = tampilkan;
        ikonTutup.hidden = !tampilkan;
      }
    });
  });

  // Pengaturan Mode Gelap / Mode Terang
  const root = document.documentElement;
  const themeButtons = document.querySelectorAll('[data-theme-toggle]');

  const syncThemeUI = (isDark) => {
    themeButtons.forEach((btn) => {
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      btn.setAttribute('aria-label', isDark ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap');
      const moon = btn.querySelector('[data-theme-icon="moon"]');
      const sun = btn.querySelector('[data-theme-icon="sun"]');
      const label = btn.querySelector('[data-theme-label]');
      if (moon) moon.hidden = isDark;
      if (sun) sun.hidden = !isDark;
      if (label) label.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
    });
  };

  syncThemeUI(root.getAttribute('data-theme') === 'dark');

  themeButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const nextDark = root.getAttribute('data-theme') !== 'dark';
      if (nextDark) {
        root.setAttribute('data-theme', 'dark');
      } else {
        root.removeAttribute('data-theme');
      }
      try {
        localStorage.setItem('theme', nextDark ? 'dark' : 'light');
      } catch (e) {}
      syncThemeUI(nextDark);
      window.dispatchEvent(new CustomEvent('themechange', { detail: { theme: nextDark ? 'dark' : 'light' } }));
    });
  });
});
