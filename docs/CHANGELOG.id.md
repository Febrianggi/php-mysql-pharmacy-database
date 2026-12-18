# Catatan Perubahan

[English](CHANGELOG.md) · **Bahasa Indonesia**

Riwayat perubahan per commit beserta daftar berkas yang berubah di repositori ini (terbaru di atas).

Keterangan status: `A` Ditambahkan · `M` Diubah · `D` Dihapus · `R` Diganti nama

## Daftar Isi

- [2026-12-18: Sajikan foto responsif dan indeks data demo](#2026-12-18-sajikan-foto-responsif-dan-indeks-data-demo)
- [`477ff9f` (2026-12-16): Merapikan lokasi berkas](#477ff9f-2026-12-16-merapikan-lokasi-berkas)
- [`5e8d7bf` (2026-12-14): Menambahkan Lisensi MIT](#5e8d7bf-2026-12-14-menambahkan-lisensi-mit)
- [`1329449` (2026-12-13): Menghapus gaya tautan media sosial yang tidak terpakai](#1329449-2026-12-13-menghapus-gaya-tautan-media-sosial-yang-tidak-terpakai)
- [`792dd11` (2026-12-12): Menjaga stok dan harga pembelian](#792dd11-2026-12-12-menjaga-stok-dan-harga-pembelian)
- [`5514caa` · 2026-12-08 — Beranda di awal, versi bahasa Inggris, demo yang didesain ulang, dan panduan pengguna baru](#5514caa-2026-12-08-beranda-di-awal-versi-bahasa-inggris-demo-yang-didesain-ulang-dan-panduan-pengguna-baru)
- [`7e4a36c` · 2026-12-07 — Menyeragamkan tombol tema gelap, memperbaiki offset sidebar, dan merombak catatan perubahan](#7e4a36c-2026-12-07-menyeragamkan-tombol-tema-gelap-memperbaiki-offset-sidebar-dan-merombak-catatan-perubahan)
- [`7c469fe` · 2026-12-06 — Menambahkan catatan perubahan dwibahasa dan menautkannya dari README](#7c469fe-2026-12-06-menambahkan-catatan-perubahan-dwibahasa-dan-menautkannya-dari-readme)
- [`6a8fa78` · 2026-11-30 — Memperbaiki bug sidebar ponsel dan formulir, merapikan CSS, serta menerjemahkan komentar](#6a8fa78-2026-11-30-memperbaiki-bug-sidebar-ponsel-dan-formulir-merapikan-css-serta-menerjemahkan-komentar)
- [`025b99a` · 2026-11-13 — Memperbarui keterangan kartu pendiri pada demo statis](#025b99a-2026-11-13-memperbarui-keterangan-kartu-pendiri-pada-demo-statis)
- [`0138d4c` · 2026-11-13 — Menambahkan foto pendiri serta memperbarui fitur aplikasi dan dokumentasi](#0138d4c-2026-11-13-menambahkan-foto-pendiri-serta-memperbarui-fitur-aplikasi-dan-dokumentasi)
- [`b21bcff` · 2026-11-11 — Memperbarui README untuk struktur folder app baru dan demo statis](#b21bcff-2026-11-11-memperbarui-readme-untuk-struktur-folder-app-baru-dan-demo-statis)
- [`27a54e6` · 2026-11-11 — Memindahkan aplikasi PHP ke folder app dan menambahkan demo statis GitHub Pages](#27a54e6-2026-11-11-memindahkan-aplikasi-php-ke-folder-app-dan-menambahkan-demo-statis-github-pages)
- [`d2b55c6` · 2026-11-06 — Mengunggah pembaruan README.md dan README.id.md](#d2b55c6-2026-11-06-mengunggah-pembaruan-readmemd-dan-readmeidmd)
- [`68480bd` · 2026-11-06 — Menghapus README.md sebelumnya menjelang pembaruan](#68480bd-2026-11-06-menghapus-readmemd-sebelumnya-menjelang-pembaruan)
- [`4f15cb8` · 2026-11-06 — Menghapus README.id.md sebelumnya menjelang pembaruan](#4f15cb8-2026-11-06-menghapus-readmeidmd-sebelumnya-menjelang-pembaruan)
- [`d0a8c52` · 2026-11-06 — Unggahan awal aplikasi web apotek PHP dan MySQL](#d0a8c52-2026-11-06-unggahan-awal-aplikasi-web-apotek-php-dan-mysql)

## 2026-12-18: Sajikan foto responsif dan indeks data demo

Varian WebP yang lebih kecil mempertahankan rasio asli. JPEG tetap tersedia sebagai cadangan.

### Ringkasan perubahan

- **`index.html`** Dahulukan gambar utama dan perbarui indeks saat data berubah.

<details><summary>Berkas berubah (9)</summary>

- `A` `app/img/founder-fadhli-384.webp` — Sediakan varian WebP selebar 384 piksel.
- `A` `app/img/founder-fadhli.webp` — Sediakan varian WebP selebar 720 piksel.
- `A` `app/img/founder-febri-384.webp` — Sediakan varian WebP selebar 384 piksel.
- `A` `app/img/founder-febri.webp` — Sediakan varian WebP selebar 720 piksel.
- `A` `app/img/founder-grego-384.webp` — Sediakan varian WebP selebar 384 piksel.
- `A` `app/img/founder-grego.webp` — Sediakan varian WebP selebar 720 piksel.
- `M` `index.html` — Dahulukan gambar utama dan perbarui indeks saat data berubah.
- `M` `docs/CHANGELOG.md` — Catat perubahan dan tautkan commit sebelumnya.
- `M` `docs/CHANGELOG.id.md` — Catat perubahan dan tautkan commit sebelumnya.

</details>

## `477ff9f` (2026-12-16): Merapikan lokasi berkas

Menyatukan dokumentasi (`README.id.md`, catatan perubahan, dan PDF panduan pengguna dari `guide/`) ke `docs/` serta menghapus duplikat `favicon.svg` di root dengan mengarahkan `index.html` ke `app/favicon.svg`.

<details><summary>Berkas berubah (10)</summary>

- `M` `README.md` — Memperbarui tautan relatif dan struktur repositori
- `R` `CHANGELOG.id.md` -> `docs/CHANGELOG.id.md` — Dipindahkan dari `CHANGELOG.id.md` ke `docs/CHANGELOG.id.md`
- `M` `docs/CHANGELOG.id.md` — Mengisi hash commit sebelumnya dan mencatat penataan lokasi berkas
- `R` `CHANGELOG.md` -> `docs/CHANGELOG.md` — Dipindahkan dari `CHANGELOG.md` ke `docs/CHANGELOG.md`
- `M` `docs/CHANGELOG.md` — Mengisi hash commit sebelumnya dan mencatat penataan lokasi berkas
- `R` `README.id.md` -> `docs/README.id.md` — Dipindahkan dari `README.id.md` ke `docs/README.id.md`
- `R` `guide/User Guideline (EN).pdf` -> `docs/User Guideline (EN).pdf` — Dipindahkan dari `guide/User Guideline (EN).pdf` ke `docs/User Guideline (EN).pdf`
- `R` `guide/User Guideline.pdf` -> `docs/User Guideline.pdf` — Dipindahkan dari `guide/User Guideline.pdf` ke `docs/User Guideline.pdf`
- `D` `favicon.svg` — Menghapus duplikat yang identik dengan `app/favicon.svg`
- `M` `index.html` — Memperbarui jalur aset/dokumen agar mengikuti lokasi baru

</details>

---

## `5e8d7bf` (2026-12-14): Menambahkan Lisensi MIT

Menambahkan Lisensi MIT untuk kode, sehingga orang lain boleh memakainya ulang asalkan pemberitahuan hak cipta tetap disertakan. Kedua README kini punya bagian Lisensi, yang juga menyebutkan bahwa data, gambar, dan pustaka dari sumber lain tetap mengikuti ketentuan masing-masing.

### Berkas berubah (5)

- `A` `LICENSE` — Teks Lisensi MIT beserta pemegang hak cipta
- `M` `README.md` — Menambahkan bagian License dan mencantumkan `LICENSE` di struktur repositori
- `M` `README.id.md` — Perubahan yang sama dalam bahasa Indonesia
- `M` `CHANGELOG.md` — Mengisi hash commit sebelumnya dan menambahkan entri ini
- `M` `CHANGELOG.id.md` — Perubahan yang sama dalam bahasa Indonesia

---

## `1329449` (2026-12-13): Menghapus gaya tautan media sosial yang tidak terpakai

Ikon media sosial sudah dihapus dari halaman pada `5514caa`, tetapi gaya `.social-links` masih tertinggal di stylesheet. Audit kode tidak terpakai menghapusnya; tampilan halaman tidak berubah.

### Berkas berubah (3)

- `M` `CHANGELOG.id.md` — Mencatat pembersihan ini dan hash commit sebelumnya.
- `M` `CHANGELOG.md` — Mencatat pembersihan ini dan hash commit sebelumnya (bahasa Inggris).
- `M` `app/style.css` — Menghapus aturan .social-links yang tidak dipakai.

## `792dd11` (2026-12-12): Menjaga stok dan harga pembelian

Perubahan dan pembatalan transaksi kini menyesuaikan stok sesuai jumlah yang terlibat. Aplikasi mempertahankan harga pembelian dan menolak penghapusan akun atau obat yang masih terhubung dengan transaksi.

### Ringkasan perubahan

- **Stok (`index.html`)** diperiksa sebelum kedua persediaan berubah. Pembatalan mengembalikan jumlah terakhir.
- **Data awal demo (`index.html`)** menyimpan harga katalog awal pada setiap transaksi contoh, sehingga tabel demo tetap menampilkan total yang sama, bukan **Tidak diketahui**.
- **Riwayat pembelian (`app/db_connect.php`, `app/process_purchase.php`)** menyimpan harga dari baris obat yang dikunci. Migrasi mempertahankan nilai kosong pada transaksi lama.
- **Penghapusan (`app/delete.php`, `app/delete_customer.php`)** menjaga transaksi terkait beserta stoknya.

<details><summary>Berkas berubah (11)</summary>

- `M` `CHANGELOG.id.md` — Mencatat perubahan dan hash sebelumnya dalam bahasa Indonesia.
- `M` `CHANGELOG.md` — Mencatat perubahan dan hash sebelumnya dalam bahasa Inggris.
- `M` `README.id.md` — Menjelaskan aturan stok dan migrasi harga dalam bahasa Indonesia.
- `M` `README.md` — Menjelaskan aturan stok dan migrasi harga dalam bahasa Inggris.
- `M` `app/database.sql` — Menambah harga satuan yang boleh kosong pada tabel transaksi baru.
- `M` `app/db_connect.php` — Membuat atau memigrasikan tabel tanpa mengisi ulang harga lama.
- `M` `app/delete.php` — Menolak penghapusan obat yang masih terkait dengan transaksi.
- `M` `app/delete_customer.php` — Menjaga akun yang memiliki transaksi serta riwayatnya.
- `M` `app/index.php` — Menampilkan harga tersimpan, total dan pemberitahuan saat penghapusan ditolak.
- `M` `app/process_purchase.php` — Mencatat harga saat baris dikunci dan mengirim total pembelian.
- `M` `index.html` — Memperbaiki perubahan stok dan tampilan harga historis atau tidak diketahui dalam dua bahasa.

</details>

## `5514caa` (2026-12-08): Beranda di awal, versi bahasa Inggris, demo yang didesain ulang, dan panduan pengguna baru

Demo browser kini dibuka di beranda dan masuk ke database obat lewat form masuk, berjalan dalam bahasa Indonesia atau Inggris, memakai stylesheet baru yang memperbaiki halaman yang melebar melewati layar, dan dilengkapi panduan pengguna baru dalam dua bahasa. Aplikasi PHP mendapat favicon, kursor, dan tautan yang dirapikan.

### Ringkasan perubahan

- **Beranda di awal (`index.html`):** pengunjung masuk ke beranda (hero, tiga fitur, tim pendiri, kontak, jam operasional). **Buka database obat** dan **Masuk** menuju form masuk (dengan **Kembali ke beranda**); setelah masuk, database langsung terbuka di tabel obat, dan **Keluar** kembali ke beranda. Sesi yang dipulihkan tetap dibuka di beranda.
- **Bahasa Inggris (`index.html`):** pengalih **ID / EN** di bar demo menerjemahkan semua label, pesan, judul kolom, form, modal, dan notifikasi, serta menampilkan nilai data berbahasa Indonesia (jenis, keterangan resep, kategori) dalam bahasa Inggris. Pilihan diingat; kunjungan pertama mengikuti bahasa browser.
- **Tata letak dan sistem visual (`index.html`):** demo selebar 1810px pada jendela 1440px dan 505px pada ponsel 390px; stylesheet ditulis ulang (Figtree, olive di atas permukaan putih kertas, amber khusus lencana stok **Menipis** dan **Habis**, kolom angka rata kanan, thumbnail 64px, laci sidebar dengan latar di layar sempit). Kontrol tema dan bahasa pindah ke bar demo agar berlaku di semua tampilan.
- **Interaksi (`index.html`):** tabel tersaring saat mengetik dan menampilkan jumlah baris; Esc menutup modal dan mengembalikan fokus; kolom pertama difokuskan saat modal terbuka; entri sidebar dan Edit/Hapus menjadi tautan dan tombol sungguhan; modal memakai role dialog.
- **Konten jujur (`index.html`, `app/index.php`):** ikon media sosial yang menaut ke `#` dan nomor telepon karangan di demo dihapus; teks pembayaran demo menyebut bahwa ini simulasi; **Discover More** menjadi **Lihat tim pendiri** di aplikasi PHP.
- **Panduan pengguna (`guide/User Guideline.pdf`, `guide/User Guideline (EN).pdf`):** panduan Canva menjelaskan alur lama; kini diganti panduan 13 halaman dengan tangkapan layar demo yang baru (beranda, masuk dan daftar, pencarian dan pembelian pelanggan, tabel dan form admin, bahasa, mode gelap, tampilan ponsel) serta catatan perbedaan dengan versi PHP, dalam bahasa Indonesia dan Inggris. Berkas lama tetap ada di riwayat git.
- **Aplikasi PHP (`app/*.php`, `app/style.css`, `app/favicon.svg`):** favicon di setiap halaman dan kursor kapsul. Desain ulang penuh halaman PHP belum termasuk karena tidak bisa diuji tanpa MySQL.
- **Dokumen (`README.md`, `README.id.md`):** menjelaskan beranda, pengalih bahasa, pencarian langsung, dan menautkan kedua panduan.

<details><summary>Berkas berubah (17)</summary>

- `M` `CHANGELOG.md` — Mengisi hash commit sebelumnya dan menambahkan entri ini
- `M` `CHANGELOG.id.md` — Mengisi hash commit sebelumnya dan menambahkan entri ini (bahasa Indonesia)
- `M` `README.id.md` — Beranda, pengalih bahasa, pencarian langsung, tautan panduan
- `M` `README.md` — Beranda, pengalih bahasa, pencarian langsung, tautan panduan
- `M` `app/add.php` — Tautan favicon
- `M` `app/edit.php` — Tautan favicon
- `M` `app/edit_customer.php` — Tautan favicon
- `M` `app/edit_transaction.php` — Tautan favicon
- `A` `app/favicon.svg` — Favicon kapsul untuk aplikasi PHP
- `M` `app/index.php` — Tautan favicon, tautan media sosial mati dihapus, teks tombol hero lebih jelas
- `M` `app/login.php` — Tautan favicon
- `M` `app/signup.php` — Tautan favicon
- `M` `app/style.css` — Variabel kursor kapsul; aturan pointer memakainya
- `A` `favicon.svg` — Favicon kapsul untuk demo
- `A` `guide/User Guideline (EN).pdf` — Panduan pengguna bahasa Inggris dengan tangkapan layar demo
- `M` `guide/User Guideline.pdf` — Panduan pengguna bahasa Indonesia dibuat ulang untuk alur demo yang baru
- `M` `index.html` — Beranda di awal, pengalih ID/EN, stylesheet baru, perbaikan overflow, pencarian langsung, lencana stok, perbaikan keyboard dan modal, kontak dan teks pembayaran jujur

</details>

---

## `7e4a36c` (2026-12-07): Menyeragamkan tombol tema gelap, memperbaiki offset sidebar, dan merombak catatan perubahan

Mengganti tombol mode gelap Font Awesome yang lama dengan tombol `.theme-btn` bundar beranimasi bulan/matahari di aplikasi PHP maupun demo statis, memperbaiki posisi vertikal `.sidebar` terhadap header lengket di demo statis, serta merombak kedua catatan perubahan.

### Ringkasan perubahan

- **Tombol tema bundar beranimasi (`app/index.php`, `app/style.css`, `index.html`):** Mengganti `.theme-toggle` dan ikon `<i class="fas fa-moon">` dengan `.theme-btn` bundar 40×40 berisi SVG `.icon-moon` dan `.icon-sun` inline, status `aria-pressed`, efek riak cincin (`theme-ripple`), dan dukungan `prefers-reduced-motion`.
- **Penyelarasan offset sidebar (`index.html`):** Menambahkan fungsi `syncSbTop()` pada saat mulai sesi, `scroll`, dan `resize` agar `top` milik `.sidebar` selalu sejajar dengan tepi bawah `<header>` yang lengket.
- **Perombakan catatan perubahan (`CHANGELOG.md`, `CHANGELOG.id.md`):** Mengisi commit `7c469fe`, menambahkan daftar isi `## Daftar Isi` / `## Contents` yang dapat diklik, ringkasan naratif, poin `### Ringkasan perubahan`, serta keterangan pada setiap berkas.

### Berkas berubah (5)

- `M` `CHANGELOG.id.md` — Menulis ulang catatan perubahan bahasa Indonesia dengan daftar isi, pengisian `7c469fe`, ringkasan naratif, dan penjelasan berkas
- `M` `CHANGELOG.md` — Menulis ulang catatan perubahan bahasa Inggris dengan daftar isi, pengisian `7c469fe`, ringkasan naratif, dan penjelasan berkas
- `M` `app/index.php` — Mengganti markup dan handler JS tombol tema Font Awesome menjadi `.theme-btn` SVG bundar dengan `aria-pressed`
- `M` `app/style.css` — Mengganti gaya `.theme-toggle` dengan `.theme-btn`, `.theme-icons`, animasi riak, dan aturan `prefers-reduced-motion`
- `M` `index.html` — Menyelaraskan markup/gaya/JS `.theme-btn` dan menambahkan `syncSbTop()` agar `.sidebar` sejajar di bawah header lengket

## `7c469fe` (2026-12-06): Menambahkan catatan perubahan dwibahasa dan menautkannya dari README

Menambahkan catatan perubahan awal per commit dalam bahasa Inggris dan Indonesia serta menautkannya dari bagian struktur proyek pada kedua README.

### Ringkasan perubahan

- **Catatan perubahan awal (`CHANGELOG.md`, `CHANGELOG.id.md`):** Membuat catatan perubahan dwibahasa yang merangkum riwayat commit dari `d0a8c52` hingga `6a8fa78`.
- **Navigasi di README (`README.md`, `README.id.md`):** Mencantumkan `CHANGELOG.md` dan `CHANGELOG.id.md` pada struktur direktori serta menambahkan tautan di bawahnya.

### Berkas berubah (4)

- `A` `CHANGELOG.id.md` — Menambahkan catatan perubahan awal per commit dalam bahasa Indonesia
- `A` `CHANGELOG.md` — Menambahkan catatan perubahan awal per commit dalam bahasa Inggris
- `M` `README.id.md` — Mencantumkan dan menautkan `CHANGELOG.id.md` pada README bahasa Indonesia
- `M` `README.md` — Mencantumkan dan menautkan `CHANGELOG.md` pada README bahasa Inggris

## `6a8fa78` (2026-11-30): Memperbaiki bug sidebar ponsel dan formulir, merapikan CSS, serta menerjemahkan komentar

Memperbaiki perilaku sidebar pada layar ponsel dan sejumlah bug validasi formulir di seluruh aplikasi PHP, menghapus aturan CSS tak terpakai di `app/style.css` dan `index.html`, menerjemahkan komentar internal ke bahasa Inggris, serta menyelaraskan perbaikan tersebut ke demo statis.

### Ringkasan perubahan

- **Sidebar dan navigasi ponsel (`app/index.php`, `app/style.css`, `index.html`):** Memperbaiki logika klik tautan navigasi di ponsel agar memakai kelas `.collapsed`/`.expanded` alih-alih kelas usang `.open`/`.shifted`, dan menghapus aturan media query lama.
- **Validasi formulir dan pembaruan DOM aman (`app/add.php`, `app/edit.php`, `app/edit_customer.php`, `app/edit_transaction.php`, `app/index.php`):** Menambahkan batas `min="0"` pada stok/harga, menyertakan `keterangan` dalam validasi klien, memakai `createTextNode` untuk pesan duplikat kode obat, mengosongkan kolom saat obat tidak ditemukan, dan menetapkan `<html lang="id">`.
- **Pembersihan CSS dan komentar Inggris (`app/*.php`, `app/style.css`, `index.html`):** Menghapus `--content-margin`, `.founder-title`, aturan `header img`, serta aturan tabel duplikat di media query, lalu menerjemahkan komentar internal PHP/CSS/JS ke bahasa Inggris.

<details>
<summary>Berkas berubah (18)</summary>

- `M` `app/add.php` — Menambahkan batas `min="0"`, validasi wajib `keterangan`, pesan galat aman via `createTextNode`, `<html lang="id">`, dan komentar Inggris
- `M` `app/db_connect.php` — Menerjemahkan komentar helper dan skema basis data ke bahasa Inggris
- `M` `app/delete.php` — Menerjemahkan komentar internal dan pemeriksaan akses ke bahasa Inggris
- `M` `app/delete_customer.php` — Menerjemahkan komentar penghapusan pengguna ke bahasa Inggris
- `M` `app/delete_transaction.php` — Menerjemahkan komentar penghapusan transaksi ke bahasa Inggris
- `M` `app/edit.php` — Merapikan gaya formulir, menetapkan `<html lang="id">`, dan menerjemahkan komentar ke bahasa Inggris
- `M` `app/edit_customer.php` — Menghapus aturan CSS `textarea`/`select`/`number` tak terpakai, menetapkan `<html lang="id">`, dan menerjemahkan komentar
- `M` `app/edit_transaction.php` — Menghapus aturan CSS `textarea`/`select` tak terpakai, menetapkan `<html lang="id">`, dan menerjemahkan komentar
- `M` `app/get_medicine.php` — Menerjemahkan komentar pencarian AJAX obat ke bahasa Inggris
- `M` `app/index.php` — Memperbaiki perilaku tutup sidebar ponsel, mengosongkan input saat obat tidak ditemukan, memakai `KATEGORI_OPTIONS`, dan menerjemahkan komentar
- `M` `app/insert.php` — Menerjemahkan komentar handler penambahan obat ke bahasa Inggris
- `M` `app/login.php` — Memperbarui `<html lang="id">` dan menerjemahkan komentar login ke bahasa Inggris
- `M` `app/logout.php` — Menerjemahkan komentar penghapusan sesi ke bahasa Inggris
- `M` `app/process_purchase.php` — Menerjemahkan komentar pemrosesan pembelian ke bahasa Inggris
- `M` `app/signup.php` — Menghapus baris kosong berlebih pada halaman pendaftaran
- `M` `app/style.css` — Menghapus `--content-margin`, `.founder-title`, `.sidebar.open`, dan aturan tabel duplikat serta menerjemahkan komentar CSS
- `M` `app/update.php` — Menerjemahkan komentar pembaruan data obat ke bahasa Inggris
- `M` `index.html` — Menyelaraskan pembersihan CSS, perbaikan sidebar, perbaikan formulir, dan komentar Inggris pada demo statis

</details>

## `025b99a` (2026-11-13): Memperbarui keterangan kartu pendiri pada demo statis

Menghapus baris subjudul peran (`.founder-title`) dari ketiga kartu pendiri di `index.html` agar tampilan demo statis konsisten dengan aplikasi PHP.

### Berkas berubah (1)

- `M` `index.html` — Menghapus baris subjudul peran dari ketiga kartu pendiri

## `0138d4c` (2026-11-13): Menambahkan foto pendiri serta memperbarui fitur aplikasi dan dokumentasi

Mengganti avatar placeholder pada bagian "Our Founders" dengan foto potret asli (`app/img/founder-*.jpg`), menyesuaikan rasio aspek gambar kartu pendiri, dan memperbarui catatan gambar di kedua README.

### Ringkasan perubahan

- **Foto profil pendiri (`app/img/founder-*.jpg`, `app/index.php`, `index.html`):** Menambahkan foto potret ketiga anggota tim serta memperbarui kartu pendiri dengan elemen `<img>` *lazy-loading* dan nama masing-masing.
- **Pembingkaian gambar dan dokumentasi (`app/style.css`, `index.html`, `README.md`, `README.id.md`):** Mengatur `.founder-image` ke `aspect-ratio: 4 / 3` dengan `object-fit: contain` serta memperbarui catatan teknis pada kedua README agar merujuk ke `app/img/`.

### Berkas berubah (8)

- `M` `README.id.md` — Memperbarui dokumentasi foto kartu pendiri agar merujuk ke `app/img/`
- `M` `README.md` — Memperbarui dokumentasi foto kartu pendiri agar merujuk ke `app/img/`
- `A` `app/img/founder-fadhli.jpg` — Menambahkan foto profil Muhamad Fadhli Alfarizi
- `A` `app/img/founder-febri.jpg` — Menambahkan foto profil Febrianggi Caesar Immanuel
- `A` `app/img/founder-grego.jpg` — Menambahkan foto profil Gregorius Adiyatma Pradana
- `M` `app/index.php` — Mengganti placeholder SVG dengan elemen `<img>` foto pendiri beserta namanya
- `M` `app/style.css` — Menyesuaikan ukuran `.founder-image` ke rasio `4 / 3` dengan `object-fit: contain`
- `M` `index.html` — Menyelaraskan foto pendiri, nama, dan aturan CSS `.founder-image` pada demo statis

## `b21bcff` (2026-11-11): Memperbarui README untuk struktur folder app baru dan demo statis

Memperbarui kedua README dwibahasa untuk mendokumentasikan demo statis GitHub Pages, akun demo, penyimpanan `localStorage`, serta susunan direktori `app/`, `data/`, dan `guide/`.

### Ringkasan perubahan

- **Panduan demo langsung (`README.md`, `README.id.md`):** Menambahkan URL GitHub Pages, kredensial akun `demo` dan `admin`, serta penjelasan penyimpanan status di `localStorage` browser.
- **Struktur folder terbaru (`README.md`, `README.id.md`):** Memperbarui pohon berkas dan panduan instalasi XAMPP mengikuti pemindahan berkas PHP/SQL ke `app/`.

### Berkas berubah (2)

- `M` `README.id.md` — Mendokumentasikan demo statis, akun demo, dan tata letak `app/`/`data/`/`guide/` dalam bahasa Indonesia
- `M` `README.md` — Mendokumentasikan demo statis, akun demo, dan tata letak `app/`/`data/`/`guide/` dalam bahasa Inggris

## `27a54e6` (2026-11-11): Memindahkan aplikasi PHP ke folder app dan menambahkan demo statis GitHub Pages

Menata ulang struktur repositori dengan memindahkan aplikasi PHP dan MySQL ke `app/` serta berkas pendukung ke `data/` dan `guide/`, sekaligus menambahkan demo statis mandiri di direktori akar untuk GitHub Pages.

### Ringkasan perubahan

- **Penataan direktori (`app/`, `data/`, `guide/`):** Memindahkan seluruh 19 berkas sumber PHP, SQL, dan CSS ke `app/`, berkas Excel normalisasi ke `data/`, dan panduan pengguna PDF ke `guide/`.
- **Demo statis GitHub Pages (`index.html`, `.nojekyll`):** Menambahkan `.nojekyll` dan membangun `index.html` sebagai simulasi antarmuka apotek GFF Farma berbasis `localStorage` di sisi klien.

<details>
<summary>Berkas berubah (23)</summary>

- `A` `.nojekyll` — Menambahkan berkas penanda untuk menonaktifkan pemrosesan Jekyll di GitHub Pages
- `R` `add.php` -> `app/add.php` — Memindahkan halaman tambah obat ke folder `app/`
- `R` `check_medicine_code.php` -> `app/check_medicine_code.php` — Memindahkan endpoint AJAX cek kode obat ke folder `app/`
- `R` `database.sql` -> `app/database.sql` — Memindahkan skema SQL dan data contoh ke folder `app/`
- `R` `db_connect.php` -> `app/db_connect.php` — Memindahkan berkas koneksi basis data dan fungsi bantu ke folder `app/`
- `R` `delete.php` -> `app/delete.php` — Memindahkan handler hapus obat ke folder `app/`
- `R` `delete_customer.php` -> `app/delete_customer.php` — Memindahkan handler hapus pengguna ke folder `app/`
- `R` `delete_transaction.php` -> `app/delete_transaction.php` — Memindahkan handler hapus transaksi ke folder `app/`
- `R` `edit.php` -> `app/edit.php` — Memindahkan halaman edit obat ke folder `app/`
- `R` `edit_customer.php` -> `app/edit_customer.php` — Memindahkan halaman edit pengguna ke folder `app/`
- `R` `edit_transaction.php` -> `app/edit_transaction.php` — Memindahkan halaman edit transaksi ke folder `app/`
- `R` `get_medicine.php` -> `app/get_medicine.php` — Memindahkan endpoint AJAX ambil data obat ke folder `app/`
- `R` `index.php` -> `app/index.php` — Memindahkan halaman dasbor utama ke folder `app/`
- `R` `insert.php` -> `app/insert.php` — Memindahkan handler simpan obat baru ke folder `app/`
- `R` `login.php` -> `app/login.php` — Memindahkan halaman masuk ke folder `app/`
- `R` `logout.php` -> `app/logout.php` — Memindahkan handler keluar sesi ke folder `app/`
- `R` `process_purchase.php` -> `app/process_purchase.php` — Memindahkan handler transaksi pembelian ke folder `app/`
- `R` `signup.php` -> `app/signup.php` — Memindahkan halaman pendaftaran pelanggan ke folder `app/`
- `R` `style.css` -> `app/style.css` — Memindahkan lembar gaya utama ke folder `app/`
- `R` `update.php` -> `app/update.php` — Memindahkan handler pembaruan obat ke folder `app/`
- `R` `Data & Norm data.xlsx` -> `data/Data & Norm data.xlsx` — Memindahkan buku kerja normalisasi data ke folder `data/`
- `R` `User Guideline.pdf` -> `guide/User Guideline.pdf` — Memindahkan panduan pengguna PDF ke folder `guide/`
- `A` `index.html` — Menambahkan demo statis mandiri berbasis browser untuk GitHub Pages

</details>

## `d2b55c6` (2026-11-06): Mengunggah pembaruan README.md dan README.id.md

Mengunggah ulang dokumentasi `README.md` dan `README.id.md` yang telah ditulis ulang untuk menjelaskan skema, fitur, langkah pemasangan, dan keamanan aplikasi GFF Farma.

### Berkas berubah (2)

- `A` `README.id.md` — Mengunggah dokumentasi README bahasa Indonesia versi terbaru
- `A` `README.md` — Mengunggah dokumentasi README bahasa Inggris versi terbaru

## `68480bd` (2026-11-06): Menghapus README.md sebelumnya menjelang pembaruan

Menghapus berkas `README.md` versi sebelumnya sebelum mengunggah dokumentasi dwibahasa yang diperbarui.

### Berkas berubah (1)

- `D` `README.md` — Menghapus berkas README bahasa Inggris versi awal

## `4f15cb8` (2026-11-06): Menghapus README.id.md sebelumnya menjelang pembaruan

Menghapus berkas `README.id.md` versi sebelumnya sebelum mengunggah dokumentasi dwibahasa yang diperbarui.

### Berkas berubah (1)

- `D` `README.id.md` — Menghapus berkas README bahasa Indonesia versi awal

## `d0a8c52` (2026-11-06): Unggahan awal aplikasi web apotek PHP dan MySQL

Mengunggah aplikasi web manajemen inventaris obat, akun pelanggan, dan transaksi apotek GFF Farma berbasis PHP dan MySQL beserta modul autentikasi, helper AJAX, skema SQL, data Excel normalisasi, panduan PDF, dan kedua README awal.

### Ringkasan perubahan

- **Aplikasi inti PHP (`index.php`, `db_connect.php`, `style.css`, modul CRUD dan autentikasi):** Menambahkan inisialisasi tabel otomatis (`users`, `obat`, `transactions`), autentikasi `password_hash`, pencarian dan filter obat, validasi stok pembelian, serta halaman pengelolaan admin.
- **Basis data, data, dan dokumentasi (`database.sql`, `Data & Norm data.xlsx`, `User Guideline.pdf`, `README*.md`):** Menyertakan data awal SQL, buku kerja normalisasi UNF hingga 3NF, panduan pengguna PDF, serta README awal dwibahasa.

<details>
<summary>Berkas berubah (23)</summary>

- `A` `Data & Norm data.xlsx` — Menambahkan dataset Excel dan tahapan normalisasi basis data UNF sampai 3NF
- `A` `README.id.md` — Menambahkan README awal proyek dalam bahasa Indonesia
- `A` `README.md` — Menambahkan README awal proyek dalam bahasa Inggris
- `A` `User Guideline.pdf` — Menambahkan buku panduan pengguna aplikasi apotek dalam format PDF
- `A` `add.php` — Menambahkan formulir admin untuk menambah data obat baru
- `A` `check_medicine_code.php` — Menambahkan endpoint AJAX untuk memeriksa duplikasi kode obat
- `A` `database.sql` — Menambahkan skema MySQL dan 12 contoh data obat
- `A` `db_connect.php` — Menambahkan koneksi MySQL, pembuatan tabel/admin otomatis, dan fungsi bantu
- `A` `delete.php` — Menambahkan handler admin untuk menghapus data obat
- `A` `delete_customer.php` — Menambahkan handler admin untuk menghapus akun pelanggan/pengguna
- `A` `delete_transaction.php` — Menambahkan handler admin untuk menghapus transaksi dan mengembalikan stok
- `A` `edit.php` — Menambahkan formulir admin untuk mengubah data obat
- `A` `edit_customer.php` — Menambahkan formulir admin untuk mengubah data dan peran pengguna
- `A` `edit_transaction.php` — Menambahkan formulir admin untuk mengubah jumlah transaksi beserta pengecekan stok
- `A` `get_medicine.php` — Menambahkan endpoint AJAX untuk mengambil nama dan harga obat berdasarkan kode
- `A` `index.php` — Menambahkan dasbor utama apotek berisi tabel obat, transaksi, dan pengguna
- `A` `insert.php` — Menambahkan handler POST untuk menyimpan data obat baru
- `A` `login.php` — Menambahkan halaman masuk pengguna dan inisialisasi sesi
- `A` `logout.php` — Menambahkan handler keluar dan penghapusan sesi
- `A` `process_purchase.php` — Menambahkan handler pembelian yang mencatat transaksi dan mengurangi stok
- `A` `signup.php` — Menambahkan halaman pendaftaran akun pelanggan baru
- `A` `style.css` — Menambahkan lembar gaya aplikasi lengkap dengan variabel tema terang dan gelap
- `A` `update.php` — Menambahkan handler POST untuk memperbarui data obat

</details>
