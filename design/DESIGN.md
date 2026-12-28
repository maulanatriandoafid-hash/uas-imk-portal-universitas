---
name: "Universitas Negeri Nusantara — Academic Portal Design System"
description: "Sistem desain portal resmi Universitas Negeri Nusantara yang profesional akademik, modern, bersih, dan responsif dengan aksesibilitas tinggi."
---

## Overview

Sistem desain ini dirancang untuk **Portal Resmi Universitas Negeri Nusantara (UNN)** — melayani mahasiswa, dosen, staf akademik, serta publik dan calon mahasiswa. Gaya visualnya memadukan **Corporate / Modern** dengan sentuhan **Editorial Akademik**: terstruktur, berwibawa, bersih, dan mudah dipindai (prinsip IMK: kejelasan hierarki, kontras tinggi, dan keterbacaan optimal di desktop 1366px maupun mobile 360px).

## Colors

Palet warna berakar pada **Biru Tua Akademik** (`#0F2A4A`) sebagai identitas utama yang mencerminkan integritas dan tradisi keilmuan, dipadukan dengan aksen **Emas Hangat** (`#D4A017`) untuk penanda prestasi dan penekanan selektif, di atas kanvas terang **Abu-abu Sangat Muda** (`#F8FAFC`) dan putih bersih (`#FFFFFF`) untuk keterbacaan maksimal.

- **Primary (`#0F2A4A`):** Warna utama navbar, tombol aksi utama, dan elemen identitas institusi.
- **Brand Gold (`#D4A017`):** Aksen hangat untuk garis penanda, sorotan agenda penting, dan tombol sekunder pada latar gelap.
- **Surface & Background (`#F8FAFC` / `#FFFFFF`):** Latar bersih dengan kontras teks gelap (`#1A1C1E`) memenuhi standar WCAG AA/AAA.
- **Category Badges:** Warna semantik terstruktur untuk kategori Kalender Akademik (`KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda`) agar mudah dibedakan secara visual sekaligus tetap disertai teks label yang jelas.

```yaml
colors:
  brand-navy: "#0F2A4A"
  brand-gold: "#D4A017"
  on-brand-gold: "#1A1C1E"
  success: "#146C2E"
  on-success: "#FFFFFF"
  success-container: "#E6F4EA"
  on-success-container: "#0D471D"
  info: "#0F4C81"
  on-info: "#FFFFFF"
  info-container: "#E3EFFB"
  on-info-container: "#0A3256"
  warning: "#8A5300"
  on-warning: "#FFFFFF"
  warning-container: "#FFF3DC"
  on-warning-container: "#5C3600"
  purple-badge: "#5B3286"
  on-purple-badge: "#FFFFFF"
  purple-badge-container: "#F3EAFF"
  on-purple-badge-container: "#3B1B5E"
  light:
    primary: "#0F2A4A"
    on-primary: "#FFFFFF"
    primary-container: "#D4E3FF"
    on-primary-container: "#001C3A"
    secondary: "#795900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFEFD5"
    on-secondary-container: "#402D00"
    tertiary: "#485F82"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#EBF1FF"
    on-tertiary-container: "#173151"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F8FAFC"
    on-background: "#1A1C1E"
    surface: "#F8FAFC"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F6"
    surface-container: "#EFEDF0"
    surface-container-high: "#E9E7EB"
    surface-container-highest: "#E3E2E5"
    on-surface: "#1A1C1E"
    surface-variant: "#E0E2EB"
    on-surface-variant: "#43474E"
    outline: "#74777F"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F2A4A"
    inverse-on-surface: "#F8FAFC"
    inverse-primary: "#B0C8F0"
  dark:
    primary: "#B0C8F0"
    on-primary: "#173151"
    primary-container: "#0F2A4A"
    on-primary-container: "#D4E3FF"
    secondary: "#F6BE39"
    on-secondary: "#402D00"
    secondary-container: "#5C4300"
    on-secondary-container: "#FFEFD5"
    tertiary: "#94ACD3"
    on-tertiary: "#001C3A"
    tertiary-container: "#304869"
    on-tertiary-container: "#D4E3FF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E5"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1C1E"
    surface-container: "#1F2022"
    surface-container-high: "#292A2C"
    surface-container-highest: "#343537"
    on-surface: "#E3E2E5"
    surface-variant: "#43474E"
    on-surface-variant: "#C4C6CF"
    outline: "#8E9198"
    outline-variant: "#43474E"
    inverse-surface: "#E3E2E5"
    inverse-on-surface: "#1A1C1E"
    inverse-primary: "#0F2A4A"
```

## Typography

Sistem tipografi memadukan **PT Serif** untuk judul utama (memberikan wibawa institusi pendidikan tinggi) dengan **PT Sans** untuk teks fungsional, navigasi, dan konten akademik (keterbacaan tinggi pada ukuran kecil dan layar mobile), serta **Source Code Pro** untuk kode mata kuliah atau tanggal tabular.

```yaml
typography:
  display-lg:
    fontFamily: "PT Serif"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "PT Serif"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "PT Serif"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "PT Serif"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "PT Serif"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "PT Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "PT Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.25px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** pada desktop (`1366px` viewport dengan kontainer maksimum `1200px` dan margin horizontal `32px`) serta **Fluid Single-Column Grid** pada mobile (`360px` viewport dengan margin horizontal `16px`). Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme visual yang konsisten antar-bagian.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-sm: 40px
  page-margin: 32px
  page-margin-mobile: 16px
```

## Elevation & Depth

Menggunakan pendekatan **Tonal Layers & Subtle Outlines**: permukaan kartu putih (`surface-container-lowest`) duduk di atas latar `#F8FAFC` (`surface`) dengan garis tepi tipis (`outline-variant`) dan bayangan halus yang tidak berlebihan, menjaga tampilan tetap bersih, ringan, dan profesional.

## Shapes

Sudut membulat yang terukur mencerminkan karakter modern namun formal: `rounded-DEFAULT` (`8px`) untuk tombol dan input, `rounded-md` (`12px`) untuk kartu berita, program studi, dan agenda akademik, serta `rounded-full` untuk badge kategori dan avatar.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi cepat dan tidak mengganggu (`150ms` `ease-out`) untuk state hover tombol, tab kategori kalender akademik, dan pembukaan menu navigasi mobile. Tidak ada animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Bahasa Indonesia baku yang hangat, informatif, dan lugas. Seluruh label tombol menggunakan frasa tindakan yang jelas (mis. `"Lihat Kalender Akademik"`, `"Jelajahi Program Studi"`, `"Portal Admin"`). Format tanggal menggunakan standar Indonesia (`14 Agustus 2026` atau `14 – 25 Agustus 2026`) dengan angka tabular (`tabular-nums`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Select** → `@components/select.html` — `select-native`, `select-custom`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
