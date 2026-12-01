# Panduan Desain UI (Design System) - hadir.in

Dokumen ini berisi spesifikasi visual yang dipakai pada modul **Absensi (`hadir.in`)** agar modul/website lain bisa dibuat **1 tema penuh**: tenang, anti-silau, rapi, dan konsisten di desktop maupun mobile.

---

## 1. Prinsip Utama
- **Anti-silau (tanpa `#FFFFFF` murni pada card):** Seluruh latar dan kartu memakai gradasi *sage* lembut agar nyaman dilihat dalam waktu lama.
- **Hierarki kedalaman terang-gelap:** Semakin terangkat sebuah elemen, semakin terang permukaannya (`#CBD5D1` -> `#EAF0EE` -> `#F3F7F6`).
- **Tanpa AI slop:**
  - Jangan memakai garis aksen tebal di atas atau samping card (`border-t-*`, `border-l-*`).
  - Jangan membelah card utama dengan blok warna pekat (*color-blocking*).
  - Jangan memakai gradien mencolok, neon, atau bayangan mengambang yang berat.

---

## 2. Palet Warna & Hierarki Surface

### A. Permukaan (Surfaces)
| Peran | Nama | Hex | Border | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| Background Halaman (`body`) | Muted Sage Grey | `#CBD5D1` | - | Kanvas utama halaman |
| Card Utama (`.sage-card`) | Soft Mist Sage | `#EAF0EE` | `1px solid #F5F9F8` | Container besar, 4 card KPI, card form, card riwayat + `shadow-sm` lembut |
| Sub-Card & Input (`.sage-subcard`) | Lifted Mist | `#F3F7F6` | `1px solid #D2DFDB` | Kotak dalam card, kartu kategori, baris tabel, input form (`border #B7C9C3`) |
| Tombol Sekunder & Hover | Soft Sage | `#E6EFEA` | `1px solid #0F766E` | Permukaan tombol sekunder (teks & ikon `#0F766E`) |
| Header Tabel | Mist Teal | `#E2ECE9` | `1px solid #D2DFDB` | Baris `thead` pada tabel data |
| Track Progress Bar | Muted Track | `#CBD5D1` | - | Latar belakang bar progres |

### B. Warna Identitas & Aksen
| Peran | Hex | Penggunaan |
| :--- | :--- | :--- |
| **Teal Utama** | `#0F766E` | 3 kapsul navbar, jam digital, angka besar KPI, kotak ikon statistik, badge `GPS Aktif` / `Valid`, bar progres, teks link |
| **Teal Gelap (Hover)** | `#115E59` | State hover tombol teal & link |
| **Teal Cerah (Aktif)** | `#14B8A6` | Pill menu navigasi yang sedang aktif di navbar & mobile bottom dock |
| **Oranye Utama (CTA)** | `#F97316` | Tombol aksi utama (CTA), tombol `Keluar`, badge `Belum Presensi` / `Telat` / `Menunggu`, ikon jam pasir, kotak ikon `Menunggu Review`, dot `Lewat 08:15` |
| **Oranye Gelap (Hover)** | `#EA580C` | State hover tombol oranye |
| **Oranye Teks (Di Surface Terang)** | `#9A3412` | Teks peringatan/keterangan oranye di atas `#EAF0EE` / `#F3F7F6` |

### C. Tipografi & Teks
| Peran | Hex |
| :--- | :--- |
| Teks Utama (`--ink`) | `#0F2E2B` |
| Teks Sekunder (`--muted`) | `#3D5754` |
| Teks di Atas Navbar Teal | `#F8FAFC` (subteks: `#CCFBF1`) |
| Teks di Atas Tombol Oranye & Badge Solid | `#FFFFFF` |

---

## 3. Tipografi
- **Font Utama (Sans):** `Plus Jakarta Sans` (weight `400`, `500`, `600`, `700`, `800`).
- **Font Angka/Kode (Mono):** `JetBrains Mono` (weight `400`, `500`, `600`).
- **Wajib `tabular-nums`** (`font-variant-numeric: tabular-nums;`) untuk semua jam digital, tanggal, angka statistik, durasi, jarak, dan IP address agar angka tidak bergeser saat berubah.

```html
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
```

---

## 4. Token Siap Pakai (Tailwind Config & CSS)

### Tailwind Config (`tailwind.config`)
```js
tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            colors: {
                canvas: '#CBD5D1',
                sage: {
                    DEFAULT: '#EAF0EE',
                    cardBorder: '#F5F9F8',
                    border: '#D2DFDB',
                    recessed: '#F3F7F6',
                    recessedBorder: '#D2DFDB',
                    soft: '#E6EFEA',
                    track: '#CBD5D1',
                },
                teal: {
                    DEFAULT: '#0F766E',
                    deep: '#115E59',
                    active: '#14B8A6',
                },
                orange: {
                    DEFAULT: '#F97316',
                    hover: '#EA580C',
                    text: '#9A3412',
                },
                ink: '#0F2E2B',
                muted: '#3D5754',
            },
        },
    },
};
```

### CSS Dasar Komponen
```css
:root {
    color-scheme: light;
    accent-color: #0F766E;
    scrollbar-color: #0F766E #CBD5D1;
    --canvas: #CBD5D1;
    --sage: #EAF0EE;
    --sage-card-border: #F5F9F8;
    --sage-border: #D2DFDB;
    --sage-recessed: #F3F7F6;
    --sage-soft: #E6EFEA;
    --sage-input-border: #B7C9C3;
    --teal: #0F766E;
    --teal-deep: #115E59;
    --teal-active: #14B8A6;
    --orange: #F97316;
    --orange-hover: #EA580C;
    --ink: #0F2E2B;
    --muted: #3D5754;
}

body {
    background-color: var(--canvas);
    color: var(--ink);
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
}

.sage-card {
    background: var(--sage);
    border: 1px solid var(--sage-card-border);
    border-radius: 1.25rem;
    box-shadow: 0 1px 3px rgba(15, 46, 43, 0.08), 0 6px 16px -6px rgba(15, 46, 43, 0.07);
}

.sage-subcard {
    background: var(--sage-recessed);
    border: 1px solid var(--sage-border);
    border-radius: 1rem;
    box-shadow: 0 1px 2px rgba(15, 46, 43, 0.035);
}

.nav-pill {
    background: var(--teal);
    color: #F8FAFC;
    border: 1px solid rgba(248, 250, 252, 0.12);
    box-shadow: 0 6px 18px -6px rgba(15, 118, 110, 0.34);
    border-radius: 9999px;
    padding: 6px 8px;
}

.stat-icon-box {
    width: 36px;
    height: 36px;
    border-radius: 0.75rem;
    background: var(--teal);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
```

---

## 5. Spesifikasi Komponen

1. **Navbar Mengambang (3 Kapsul Terpisah):**
   - Kiri: Logo + nama aplikasi di dalam `.nav-pill` (`#0F766E`).
   - Tengah (Desktop): Daftar menu di dalam `.nav-pill`. Menu aktif memakai background `#14B8A6` + teks putih bold.
   - Kanan: Info status/user + tombol `Keluar` bulat (`rounded-full`, `#F97316`, hover `#EA580C`, teks `#FFFFFF`).
   - Mobile (`<768px`): Bottom dock mengambang `.nav-pill` (`#0F766E`) dengan target sentuh minimal `48px` dan menu aktif `#14B8A6`.
2. **Card Statistik (KPI):**
   - Container `.sage-card` (`#EAF0EE`), padding `p-5`.
   - Pojok kanan atas: `.stat-icon-box` (`#0F766E`, atau `#F97316` khusus metrik menunggu/perhatian) berisi **inline `<svg>` putih** (`stroke-width="2"`) agar tidak pernah tampil kosong.
   - Angka besar memakai `text-teal font-mono font-extrabold tabular-nums`.
   - Progress bar: track `#CBD5D1`, fill `#0F766E`.
3. **Tombol:**
   - **CTA Utama:** `rounded-full`, min-height `44px`, background `#F97316`, teks `#FFFFFF`, hover `#EA580C`.
   - **Sekunder:** `rounded-full`, min-height `44px`, background `#E6EFEA`, border `1px solid #0F766E`, teks & ikon `#0F766E`, hover `#F3F7F6`.
   - **Teal Solid:** `rounded-full`, min-height `44px`, background `#0F766E`, teks `#FFFFFF`, hover `#115E59`.
4. **Badge Status:**
   - Valid / Hadir / Disetujui / GPS Aktif: `bg-[#0F766E] text-white rounded-full px-3 py-1 text-xs font-semibold`.
   - Belum Presensi / Telat / Menunggu / Ditolak: `bg-[#F97316] text-white rounded-full px-3 py-1 text-xs font-semibold`.
   - Netral / Selesai: `bg-[#F3F7F6] text-[#0F2E2B] border border-[#D2DFDB] rounded-full px-3 py-1 text-xs font-semibold`.
5. **Form Input & Tabel:**
   - Input/select/textarea: `bg-[#F3F7F6]`, border `1px solid #B7C9C3`, `rounded-xl`, `h-[44px]`, `font-size: 16px` di mobile (`14px` di desktop), focus ring `0 0 0 3px rgba(15, 118, 110, 0.16)` dengan border `#0F766E`.
   - Tabel: bungkus dengan `overflow-x-auto`, header `thead th` memakai `#E2ECE9` (teks `#0F766E`), baris `tbody` memakai `#F3F7F6` (padding `15px 18px`, hover `#FAFDFC`).
   - Teks panjang (seperti nama file lampiran) wajib memakai `min-w-0 flex-1 truncate` agar tidak menabrak elemen di sebelahnya.

---

## 6. Checklist Keseragaman Sebelum Selesai
- [ ] Background halaman `#CBD5D1`, card utama `#EAF0EE`, sub-card/input `#F3F7F6` (tidak ada card `#FFFFFF`).
- [ ] Navbar desktop terdiri dari 3 kapsul `#0F766E`, menu aktif `#14B8A6`, tombol `Keluar` `#F97316`.
- [ ] Semua angka statistik & jam memakai `Plus Jakarta Sans` / `JetBrains Mono` + `tabular-nums`.
- [ ] Semua ikon kotak statistik memakai inline `<svg>` putih agar pasti muncul.
- [ ] Tidak ada garis aksen tebal di atas/samping card dan tidak ada *color-blocking*.
- [ ] Tampilan responsif di layar HP (`390px`) tanpa *horizontal overflow*.
