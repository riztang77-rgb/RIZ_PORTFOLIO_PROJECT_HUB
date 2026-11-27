# RIZ/LAB — Portfolio Project Hub

## Apa yang saya ubah

Versi ini **bukan salinan desain CV lama**. Saya membuat sebuah **Project Hub** baru sebagai pintu masuk portfolio.

Tujuannya:
- portfolio utama tidak bercampur dengan kode aplikasi;
- setiap project punya folder sendiri;
- project PHP/MySQL tetap bisa dipakai di Laragon;
- gambar/thumbnail bisa kamu ganti sendiri;
- project bisa ditambah tanpa mengubah struktur project lain.

## Struktur folder

```text
RIZ_PORTFOLIO/
├── index.html                 # halaman utama portfolio/project hub
├── README.md                  # dokumentasi
├── assets/
│   ├── css/
│   │   └── style.css          # tampilan hub utama
│   └── js/
│       └── app.js             # data project + filter
└── projects/
    ├── Ecommer/
    ├── RIZZ_STORE_ECOMMERCE_FORMAL/
    ├── RIZZ_STORE_ECOMMERCE_MODERN/
    ├── RumahMedis/
    ├── sistem_haji_modern/
    ├── Web_Acara/
    ├── Web_CV/
    ├── Web_Donasi/
    ├── Web_Kelas/
    ├── Web_Kesehatan/
    ├── Web_Komunitas/
    ├── Web_Restaurant/
    ├── Web_Trevel/
    ├── cv-online/
    └── web_cv_kece/
```

## Fungsi bagian-bagiannya

### `index.html`
Ini **bukan aplikasi toko/rumah sakit/haji**. Ini halaman portfolio yang menampilkan semua project dan mengarahkan pengunjung ke project masing-masing.

### `assets/css/style.css`
CSS khusus untuk tampilan Portfolio Hub: navbar, hero, kartu project, filter, stack, struktur folder, dan footer.

### `assets/js/app.js`
Menyimpan daftar project dalam JavaScript dan membuat filter:
- Semua
- System
- Commerce
- Website
- Portfolio

Kalau menambah project baru, tambahkan satu object ke array `projects`.

### `projects/`
Ini bagian paling penting. Setiap aplikasi dipisahkan.

Contoh:
```text
projects/
└── sistem_haji_modern/
    ├── index.php
    ├── login.php
    ├── dashboard.php
    ├── database.sql
    └── ...
```

Jadi ketika kamu memperbaiki Sistem Haji, file RIZZ STORE atau Rumah Medis tidak ikut tercampur.

## Gambar / Screenshot

Screenshot full-page dari project sudah dimasukkan ke:
```text
assets/images/projects/
├── rizz-store.png
├── web-sehat.png
├── pelita-donasi.png
├── wanderly-travel.png
├── rasanusa-resto.png
├── nexora-event.png
├── komunitas-nusantara.png
├── web-kelas.png
├── tugu-ireng-shop.png
├── kopi-kenangan-senja.png
└── ai-chat-workspace.png
```

Cara ganti gambar:
1. Taruh file gambar baru di `assets/images/projects/`.
2. Buka `assets/js/app.js`.
3. Cari project yang mau diganti, lalu ubah nilai `img:` menjadi nama file baru, misal:
   ```js
   img: "assets/images/projects/nama-baru.png"
   ```

Cara ganti judul/deskripsi/link:
1. Buka `assets/js/app.js`.
2. Edit object project di dalam array `projects`.
3. Simpan file, refresh browser.

## Catatan menjalankan

### Hanya melihat Portfolio Hub
Buka:
```text
RIZ_PORTFOLIO/index.html
```
atau gunakan VS Code Live Server.

### Menjalankan project PHP/MySQL
Project seperti `sistem_haji_modern`, `rumahmedis`, dan `Ecommer` tetap dijalankan melalui Laragon/PHP, bukan sekadar membuka file HTML.

## Penting

Saya mempertahankan kode project yang kamu kirim dan memisahkannya ke dalam folder `projects/`. Saya juga mengeluarkan folder `.git` dari paket baru agar ZIP lebih bersih dan tidak membawa riwayat repository.

Deskripsi pada kartu adalah ringkasan fungsi berdasarkan struktur/nama file project yang tersedia, bukan klaim bahwa semua fitur sudah sempurna.
