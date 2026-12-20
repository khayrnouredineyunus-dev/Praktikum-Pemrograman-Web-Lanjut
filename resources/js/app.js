import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Setelah validasi gagal, arahkan fokus ke kolom pertama yang salah.
document.querySelector('[aria-invalid="true"]')?.focus();
