import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Nilai warna disimpan sebagai variabel CSS di resources/css/app.css.
const warna = (nama) => `rgb(var(--${nama}) / <alpha-value>)`;

const skala = (nama) =>
    Object.fromEntries([50, 100, 200, 300, 400, 500, 600, 700, 800, 900].map((n) => [n, warna(`${nama}-${n}`)]));

const status = (nama) => ({ DEFAULT: warna(nama), lembut: warna(`${nama}-lembut`) });

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                latar: warna('latar'),
                permukaan: warna('permukaan'),
                netral: skala('netral'),
                aksen: skala('aksen'),
                utama: { DEFAULT: warna('utama'), tua: warna('utama-tua') },
                sukses: status('sukses'),
                peringatan: status('peringatan'),
                bahaya: status('bahaya'),
                info: status('info'),
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans Variable"', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                display: ['clamp(2.5rem, 1.6rem + 3.6vw, 4rem)', { lineHeight: '1.08', letterSpacing: '-0.035em' }],
                h1: ['clamp(2rem, 1.6rem + 1.6vw, 2.75rem)', { lineHeight: '1.15', letterSpacing: '-0.03em' }],
                h2: ['clamp(1.5rem, 1.35rem + 0.6vw, 1.75rem)', { lineHeight: '1.25', letterSpacing: '-0.02em' }],
                h3: ['1.125rem', { lineHeight: '1.4', letterSpacing: '-0.01em' }],
            },
            borderRadius: { kartu: '12px', kontrol: '8px' },
            boxShadow: {
                halus: '0 1px 2px rgb(60 40 25 / 0.06)',
                angkat: '0 8px 24px -8px rgb(60 40 25 / 0.18)',
            },
            maxWidth: { situs: '1120px', teks: '720px' },
        },
    },

    plugins: [forms],
};
