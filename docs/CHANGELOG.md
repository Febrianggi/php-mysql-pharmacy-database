# Changelog

**English** · [Bahasa Indonesia](CHANGELOG.id.md)

Commit-by-commit change history and modified files in this repository (newest first).

Status legend: `A` Added · `M` Modified · `D` Deleted · `R` Renamed

## Contents

- [2026-12-18: Serve responsive founder photos and index demo records](#2026-12-18-serve-responsive-founder-photos-and-index-demo-records)
- [`477ff9f` (2026-12-16): Manage files location](#477ff9f-2026-12-16-manage-files-location)
- [`5e8d7bf` (2026-12-14): Add MIT License](#5e8d7bf-2026-12-14-add-mit-license)
- [`1329449` (2026-12-13): Remove the unused social links style](#1329449-2026-12-13-remove-the-unused-social-links-style)
- [`792dd11` (2026-12-12): Preserve stock and purchase prices](#792dd11-2026-12-12-preserve-stock-and-purchase-prices)
- [`5514caa` · 2026-12-08 — Landing page first, English version, redesigned demo, and new user guide](#5514caa-2026-12-08-landing-page-first-english-version-redesigned-demo-and-new-user-guide)
- [`7e4a36c` · 2026-12-07 — Standardize dark-mode toggle, fix sidebar offset, and overhaul changelogs](#7e4a36c-2026-12-07-standardize-dark-mode-toggle-fix-sidebar-offset-and-overhaul-changelogs)
- [`7c469fe` · 2026-12-06 — Add bilingual changelogs and link from READMEs](#7c469fe-2026-12-06-add-bilingual-changelogs-and-link-from-readmes)
- [`6a8fa78` · 2026-11-30 — Fix mobile sidebar and form bugs, clean CSS, and translate comments](#6a8fa78-2026-11-30-fix-mobile-sidebar-and-form-bugs-clean-css-and-translate-comments)
- [`025b99a` · 2026-11-13 — Revise founder card captions in static demo](#025b99a-2026-11-13-revise-founder-card-captions-in-static-demo)
- [`0138d4c` · 2026-11-13 — Add founder photos and update app features and docs](#0138d4c-2026-11-13-add-founder-photos-and-update-app-features-and-docs)
- [`b21bcff` · 2026-11-11 — Update READMEs for new app structure and static demo](#b21bcff-2026-11-11-update-readmes-for-new-app-structure-and-static-demo)
- [`27a54e6` · 2026-11-11 — Move PHP app into app folder and add static GitHub Pages demo](#27a54e6-2026-11-11-move-php-app-into-app-folder-and-add-static-github-pages-demo)
- [`d2b55c6` · 2026-11-06 — Upload updated README.md and README.id.md](#d2b55c6-2026-11-06-upload-updated-readmemd-and-readmeidmd)
- [`68480bd` · 2026-11-06 — Remove earlier README.md before upload](#68480bd-2026-11-06-remove-earlier-readmemd-before-upload)
- [`4f15cb8` · 2026-11-06 — Remove earlier README.id.md before upload](#4f15cb8-2026-11-06-remove-earlier-readmeidmd-before-upload)
- [`d0a8c52` · 2026-11-06 — Initial upload of PHP and MySQL pharmacy web application](#d0a8c52-2026-11-06-initial-upload-of-php-and-mysql-pharmacy-web-application)

## 2026-12-18: Serve responsive founder photos and index demo records

Smaller WebP variants retain the original aspect ratio. JPEG sources remain available as fallbacks.

### What changed

- **`index.html`** Prioritize the existing hero and refresh lookup maps when records change.

<details><summary>Changed files (9)</summary>

- `A` `app/img/founder-fadhli-384.webp` — Provide a 384 px wide WebP variant.
- `A` `app/img/founder-fadhli.webp` — Provide a 720 px wide WebP variant.
- `A` `app/img/founder-febri-384.webp` — Provide a 384 px wide WebP variant.
- `A` `app/img/founder-febri.webp` — Provide a 720 px wide WebP variant.
- `A` `app/img/founder-grego-384.webp` — Provide a 384 px wide WebP variant.
- `A` `app/img/founder-grego.webp` — Provide a 720 px wide WebP variant.
- `M` `index.html` — Prioritize the existing hero and refresh lookup maps when records change.
- `M` `docs/CHANGELOG.md` — Record the changes and link the previous commit.
- `M` `docs/CHANGELOG.id.md` — Record the changes and link the previous commit.

</details>

## `477ff9f` (2026-12-16): Manage files location

Consolidated documentation (`README.id.md`, changelogs, and user guideline PDFs from `guide/`) into `docs/` and removed the duplicate root `favicon.svg` by pointing `index.html` to `app/favicon.svg`.

<details><summary>Changed files (10)</summary>

- `M` `README.md` — Updated relative links and repository structure
- `R` `CHANGELOG.id.md` -> `docs/CHANGELOG.id.md` — Moved from `CHANGELOG.id.md` to `docs/CHANGELOG.id.md`
- `M` `docs/CHANGELOG.id.md` — Backfilled previous commit hash and recorded file reorganization
- `R` `CHANGELOG.md` -> `docs/CHANGELOG.md` — Moved from `CHANGELOG.md` to `docs/CHANGELOG.md`
- `M` `docs/CHANGELOG.md` — Backfilled previous commit hash and recorded file reorganization
- `R` `README.id.md` -> `docs/README.id.md` — Moved from `README.id.md` to `docs/README.id.md`
- `R` `guide/User Guideline (EN).pdf` -> `docs/User Guideline (EN).pdf` — Moved from `guide/User Guideline (EN).pdf` to `docs/User Guideline (EN).pdf`
- `R` `guide/User Guideline.pdf` -> `docs/User Guideline.pdf` — Moved from `guide/User Guideline.pdf` to `docs/User Guideline.pdf`
- `D` `favicon.svg` — Removed duplicate identical to `app/favicon.svg`
- `M` `index.html` — Updated asset and document paths to match the new locations

</details>

---

## `5e8d7bf` (2026-12-14): Add MIT License

Added an MIT License for the code, so others may reuse it as long as the copyright notice stays with it. Both READMEs now have a License section, which also says that data, images, and libraries from other sources keep their own terms.

### Changed files (5)

- `A` `LICENSE` — MIT License text with the copyright holders
- `M` `README.md` — Added the License section and listed `LICENSE` in the repository structure
- `M` `README.id.md` — Same changes in Indonesian
- `M` `CHANGELOG.md` — Backfilled the previous commit hash and added this entry
- `M` `CHANGELOG.id.md` — Same changes in Indonesian

---

## `1329449` (2026-12-13): Remove the unused social links style

The social icons were removed from the pages in `5514caa`, but their `.social-links` style stayed in the stylesheet. An audit for unused code removes it; the pages look the same.

### Changed files (3)

- `M` `CHANGELOG.id.md` — Recorded this cleanup and the previous commit hash in Indonesian.
- `M` `CHANGELOG.md` — Recorded this cleanup and the previous commit hash.
- `M` `app/style.css` — Removed the unused .social-links rule.

## `792dd11` (2026-12-12): Preserve stock and purchase prices

Changing or cancelling a purchase now moves only the units involved. The application preserves historical unit prices and blocks account or medicine deletion while transactions refer to them.

### What changed

- **Stock (`index.html`)** checks the replacement quantity before changing either medicine. Cancelling returns the edited quantity.
- **Demo seed (`index.html`)** stores the seed catalogue price on each sample transaction, so the demo table shows the same totals as before instead of **Unknown**.
- **Purchase history (`app/db_connect.php`, `app/process_purchase.php`)** stores the price from the locked medicine row. The schema upgrade leaves missing prices unknown.
- **Deletion (`app/delete.php`, `app/delete_customer.php`)** preserves linked transactions and leaves stock unchanged.

<details><summary>Changed files (11)</summary>

- `M` `CHANGELOG.id.md` — Record the update and previous hash in Indonesian.
- `M` `CHANGELOG.md` — Record the update and previous hash in English.
- `M` `README.id.md` — Explain stock rules and the price migration in Indonesian.
- `M` `README.md` — Explain stock rules and the price migration in English.
- `M` `app/database.sql` — Add a nullable unit price to new transaction tables.
- `M` `app/db_connect.php` — Create or upgrade the table without repricing old purchases.
- `M` `app/delete.php` — Refuse to remove medicines with transactions.
- `M` `app/delete_customer.php` — Keep linked accounts and their purchases intact.
- `M` `app/index.php` — Show stored prices, totals and deletion notices.
- `M` `app/process_purchase.php` — Record the locked price and return the charged total.
- `M` `index.html` — Correct edits and show historical or unknown prices in both languages.

</details>

## `5514caa` (2026-12-08): Landing page first, English version, redesigned demo, and new user guide

The browser demo now opens on a home page and reaches the medicine database through sign-in, runs in Indonesian or English, has a rewritten stylesheet that fixes the page overflowing the screen, and comes with a new user guide in both languages. The PHP app gets the favicon, the cursor, and cleaned-up links.

### What changed

- **Home page first (`index.html`):** visitors land on a home page (hero, three features, founding team, contact, opening hours). **Buka database obat / Open the medicine database** and **Masuk / Sign in** lead to the sign-in form (with **Kembali ke beranda / Back to the home page**); after sign-in the database opens directly on the medicine table, and **Keluar / Sign out** returns to the home page. A restored session still opens on the home page.
- **English (`index.html`):** an **ID / EN** switch in the demo bar translates every label, message, table header, form, modal, and toast, and shows the stored Indonesian values (form, prescription note, category) in English. The choice is remembered; the first visit follows the browser language.
- **Layout and visual system (`index.html`):** the demo measured 1810px wide at a 1440px window and 505px on a 390px phone; the stylesheet was rewritten (Figtree, olive brand on paper-white surfaces, amber only for **Menipis / Low** and **Habis / Out** stock badges, numeric columns right-aligned, 64px thumbnails, sidebar drawer with backdrop on narrow screens). Theme and language controls moved to the demo bar so they work on every view.
- **Interaction (`index.html`):** the table filters while typing and shows the row count; Esc closes modals and returns focus; the first field is focused when a modal opens; sidebar entries and Edit/Delete are real links and buttons; modals carry dialog roles.
- **Honest content (`index.html`, `app/index.php`):** removed social icons that linked to `#` and the made-up phone number in the demo; the demo payment text says it is a simulation; **Discover More** became **Lihat tim pendiri** in the PHP app.
- **User guide (`guide/User Guideline.pdf`, `guide/User Guideline (EN).pdf`):** the Canva guide described the old flow; it is replaced by a 13-page guide with fresh screenshots of the demo (home page, sign-in and sign-up, customer search and purchase, admin tables and forms, language, dark mode, phone view) plus a note on how the PHP version differs, in Indonesian and English. The previous file stays in the git history.
- **PHP app (`app/*.php`, `app/style.css`, `app/favicon.svg`):** favicon on every page and the capsule cursor. A full restyle of the PHP pages is not part of this change because they could not be tested without MySQL.
- **Docs (`README.md`, `README.id.md`):** describe the home page, the language switch, the live search, and link both guides.

<details><summary>Changed files (17)</summary>

- `M` `CHANGELOG.md` — Backfilled the previous commit hash and added this entry
- `M` `CHANGELOG.id.md` — Backfilled the previous commit hash and added this entry (Indonesian)
- `M` `README.id.md` — Home page, language switch, live search, guide links
- `M` `README.md` — Home page, language switch, live search, guide links
- `M` `app/add.php` — Favicon link
- `M` `app/edit.php` — Favicon link
- `M` `app/edit_customer.php` — Favicon link
- `M` `app/edit_transaction.php` — Favicon link
- `A` `app/favicon.svg` — Capsule favicon for the PHP app
- `M` `app/index.php` — Favicon link, removed dead social links, clearer hero button text
- `M` `app/login.php` — Favicon link
- `M` `app/signup.php` — Favicon link
- `M` `app/style.css` — Capsule cursor variables; pointer rules use them
- `A` `favicon.svg` — Capsule favicon for the demo
- `A` `guide/User Guideline (EN).pdf` — English user guide with screenshots of the demo
- `M` `guide/User Guideline.pdf` — Indonesian user guide rebuilt for the new demo flow
- `M` `index.html` — Home page first, ID/EN switch, rewritten stylesheet, overflow fix, live search, stock badges, keyboard and modal fixes, honest contact and payment text

</details>

---

## `7e4a36c` (2026-12-07): Standardize dark-mode toggle, fix sidebar offset, and overhaul changelogs

Replaced the legacy Font Awesome dark-mode button with the standardized circular animated moon/sun `.theme-btn` across both the PHP app and static demo, fixed the static demo sidebar's top offset under the sticky header, and overhauled both changelogs.

### What changed

- **Circular animated theme toggle (`app/index.php`, `app/style.css`, `index.html`):** Replaced `.theme-toggle` and its Font Awesome `<i class="fas fa-moon">` icon with a 40×40 circular `.theme-btn` containing inline `.icon-moon` and `.icon-sun` SVGs, `aria-pressed` state updates, ripple ring feedback (`theme-ripple`), and `prefers-reduced-motion` support.
- **Sticky header sidebar alignment (`index.html`):** Added `syncSbTop()` on session start, `scroll`, and `resize` events to keep `.sidebar`'s `top` aligned with the bottom edge of the sticky `<header>`.
- **Changelog overhaul (`CHANGELOG.md`, `CHANGELOG.id.md`):** Backfilled commit `7c469fe`, added clickable `## Contents` / `## Daftar Isi` links, added narrative summaries and `### What changed` / `### Ringkasan perubahan` highlights, and annotated every file entry.

### Changed files (5)

- `M` `CHANGELOG.id.md` — Rebuilt Indonesian changelog with Table of Contents, backfilled `7c469fe`, narrative summaries, and annotated file lists
- `M` `CHANGELOG.md` — Rebuilt English changelog with Table of Contents, backfilled `7c469fe`, narrative summaries, and annotated file lists
- `M` `app/index.php` — Replaced Font Awesome theme toggle markup and JS handler with circular SVG `.theme-btn` and `aria-pressed` updates
- `M` `app/style.css` — Replaced `.theme-toggle` styles with `.theme-btn`, `.theme-icons`, ripple animation, and reduced-motion rules
- `M` `index.html` — Synced `.theme-btn` markup/styles/JS and added `syncSbTop()` to align `.sidebar` below the sticky header

## `7c469fe` (2026-12-06): Add bilingual changelogs and link from READMEs

Added initial commit-by-commit changelogs in English and Indonesian and linked them from the repository structure sections of both READMEs.

### What changed

- **Initial changelogs (`CHANGELOG.md`, `CHANGELOG.id.md`):** Created paired English and Indonesian changelogs covering commits `d0a8c52` through `6a8fa78`.
- **README navigation (`README.md`, `README.id.md`):** Added `CHANGELOG.md` / `CHANGELOG.id.md` entries to the project tree and direct links below it.

### Changed files (4)

- `A` `CHANGELOG.id.md` — Added initial Indonesian commit-by-commit changelog
- `A` `CHANGELOG.md` — Added initial English commit-by-commit changelog
- `M` `README.id.md` — Listed and linked `CHANGELOG.id.md` in the Indonesian README
- `M` `README.md` — Listed and linked `CHANGELOG.md` in the English README

## `6a8fa78` (2026-11-30): Fix mobile sidebar and form bugs, clean CSS, and translate comments

Fixed mobile sidebar collapsing behavior and form validation issues across the PHP application, removed unused CSS rules in `app/style.css` and `index.html`, translated internal code comments to English, and synced the fixes to the static demo.

### What changed

- **Mobile sidebar and navigation (`app/index.php`, `app/style.css`, `index.html`):** Fixed mobile nav click handling to toggle `.collapsed`/`.expanded` instead of stale `.open`/`.shifted` classes, and removed obsolete mobile CSS overrides.
- **Form validation and XSS-safe DOM updates (`app/add.php`, `app/edit.php`, `app/edit_customer.php`, `app/edit_transaction.php`, `app/index.php`):** Added `min="0"` bounds on stock/price inputs, enforced `keterangan` in client validation, switched dynamic duplicate-code error banners to `createTextNode`, cleared stale fields when a medicine lookup fails, and set `<html lang="id">`.
- **Dead CSS and English comments (`app/*.php`, `app/style.css`, `index.html`):** Removed `--content-margin`, `.founder-title`, unused `header img` and duplicate `#transactionTable`/`#customerTable` rules inside media queries, and translated internal PHP/CSS/JS comments into English.

<details>
<summary>Changed files (18)</summary>

- `M` `app/add.php` — Added `min="0"` input bounds, required `keterangan` check, safe `createTextNode` error banner, `<html lang="id">`, and English comments
- `M` `app/db_connect.php` — Translated internal helper and schema comments to English
- `M` `app/delete.php` — Translated internal comments and access-check notes to English
- `M` `app/delete_customer.php` — Translated internal comments to English
- `M` `app/delete_transaction.php` — Translated internal comments to English
- `M` `app/edit.php` — Cleaned unused CSS/markup details, set `<html lang="id">`, and translated comments to English
- `M` `app/edit_customer.php` — Removed unused `textarea`/`select`/`number` CSS rules, set `<html lang="id">`, and translated comments
- `M` `app/edit_transaction.php` — Removed unused `textarea`/`select` CSS rules, set `<html lang="id">`, and translated comments
- `M` `app/get_medicine.php` — Translated AJAX lookup comments to English
- `M` `app/index.php` — Fixed mobile sidebar collapse behavior, cleared missing-medicine lookup fields, used `KATEGORI_OPTIONS`, and translated comments
- `M` `app/insert.php` — Translated insert-handler comments to English
- `M` `app/login.php` — Updated `<html lang="id">` and translated login comments to English
- `M` `app/logout.php` — Translated session-destroy comments to English
- `M` `app/process_purchase.php` — Translated purchase-transaction comments to English
- `M` `app/signup.php` — Removed trailing unused line and cleaned signup handler
- `M` `app/style.css` — Removed dead `--content-margin`, `.founder-title`, stale `.sidebar.open`, and duplicate table rules; translated CSS comments
- `M` `app/update.php` — Translated medicine-update comments to English
- `M` `index.html` — Synced dead CSS cleanup, sidebar fixes, form fixes, and English comments in static browser demo

</details>

## `025b99a` (2026-11-13): Revise founder card captions in static demo

Removed the role subtitle lines (`.founder-title`) from all three founder cards in `index.html` to keep the static demo consistent with the PHP application.

### Changed files (1)

- `M` `index.html` — Removed role subtitle lines from the three founder cards

## `0138d4c` (2026-11-13): Add founder photos and update app features and docs

Replaced placeholder avatars in the "Our Founders" section with real portrait images (`app/img/founder-*.jpg`), adjusted founder card image aspect ratios, and updated image notes in both READMEs.

### What changed

- **Founder portraits (`app/img/founder-*.jpg`, `app/index.php`, `index.html`):** Added portrait photos for all three team members and updated founder cards with lazy-loaded `<img>` tags and names.
- **Image framing and docs (`app/style.css`, `index.html`, `README.md`, `README.id.md`):** Switched `.founder-image` to `aspect-ratio: 4 / 3` with `object-fit: contain` and updated the technical notes in both READMEs to reference `app/img/`.

### Changed files (8)

- `M` `README.id.md` — Updated founder-card image documentation to reference `app/img/`
- `M` `README.md` — Updated founder-card image documentation to reference `app/img/`
- `A` `app/img/founder-fadhli.jpg` — Added portrait photo for Muhamad Fadhli Alfarizi
- `A` `app/img/founder-febri.jpg` — Added portrait photo for Febrianggi Caesar Immanuel
- `A` `app/img/founder-grego.jpg` — Added portrait photo for Gregorius Adiyatma Pradana
- `M` `app/index.php` — Replaced SVG placeholders with founder portrait `<img>` elements and names
- `M` `app/style.css` — Updated `.founder-image` sizing to `4 / 3` aspect ratio with `object-fit: contain`
- `M` `index.html` — Synced founder portrait images, names, and `.founder-image` CSS in static demo

## `b21bcff` (2026-11-11): Update READMEs for new app structure and static demo

Updated both bilingual READMEs to document the GitHub Pages static browser demo, demo credentials, `localStorage` persistence, and the reorganized `app/`, `data/`, and `guide/` directory tree.

### What changed

- **Live demo guide (`README.md`, `README.id.md`):** Added the GitHub Pages URL, sample `demo` and `admin` credentials, and notes on browser-only `localStorage` state.
- **Reorganized structure (`README.md`, `README.id.md`):** Updated file trees and XAMPP setup instructions to reflect moving PHP/SQL files into `app/`.

### Changed files (2)

- `M` `README.id.md` — Documented static demo, demo credentials, and `app/`/`data/`/`guide/` layout in Indonesian
- `M` `README.md` — Documented static demo, demo credentials, and `app/`/`data/`/`guide/` layout in English

## `27a54e6` (2026-11-11): Move PHP app into app folder and add static GitHub Pages demo

Reorganized the repository by moving the PHP and MySQL application into `app/` and supporting assets into `data/` and `guide/`, while adding a self-contained static demo at the root for GitHub Pages.

### What changed

- **Directory reorganization (`app/`, `data/`, `guide/`):** Moved all 19 PHP, SQL, and CSS source files into `app/`, the normalization workbook into `data/`, and the PDF user guide into `guide/`.
- **GitHub Pages static demo (`index.html`, `.nojekyll`):** Added `.nojekyll` and built `index.html` as a client-side `localStorage` simulation of the GFF Farma pharmacy interface.

<details>
<summary>Changed files (23)</summary>

- `A` `.nojekyll` — Added marker file to bypass Jekyll processing on GitHub Pages
- `R` `add.php` -> `app/add.php` — Moved add-medicine page into `app/`
- `R` `check_medicine_code.php` -> `app/check_medicine_code.php` — Moved AJAX medicine-code check endpoint into `app/`
- `R` `database.sql` -> `app/database.sql` — Moved SQL schema and sample data into `app/`
- `R` `db_connect.php` -> `app/db_connect.php` — Moved database connection and helper file into `app/`
- `R` `delete.php` -> `app/delete.php` — Moved delete-medicine endpoint into `app/`
- `R` `delete_customer.php` -> `app/delete_customer.php` — Moved delete-user endpoint into `app/`
- `R` `delete_transaction.php` -> `app/delete_transaction.php` — Moved delete-transaction endpoint into `app/`
- `R` `edit.php` -> `app/edit.php` — Moved edit-medicine page into `app/`
- `R` `edit_customer.php` -> `app/edit_customer.php` — Moved edit-user page into `app/`
- `R` `edit_transaction.php` -> `app/edit_transaction.php` — Moved edit-transaction page into `app/`
- `R` `get_medicine.php` -> `app/get_medicine.php` — Moved AJAX medicine lookup endpoint into `app/`
- `R` `index.php` -> `app/index.php` — Moved main dashboard page into `app/`
- `R` `insert.php` -> `app/insert.php` — Moved insert-medicine handler into `app/`
- `R` `login.php` -> `app/login.php` — Moved login page into `app/`
- `R` `logout.php` -> `app/logout.php` — Moved logout handler into `app/`
- `R` `process_purchase.php` -> `app/process_purchase.php` — Moved purchase-processing handler into `app/`
- `R` `signup.php` -> `app/signup.php` — Moved registration page into `app/`
- `R` `style.css` -> `app/style.css` — Moved main stylesheet into `app/`
- `R` `update.php` -> `app/update.php` — Moved update-medicine handler into `app/`
- `R` `Data & Norm data.xlsx` -> `data/Data & Norm data.xlsx` — Moved normalization workbook into `data/`
- `R` `User Guideline.pdf` -> `guide/User Guideline.pdf` — Moved PDF user manual into `guide/`
- `A` `index.html` — Added standalone browser-only static demo for GitHub Pages

</details>

## `d2b55c6` (2026-11-06): Upload updated README.md and README.id.md

Uploaded rewritten English and Indonesian README files documenting the GFF Farma schema, features, setup steps, and security controls.

### Changed files (2)

- `A` `README.id.md` — Uploaded revised Indonesian README documentation
- `A` `README.md` — Uploaded revised English README documentation

## `68480bd` (2026-11-06): Remove earlier README.md before upload

Deleted the earlier `README.md` prior to uploading the revised bilingual documentation.

### Changed files (1)

- `D` `README.md` — Deleted initial English README file

## `4f15cb8` (2026-11-06): Remove earlier README.id.md before upload

Deleted the earlier `README.id.md` prior to uploading the revised bilingual documentation.

### Changed files (1)

- `D` `README.id.md` — Deleted initial Indonesian README file

## `d0a8c52` (2026-11-06): Initial upload of PHP and MySQL pharmacy web application

Uploaded the complete PHP and MySQL GFF Farma pharmacy inventory and transaction management system, including authentication, medicine and transaction CRUD, AJAX helpers, database schema, Excel normalization workbook, PDF user guideline, and initial bilingual READMEs.

### What changed

- **Core PHP application (`index.php`, `db_connect.php`, `style.css`, CRUD and auth modules):** Added database auto-setup (`users`, `obat`, `transactions`), `password_hash` authentication, medicine search/filters, purchase stock validation, and admin management pages.
- **Database, data, and documentation (`database.sql`, `Data & Norm data.xlsx`, `User Guideline.pdf`, `README*.md`):** Added sample SQL seed data, UNF-to-3NF normalization spreadsheet, user guide PDF, and initial bilingual READMEs.

<details>
<summary>Changed files (23)</summary>

- `A` `Data & Norm data.xlsx` — Added Excel dataset and UNF-to-3NF database normalization steps
- `A` `README.id.md` — Added initial Indonesian project README
- `A` `README.md` — Added initial English project README
- `A` `User Guideline.pdf` — Added PDF user manual for the pharmacy application
- `A` `add.php` — Added admin form for creating new medicines
- `A` `check_medicine_code.php` — Added AJAX endpoint to check duplicate medicine codes
- `A` `database.sql` — Added MySQL schema and 12 sample medicine records
- `A` `db_connect.php` — Added MySQL connection, automatic table/admin creation, and helper functions
- `A` `delete.php` — Added admin handler to delete medicines
- `A` `delete_customer.php` — Added admin handler to delete customer/user accounts
- `A` `delete_transaction.php` — Added admin handler to delete transactions and restore stock
- `A` `edit.php` — Added admin form for editing existing medicines
- `A` `edit_customer.php` — Added admin form for editing user details and roles
- `A` `edit_transaction.php` — Added admin form for updating transaction quantities with stock checks
- `A` `get_medicine.php` — Added AJAX endpoint returning medicine price and name by code
- `A` `index.php` — Added main pharmacy dashboard with medicine, transaction, and user views
- `A` `insert.php` — Added POST handler to insert new medicines
- `A` `login.php` — Added user login page and session initialization
- `A` `logout.php` — Added session logout handler
- `A` `process_purchase.php` — Added purchase handler that records transactions and deducts stock
- `A` `signup.php` — Added customer account registration page
- `A` `style.css` — Added application stylesheet with light and dark theme variables
- `A` `update.php` — Added POST handler to update medicine records

</details>
