# Catatan Perubahan

[English](CHANGELOG.md) · **Bahasa Indonesia**

Riwayat perubahan per commit beserta daftar berkas yang berubah di repositori ini (terbaru di atas).

Keterangan status: `A` Ditambahkan · `M` Diubah · `D` Dihapus · `R` Diganti nama

## `6a8fa78` · 2026-11-30 — Memperbaiki bug sidebar ponsel dan formulir, menghapus CSS tak terpakai, dan menerjemahkan komentar internal

- **Ringkasan:** Memperbaiki perilaku sidebar ponsel dan bug formulir di seluruh halaman PHP (`app/*.php`), menghapus aturan CSS tak terpakai di `app/style.css`, menerjemahkan komentar kode ke bahasa Inggris, serta menyelaraskan perbaikan pada demo statis `index.html`.
- **Berkas berubah (18):**
  - `M` `app/add.php`
  - `M` `app/db_connect.php`
  - `M` `app/delete.php`
  - `M` `app/delete_customer.php`
  - `M` `app/delete_transaction.php`
  - `M` `app/edit.php`
  - `M` `app/edit_customer.php`
  - `M` `app/edit_transaction.php`
  - `M` `app/get_medicine.php`
  - `M` `app/index.php`
  - `M` `app/insert.php`
  - `M` `app/login.php`
  - `M` `app/logout.php`
  - `M` `app/process_purchase.php`
  - `M` `app/signup.php`
  - `M` `app/style.css`
  - `M` `app/update.php`
  - `M` `index.html`

## `025b99a` · 2026-11-13 — Memperbarui keterangan kartu pendiri pada demo statis

- **Ringkasan:** Menghapus baris subjudul peran pada kartu pendiri di `index.html`.
- **Berkas berubah (1):**
  - `M` `index.html`

## `0138d4c` · 2026-11-13 — Menambahkan foto pendiri serta memperbarui fitur aplikasi dan dokumentasi

- **Ringkasan:** Menambahkan foto profil pendiri (`app/img/founder-*.jpg`), memperbarui `app/index.php`, `app/style.css`, dan `index.html`, serta memperbarui catatan gambar di `README.md` dan `README.id.md`.
- **Berkas berubah (8):**
  - `M` `README.id.md`
  - `M` `README.md`
  - `A` `app/img/founder-fadhli.jpg`
  - `A` `app/img/founder-febri.jpg`
  - `A` `app/img/founder-grego.jpg`
  - `M` `app/index.php`
  - `M` `app/style.css`
  - `M` `index.html`

## `b21bcff` · 2026-11-11 — Memperbarui README mengikuti struktur folder app/ dan demo statis

- **Ringkasan:** Memperbarui `README.md` dan `README.id.md` agar sesuai dengan susunan folder `app/`, `data/`, dan `guide/` serta mendokumentasikan demo statis browser.
- **Berkas berubah (2):**
  - `M` `README.id.md`
  - `M` `README.md`

## `27a54e6` · 2026-11-11 — Memindahkan aplikasi PHP ke app/ dan menambahkan demo statis GitHub Pages

- **Ringkasan:** Memindahkan berkas sumber PHP/SQL/CSS ke `app/`, memindahkan `Data & Norm data.xlsx` ke `data/` dan `User Guideline.pdf` ke `guide/`, serta menambahkan `.nojekyll` dan `index.html` untuk GitHub Pages.
<details>
<summary>Berkas berubah (23)</summary>

- `A` `.nojekyll`
- `R` `add.php` -> `app/add.php`
- `R` `check_medicine_code.php` -> `app/check_medicine_code.php`
- `R` `database.sql` -> `app/database.sql`
- `R` `db_connect.php` -> `app/db_connect.php`
- `R` `delete.php` -> `app/delete.php`
- `R` `delete_customer.php` -> `app/delete_customer.php`
- `R` `delete_transaction.php` -> `app/delete_transaction.php`
- `R` `edit.php` -> `app/edit.php`
- `R` `edit_customer.php` -> `app/edit_customer.php`
- `R` `edit_transaction.php` -> `app/edit_transaction.php`
- `R` `get_medicine.php` -> `app/get_medicine.php`
- `R` `index.php` -> `app/index.php`
- `R` `insert.php` -> `app/insert.php`
- `R` `login.php` -> `app/login.php`
- `R` `logout.php` -> `app/logout.php`
- `R` `process_purchase.php` -> `app/process_purchase.php`
- `R` `signup.php` -> `app/signup.php`
- `R` `style.css` -> `app/style.css`
- `R` `update.php` -> `app/update.php`
- `R` `Data & Norm data.xlsx` -> `data/Data & Norm data.xlsx`
- `R` `User Guideline.pdf` -> `guide/User Guideline.pdf`
- `A` `index.html`

</details>

## `d2b55c6` · 2026-11-06 — Mengunggah pembaruan README.md dan README.id.md

- **Ringkasan:** Mengunggah dokumentasi `README.md` dan `README.id.md` versi terbaru.
- **Berkas berubah (2):**
  - `A` `README.id.md`
  - `A` `README.md`

## `68480bd` · 2026-11-06 — Menghapus README.md sebelumnya menjelang pembaruan

- **Ringkasan:** Menghapus `README.md` sebelum mengunggah dokumentasi terbaru.
- **Berkas berubah (1):**
  - `D` `README.md`

## `4f15cb8` · 2026-11-06 — Menghapus README.id.md sebelumnya menjelang pembaruan

- **Ringkasan:** Menghapus `README.id.md` sebelum mengunggah dokumentasi terbaru.
- **Berkas berubah (1):**
  - `D` `README.id.md`

## `d0a8c52` · 2026-11-06 — Unggahan awal aplikasi web database apotek PHP & MySQL

- **Ringkasan:** Mengunggah seluruh modul PHP (`index.php`, `add.php`, `edit.php`, `delete.php`, `process_purchase.php`, autentikasi dan helper AJAX), `database.sql`, `style.css`, `Data & Norm data.xlsx`, `User Guideline.pdf`, serta kedua README awal.
<details>
<summary>Berkas berubah (23)</summary>

- `A` `Data & Norm data.xlsx`
- `A` `README.id.md`
- `A` `README.md`
- `A` `User Guideline.pdf`
- `A` `add.php`
- `A` `check_medicine_code.php`
- `A` `database.sql`
- `A` `db_connect.php`
- `A` `delete.php`
- `A` `delete_customer.php`
- `A` `delete_transaction.php`
- `A` `edit.php`
- `A` `edit_customer.php`
- `A` `edit_transaction.php`
- `A` `get_medicine.php`
- `A` `index.php`
- `A` `insert.php`
- `A` `login.php`
- `A` `logout.php`
- `A` `process_purchase.php`
- `A` `signup.php`
- `A` `style.css`
- `A` `update.php`

</details>
