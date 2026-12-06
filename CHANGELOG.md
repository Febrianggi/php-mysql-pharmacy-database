# Changelog

**English** · [Bahasa Indonesia](CHANGELOG.id.md)

Commit-by-commit change history and modified files in this repository (newest first).

Status legend: `A` Added · `M` Modified · `D` Deleted · `R` Renamed

## `6a8fa78` · 2026-11-30 — Fix mobile sidebar and form bugs, remove dead CSS, and translate internal comments

- **Summary:** Fixed mobile sidebar behavior and form bugs across PHP pages (`app/*.php`), removed dead rules in `app/style.css`, translated internal code comments to English, and synced fixes in the static demo `index.html`.
- **Changed files (18):**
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

## `025b99a` · 2026-11-13 — Revise founder card captions in static demo

- **Summary:** Removed role subtitle lines from the founder cards in `index.html`.
- **Changed files (1):**
  - `M` `index.html`

## `0138d4c` · 2026-11-13 — Add founder photos and update app features and documentation

- **Summary:** Added founder portrait images (`app/img/founder-*.jpg`), updated `app/index.php`, `app/style.css`, and `index.html`, and updated image notes in `README.md` and `README.id.md`.
- **Changed files (8):**
  - `M` `README.id.md`
  - `M` `README.md`
  - `A` `app/img/founder-fadhli.jpg`
  - `A` `app/img/founder-febri.jpg`
  - `A` `app/img/founder-grego.jpg`
  - `M` `app/index.php`
  - `M` `app/style.css`
  - `M` `index.html`

## `b21bcff` · 2026-11-11 — Update READMEs for new app/ folder structure and static demo

- **Summary:** Updated `README.md` and `README.id.md` to match the reorganized `app/`, `data/`, and `guide/` directories and document the static browser demo.
- **Changed files (2):**
  - `M` `README.id.md`
  - `M` `README.md`

## `27a54e6` · 2026-11-11 — Move PHP app into app/ and add static GitHub Pages demo

- **Summary:** Moved PHP/SQL/CSS source files into `app/`, moved `Data & Norm data.xlsx` to `data/` and `User Guideline.pdf` to `guide/`, and added `.nojekyll` and `index.html` for GitHub Pages.
<details>
<summary>Changed files (23)</summary>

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

## `d2b55c6` · 2026-11-06 — Upload updated README.md and README.id.md

- **Summary:** Uploaded rewritten `README.md` and `README.id.md` documentation.
- **Changed files (2):**
  - `A` `README.id.md`
  - `A` `README.md`

## `68480bd` · 2026-11-06 — Remove earlier README.md before upload

- **Summary:** Deleted `README.md` prior to uploading updated documentation.
- **Changed files (1):**
  - `D` `README.md`

## `4f15cb8` · 2026-11-06 — Remove earlier README.id.md before upload

- **Summary:** Deleted `README.id.md` prior to uploading updated documentation.
- **Changed files (1):**
  - `D` `README.id.md`

## `d0a8c52` · 2026-11-06 — Initial upload of PHP & MySQL pharmacy web application

- **Summary:** Uploaded all PHP modules (`index.php`, `add.php`, `edit.php`, `delete.php`, `process_purchase.php`, auth and AJAX helpers), `database.sql`, `style.css`, `Data & Norm data.xlsx`, `User Guideline.pdf`, and initial bilingual READMEs.
<details>
<summary>Changed files (23)</summary>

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
