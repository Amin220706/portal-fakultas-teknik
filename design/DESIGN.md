# Sistem Desain Portal Fakultas Teknik

Sumber: proyek Stitch `portal-institusi-ft` (`projects/12908288284954154830`).

## Halaman

| Halaman | HTML | Screenshot | Ukuran |
|---|---|---|---|
| Beranda | [01-beranda.html](01-beranda.html) | [01-beranda.png](01-beranda.png) | 1280 x 3255 |
| Daftar dan detail berita | [02-daftar-detail-berita.html](02-daftar-detail-berita.html) | [02-daftar-detail-berita.png](02-daftar-detail-berita.png) | 1280 x 1441 |
| Direktori laboratorium dan jadwal pinjam | [03-direktori-laboratorium.html](03-direktori-laboratorium.html) | [03-direktori-laboratorium.png](03-direktori-laboratorium.png) | 1280 x 1393 |
| Login admin | [04-login-admin.html](04-login-admin.html) | [04-login-admin.png](04-login-admin.png) | 1280 x 1024 |
| Dashboard admin | [05-dashboard-admin.html](05-dashboard-admin.html) | [05-dashboard-admin.png](05-dashboard-admin.png) | 1280 x 1024 |
| Kelola berita, laboratorium, dan jadwal | [06-kelola-berita-lab-jadwal.html](06-kelola-berita-lab-jadwal.html) | [06-kelola-berita-lab-jadwal.png](06-kelola-berita-lab-jadwal.png) | 1280 x 1024 |

## Warna

### Brand dan aksen

- Primary: `#001535`
- Primary container: `#0F2A52`
- Accent emas: `#C99700`
- Accent soft: `#FEF3C7`
- On accent: `#261A00`

### Permukaan dan teks

- Background/surface: `#FAF9FD`
- Surface lowest: `#FFFFFF`
- Surface low: `#F4F3F7`
- Surface: `#EFEDF1`
- Surface high: `#E9E7EB`
- Surface highest: `#E3E2E6`
- On surface: `#1A1B1E`
- On surface variant: `#44474E`
- Outline: `#74777F`
- Outline variant: `#C4C6D0`

### Status

- Success: `#15803D`
- Success container: `#DCFCE7`
- On success container: `#14532D`
- Warning: `#B45309`
- Warning container: `#FEF3C7`
- On warning container: `#78350F`
- Error: `#BA1A1A`
- Error container: `#FFDAD6`
- On error container: `#93000A`

## Tipografi

- Display dan headline: Mulish, berat 700-800
- Title, body, dan label: Instrument Sans, berat 400-600
- Monospace: Spline Sans Mono, berat 500
- Ikon: Material Symbols Outlined

### Skala teks

- Display large: 44 px / 52 px
- Display medium: 36 px / 44 px
- Headline large: 28 px / 36 px
- Headline medium: 22 px / 30 px
- Headline small: 18 px / 26 px
- Title large: 18 px / 26 px
- Title medium: 16 px / 24 px
- Title small: 14 px / 20 px
- Body large: 16 px / 26 px
- Body medium: 14 px / 22 px
- Body small: 12 px / 18 px
- Label large: 14 px / 20 px
- Label medium/small: 12 px / 16 px atau 14 px
- Mono small: 12 px / 18 px

## Spasi dan radius

- Gutter extra small: 4 px
- Gutter small: 8 px
- Gutter medium: 16 px
- Gutter large: 24 px
- Gutter extra large: 32 px
- Section: 48 px
- Page margin: 24 px
- Container standar: `max-w-7xl`, biasanya 1280 px viewport
- Padding umum: 24 px pada konten dan 48-64 px pada blok section

Radius:

- Small: 4 px
- Default: 8 px
- Medium: 12 px
- Large: 16 px
- Extra large: 24 px
- Pill: 9999 px

## Komponen

- Navbar resmi dengan top accent bar biru dan emas
- Hero slider/banner dengan headline besar dan CTA
- Card berita dengan kategori, tanggal, ringkasan, dan thumbnail
- Card program studi dan fasilitas
- Card profil pimpinan
- Testimoni dalam card
- Footer tiga kolom dengan tautan sistem informasi
- Sidebar navigasi admin
- Ringkasan/metric card
- Tabel responsif dan status berwarna
- Filter dan tab kategori
- Form login dengan icon input, toggle password, dan remember me
- Form CRUD dengan label, input, textarea, select, dan tombol simpan
- Tabel jadwal laboratorium dengan status
- Tombol primary biru, secondary/neutral, dan aksen emas

## Pola interaksi

- Transisi state: 120 ms, easing out
- Surface enter: 250 ms
- Surface exit: 150 ms
- Fokus input: border primary disertai ring 2 px
- Hover card/link: perubahan border atau latar tanpa layout shift
- Button: border radius 8 px dan padding horizontal 20 px
