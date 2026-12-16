# GFF Farma: Pharmacy Database Website

Language: English | [Bahasa Indonesia](docs/README.id.md)

GFF Farma links pharmacy stock to purchases. Buying two units reduces stock by two. Changing the order to five takes three more, and cancelling it restores all five.

Each new transaction records its unit price. Changing the catalogue price leaves previous totals intact. Older rows with no recorded price show **Unknown** in the English demo or **Tidak diketahui** in Indonesian for both price and total.

Use **ID / EN** to change the demo language. The user guide is available in both languages. The PHP application and workbook are in Indonesian.

## Live demo

A static demo runs on GitHub Pages: https://febrianggi.github.io/php-mysql-pharmacy-database/

The demo is a browser-only copy of the interface. It has no PHP and no MySQL. It opens on a home page that explains the database; **Open the medicine database** (or **Sign in** at the top right) leads to the sign-in form, and **Sign out** returns to the home page. The top bar switches the language (**ID / EN**) and the dark mode. The sample data lives in `index.html`, and every change you make (purchases, new medicines, edits, new accounts) is saved in your own browser with localStorage. The **Reset demo data** button restores the original data.

Step-by-step guide with screenshots: [User Guideline.pdf](docs/User%20Guideline.pdf) (Indonesian) and [User Guideline (EN).pdf](docs/User%20Guideline%20(EN).pdf) (English).

| Role | Username | Password |
|---|---|---|
| Customer | `demo` | `demo123` |
| Admin | `admin` | `admin123` |

These accounts exist only in the demo. They are separate from the admin account of the full PHP and MySQL version in `app/`.

## Transaction rules

Both versions check available stock before increasing a quantity. Only the browser demo lets you replace the medicine in an existing order. It checks the full replacement quantity before returning the original units. A replacement uses the new medicine’s price at the time of the edit. A missing historical price stays unknown. Neither version allows deletion of users or medicines with linked transactions.

## Features

All users (login or sign up required):
- Sign up with a username, full name, phone number and password. The PHP application hashes passwords. Use fictional details in the browser demo.
- Browse the medicine list, search it (in the browser demo the table filters as you type and shows the row count), and filter by form (Capsule, Tablet, Injection, Liquid) or category (Flu & Cough, Pain & Fever, Allergy, Heart and others).
- Buy medicine. Stock is validated and the transaction is recorded.

Admin only:
- Add, edit and delete medicines (code, name, price, stock, form, prescription requirement, image, active ingredient, category).
- View, edit and delete transactions. Deleting a transaction returns the stock.
- Manage customer accounts. Deleting an account never cancels a purchase.
- Search across medicines, transactions and users.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP (`mysqli`) |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript, Font Awesome |
| Local server | XAMPP (Apache + MySQL) and phpMyAdmin |

## Database design

Three related tables, normalized to 3NF (the steps from UNF through 1NF and 2NF to 3NF are worked out in the Excel data).

```
users (1) ────< transactions >──── (1) obat
```

| Table | Columns |
|---|---|
| `users` | `username` (PK), `fullname`, `phone`, `password`, `is_admin`, `created_at` |
| `obat` | `kode_obat` (PK), `nama_obat`, `stok`, `harga`, `jenis`, `keterangan`, `gambar`, `kandungan`, `kategori` |
| `transactions` | `id` (PK, auto increment), `username` (FK to `users`), `kode_obat` (FK to `obat`), `tanggal_pembelian`, `jumlah`, `harga_satuan` (INT, NULL) |

`db_connect.php` creates the tables and a default admin account automatically on first run. On the first request after an upgrade, it adds the nullable `harga_satuan` column if missing. Back up existing data first. The database user needs ALTER permission for this migration. Existing rows retain NULL. No manual reimport is required.

## Project structure

```
.
├── index.html              # Static demo for GitHub Pages (runs in the browser only)
├── .nojekyll
├── app/                    # The full PHP and MySQL application
│   ├── db_connect.php          # DB connection, auto-creates tables and default admin
│   ├── login.php / logout.php / signup.php
│   ├── index.php               # Main page: medicine, transaction and user tables
│   ├── add.php / insert.php    # Add medicine
│   ├── edit.php / update.php   # Edit medicine
│   ├── delete.php              # Delete medicine
│   ├── process_purchase.php    # Record a purchase and reduce stock
│   ├── edit_transaction.php / delete_transaction.php
│   ├── edit_customer.php / delete_customer.php
│   ├── check_medicine_code.php / get_medicine.php   # AJAX helpers
│   ├── style.css
│   └── database.sql            # Optional schema and sample medicines (manual import)
├── data/                   # Excel data and normalization steps (UNF to 3NF)
├── docs/                     # README.id.md, changelogs, and user guides (PDF, Indonesian and English)
├── README.md
├── LICENSE                 # MIT License for the code
└── .gitignore
```

See [`docs/CHANGELOG.md`](docs/CHANGELOG.md) ([Bahasa Indonesia](docs/CHANGELOG.id.md)) for the commit-by-commit change history.

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Copy the contents of `app/` into a folder named `apotek` under the Apache document root (`htdocs`).
3. For a fresh installation, create the empty `gff_farma` database in phpMyAdmin at `http://localhost/phpmyadmin`. For an upgrade, keep the existing database and follow the migration note above.
4. If your MySQL credentials differ from the default (`root`, no password), edit `app/db_connect.php`.
5. Open `http://localhost/apotek/login.php`. The tables are created automatically.
6. Log in with the default admin account defined in `app/db_connect.php`, or sign up as a customer.

To load 12 sample medicines instead of adding them by hand, import `app/database.sql` from the Import tab in phpMyAdmin.

## Technical notes

- Folder layout. All `.php` files and `style.css` inside `app/` must stay in the same folder. Pages include each other by relative path (for example `include 'db_connect.php'`), so do not move them into subfolders of `app/`. GitHub Pages only serves the static demo in `index.html`. It cannot run PHP or MySQL, so the full application still needs XAMPP.
- Images. Medicine images are not uploaded to the server. In the add and edit forms the admin pastes an image URL (`URL Gambar`), which is stored in the `gambar` column. If the field is empty or the link is broken, a grey placeholder is shown. Some sample image links come from third-party sites and may expire, so replace them with your own URLs if needed. The founder cards use the photos in `app/img/` (`founder-febri.jpg`, `founder-fadhli.jpg`, `founder-grego.jpg`); replace those files to change them.
- Internet connection. Font Awesome icons load from a CDN and the medicine images are external URLs, so icons and pictures do not appear offline.
- Sample data. The database starts empty except for the default admin. Import `app/database.sql` for 12 sample medicines (with image URLs) or add them from the admin page. Customers are created through sign up.
- Automatic setup. `db_connect.php` runs `CREATE TABLE IF NOT EXISTS` on every request, so importing a `.sql` file is never required. The database `gff_farma` itself must exist first.
- Requirements. PHP with `mysqli` (mysqlnd) and `mbstring`, plus MySQL or MariaDB. XAMPP includes all of these. Tested on PHP 8.3 with MariaDB 10.11.
- Sessions and roles. Login stores the user row in `$_SESSION['user']`, and admin-only pages check `is_admin`. `process_purchase.php` reduces stock when a customer buys, and deleting a transaction restores it.
- Troubleshooting. `Koneksi gagal` means MySQL is not running or the credentials in `db_connect.php` are wrong. A blank page means PHP errors are hidden, so enable error display or check Apache's `error.log`. "Unknown database" means `gff_farma` has not been created yet.

## PHP application security

Implemented:
- All SQL uses prepared statements, and output is HTML-escaped, which protects against SQL injection and XSS.
- Passwords are hashed with `password_hash`. The session ID is regenerated on login and sign up, and the hash is never kept in the session.
- Every form, the purchase request and the delete links are protected by a CSRF token.
- Input is validated on the server (numbers, allowed values, http(s) image URLs, username, phone and password rules). Login shows one generic error, so usernames cannot be guessed.
- Purchases and edits that change stock run in database transactions with row locks, so stock cannot go negative or be sold twice.
- Admin-only pages and AJAX helpers check the role on the server. The main admin account and your own account cannot be deleted.

Still up to you if you deploy publicly:
- Change the default admin password in `app/db_connect.php` and set a MySQL password instead of using `root` with an empty one.
- Serve the site over HTTPS and add login rate limiting.
- The payment number in `app/index.php` and the footer contact details are placeholders.

## License

The code in this repository is released under the [MIT License](LICENSE). Data, images, and libraries from other sources keep their own licenses and terms.
