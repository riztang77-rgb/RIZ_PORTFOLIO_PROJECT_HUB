# 🕋 Sistem Haji Modern

Aplikasi manajemen travel Haji & Umroh — dibangun dari nol (PHP native + MySQL + Chart.js),
bukan template pasaran. Semua fitur di bawah sudah berfungsi penuh (bukan sekadar tampilan).

## 📦 Isi Folder

```
sistem-haji-modern/
├── database.sql          ← import ke phpMyAdmin
├── setup_admin.php        ← WAJIB dijalankan 1x setelah import database
├── config/
│   ├── database.php       ← ubah kredensial DB di sini
│   └── config.php         ← bootstrap (jangan diubah)
├── includes/              ← header, sidebar, footer, fungsi bantu, auth
├── assets/
│   ├── css/style.css      ← desain modern custom (emerald + gold)
│   ├── js/main.js         ← sidebar toggle, live search, chart
│   └── uploads/dokumen/   ← tempat file dokumen jamaah tersimpan
├── jamaah/                ← CRUD data jamaah
├── keuangan/              ← pemasukan, pengeluaran, invoice, kwitansi
├── laporan/               ← laporan bulanan + export Excel/CSV
├── paket/                 ← CRUD paket haji
├── jadwal/                ← timeline manasik/penerbangan/hotel
├── dokumen/                ← upload & status dokumen jamaah
├── api/search.php         ← endpoint pencarian global (AJAX)
├── dashboard.php
├── login.php / logout.php / index.php
```

## 🚀 Cara Instalasi

1. **Copy folder** `sistem-haji-modern` ke folder web server kamu:
   - XAMPP: `htdocs/sistem-haji-modern`
   - Laragon: `www/sistem-haji-modern`
2. **Import database**: buka phpMyAdmin → New → Import → pilih `database.sql`.
   (File ini otomatis membuat database `sistem_haji_modern` + tabel + data contoh.)
3. **Atur koneksi**: buka `config/database.php`, sesuaikan `DB_USER` / `DB_PASS` jika perlu
   (default: `root` / kosong, standar XAMPP/Laragon).
4. **Jalankan setup_admin.php** SATU KALI lewat browser:
   `http://localhost/sistem-haji-modern/setup_admin.php`
   → ini akan membuat password login yang benar untuk semua akun demo.
   **Setelah berhasil, hapus file `setup_admin.php`** dari server (alasan keamanan).
5. **Login**: buka `http://localhost/sistem-haji-modern/login.php`

### Akun Demo
| Username  | Password | Role      |
|-----------|----------|-----------|
| admin     | haji123  | Admin (akses penuh) |
| finance   | haji123  | Finance (keuangan) |
| staff     | haji123  | Staff (operasional, tanpa akses keuangan) |
| pimpinan  | haji123  | Pimpinan (lihat semua laporan) |

## ✨ Fitur yang Tersedia

- **Dashboard Executive** — total jamaah, pemasukan, piutang, saldo, grafik keuangan 6 bulan,
  grafik jamaah per paket, aktivitas terbaru, countdown keberangkatan.
- **Manajemen Jamaah** — CRUD lengkap, no. pendaftaran otomatis, search & filter (nama/paket/status).
- **Keuangan** — catat pemasukan (auto update status lunas/cicilan), catat pengeluaran, buat invoice,
  cetak invoice & kwitansi (halaman print-ready, bisa "Save as PDF" dari browser).
- **Laporan** — rekap bulanan pemasukan/pengeluaran, laporan per paket, export ke Excel (CSV).
- **Paket Haji** — CRUD paket, kartu visual dengan progress kuota.
- **Jadwal & Keberangkatan** — timeline manasik/penerbangan/hotel/transportasi per paket,
  countdown otomatis di dashboard.
- **Dokumen Jamaah** — upload per jenis dokumen (KTP, KK, Paspor, dll), status otomatis
  "Lengkap"/"Belum Lengkap" berdasarkan dokumen wajib yang sudah diunggah.
- **Notifikasi otomatis** (real-time, dihitung setiap load): jamaah belum lunas, dokumen belum lengkap,
  countdown keberangkatan ≤ 30 hari — muncul di lonceng notifikasi topbar.
- **Role Akses** — admin, finance, staff, pimpinan — menu keuangan otomatis disembunyikan untuk staff.
- **Global Search** — cari jamaah, invoice, transaksi, paket langsung dari topbar (AJAX, tanpa reload).
- **Quick Action** — tombol cepat: Tambah Jamaah, Catat Pembayaran, Tambah Pengeluaran, Buat Invoice.

## 🎨 Desain

Palet warna emerald + gold (identik nuansa Timur Tengah tanpa meniru template tertentu),
font Plus Jakarta Sans, seluruh CSS ditulis manual di `assets/css/style.css` (tanpa Bootstrap).

## 🔧 Kustomisasi Lanjutan

- Nomor otomatis (no. pendaftaran, no. transaksi, dll) diatur di `includes/functions.php` → `generateNomor()`.
- Dokumen wajib bisa diubah di `dokumen/index.php` → variabel `$jenisWajib`.
- Warna tema bisa diubah di `assets/css/style.css` → bagian `:root { ... }`.

Selamat menggunakan! 🕋

## Update fitur: filter, pencarian, dan OTP kontak

Perubahan hanya pada Manajemen Jamaah dan verifikasi kontak:
- Filter status pembayaran benar-benar membatasi hasil (contoh: Belum Bayar hanya menampilkan jamaah berstatus belum_bayar).
- Pencarian nama/no pendaftaran/NIK/HP/Gmail aktif dan hanya menampilkan hasil yang cocok.
- Pagination 10 data per halaman.
- Gmail dan nomor WhatsApp wajib diisi.
- OTP Gmail dikirim melalui SMTP.
- OTP WhatsApp dikirim melalui provider WhatsApp API (contoh konfigurasi Fonnte).
- OTP berlaku 10 menit dan hash OTP disimpan di database.

### Agar OTP benar-benar terkirim

Buka `config/verification.php` dan isi konfigurasi milik perusahaan sendiri.

**Gmail:** gunakan Gmail + App Password, bukan password Gmail biasa.
- host: `smtp.gmail.com`
- port: `587`
- username/from_email: Gmail pengirim
- password: App Password Gmail 16 digit

**WhatsApp:** isi token provider WhatsApp API pada bagian `whatsapp.token`. Contoh endpoint menggunakan Fonnte.

Jangan mengirim password Gmail, App Password, atau token API ke orang lain. Simpan hanya di komputer/server perusahaan.

Setelah database lama sudah ada, jalankan `database_update_verifikasi.sql` sekali. Jika membuat database dari nol, `database.sql` sudah berisi tabel verifikasi.
