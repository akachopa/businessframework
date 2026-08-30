# Framework Workspace

Workspace framework bisnis untuk mempelajari, mengisi, menghubungkan, dan membandingkan framework seperti SWOT, SMART, OKR, dan BMC.

Loop produk: **Learn → Apply → Connect → Compare → Review → Improve**.

## Stack

- Laravel 13, PHP 8.5
- PostgreSQL, Redis
- Inertia.js + Vue 3 + TypeScript + Tailwind CSS

## Setup

```bash
composer setup
```

Atau secara manual:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Akun seed:

- `test@example.com` / `password`
- `admin@example.com` / `password`

## Alur utama

1. Daftar / masuk
2. Buat profil bisnis
3. Pelajari framework di katalog (25 aktif, sisanya Coming Soon)
4. Buat dokumen, autosave, tandai selesai
5. Impor data terkait (misalnya SWOT → TOWS)
6. Bandingkan dokumen antarperiode
7. Ikuti Guided Journey jika belum tahu harus mulai dari mana
