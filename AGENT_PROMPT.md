# PROMPT & SPESIFIKASI: Template Aplikasi Laravel Multi-User & Multi-Tenant (SQLite)

Dokumen ini adalah **spesifikasi teknis sekaligus prompt siap pakai** untuk diberikan ke AI coding agent (Claude Code, Cursor, dsb) agar bisa membangun template aplikasi web Laravel secara konsisten dan aman. Simpan file ini di root repo sebagai `AGENT_PROMPT.md` / `CLAUDE.md` supaya agent selalu punya konteks.

---

## 1. Ringkasan Proyek

Template aplikasi web berbasis **Laravel + SQLite** yang siap dipakai sebagai starter kit untuk aplikasi internal/SaaS kecil-menengah, dengan fitur:

- Multi-user & **multi-tenant** (satu aplikasi, banyak organisasi/perusahaan, data terisolasi)
- **Role & permission** per user (hak akses granular)
- **Menu dinamis** yang otomatis menyesuaikan hak akses user yang login
- Contoh **modul CRUD lengkap** (tambah/edit/hapus/lihat) + **search** + **export Excel (.xlsx)**
- **Responsif mobile** (mobile-first)
- **Default user & data seeder** sudah tersedia saat instalasi
- **Keamanan sebagai prioritas utama** di setiap layer

---

## 2. Tech Stack

| Layer | Pilihan | Alasan |
|---|---|---|
| Backend | Laravel 11.x (PHP 8.2+) | Stabil, ekosistem lengkap |
| Database | SQLite | Ringan, tanpa server DB terpisah, mudah untuk demo/self-host kecil |
| Auth | Laravel Breeze (stack Blade + Livewire) | Sederhana, mudah dipahami AI agent, tidak perlu API terpisah |
| Frontend interaktif | **Livewire 3** + **Alpine.js** | Reaktif tanpa build SPA terpisah, satu bahasa (PHP) untuk logic, mudah di-maintain agent AI |
| Styling | **Tailwind CSS 3** | Utility-first, konsisten, mobile-first by default |
| Role & Permission | `spatie/laravel-permission` | Standar industri, well-documented |
| Export Excel | `maatwebsite/excel` | Standar de-facto Laravel untuk xlsx |
| Icon | `blade-ui-kit/blade-heroicons` | Ringan, konsisten dengan Tailwind |
| Testing | Pest PHP | Sintaks simpel, mudah dibaca agent AI |

> Alternatif jika tim lebih suka SPA penuh: **Inertia.js + Vue 3**. Tapi default rekomendasi adalah **Livewire + Alpine** karena lebih mudah dipahami dan dimodifikasi oleh AI coding agent (satu codebase PHP, minim context-switch antara backend/frontend).

---

## 3. Arsitektur Multi-Tenant

Gunakan pendekatan **single database, shared schema, dengan kolom `tenant_id`** (bukan database terpisah per tenant), karena:
- SQLite lebih cocok untuk 1 file DB, database-per-tenant akan menyulitkan operasional.
- Lebih mudah dipahami dan digenerate agent AI (satu skema, satu migration set).

### Aturan wajib:
1. Semua tabel data (bukan tabel referensi global) **wajib** punya kolom `tenant_id` (foreign key ke tabel `tenants`).
2. Buat **Global Scope** (`TenantScope`) yang otomatis memfilter query berdasarkan `tenant_id` dari user yang login. Terapkan via trait `BelongsToTenant` di setiap model tenant-aware.
3. **Middleware** `EnsureTenantAccess` memvalidasi user hanya bisa mengakses resource milik tenant-nya sendiri (proteksi ganda, jangan hanya andalkan Global Scope).
4. Saat membuat record baru, `tenant_id` diisi otomatis dari `auth()->user()->tenant_id` (via model `booted()` event), **tidak boleh** dikirim dari input form/request.
5. Super Admin (role khusus) bisa lintas tenant, tapi harus eksplisit — tidak ada bypass "diam-diam".

---

## 4. Struktur Database (Migration Utama)

```
tenants
  - id
  - name
  - slug (unique)
  - is_active (boolean, default true)
  - timestamps

users
  - id
  - tenant_id (nullable untuk super admin, FK -> tenants)
  - name
  - email (unique per tenant, gunakan composite unique [tenant_id, email])
  - password (hashed, bcrypt)
  - is_active (boolean, default true)
  - last_login_at
  - timestamps
  - soft deletes

roles (dari spatie/laravel-permission, ditambah kolom tenant_id agar role bisa custom per tenant)
  - id
  - tenant_id (nullable = role global/bawaan sistem)
  - name
  - guard_name

permissions (bawaan spatie, global tidak perlu tenant_id)
  - id
  - name (format: "module.action", contoh: "products.view", "products.create", "products.edit", "products.delete", "products.export")
  - guard_name

model_has_roles / model_has_permissions / role_has_permissions
  - (tabel pivot bawaan spatie)

menus
  - id
  - parent_id (nullable, untuk submenu)
  - label
  - route_name
  - icon
  - permission_name (menu hanya tampil jika user punya permission ini)
  - order
  - is_active
  - timestamps

products  (CONTOH MODUL CRUD)
  - id
  - tenant_id (FK -> tenants)
  - name
  - sku (unique per tenant)
  - category
  - price (decimal)
  - stock (integer)
  - description (text, nullable)
  - is_active (boolean, default true)
  - created_by (FK -> users)
  - timestamps
  - soft deletes

audit_logs  (WAJIB untuk keamanan/traceability)
  - id
  - tenant_id (nullable)
  - user_id (nullable, boleh null jika sistem)
  - action (login, logout, create, update, delete, export, failed_login, dst)
  - model_type
  - model_id
  - old_values (json, nullable)
  - new_values (json, nullable)
  - ip_address
  - user_agent
  - created_at
```

---

## 5. Autentikasi & Otorisasi (RBAC)

- Gunakan Laravel Breeze untuk login/register/reset password/verifikasi email dasar.
- Registrasi publik **dimatikan secara default** (aplikasi internal/B2B) — user baru dibuat oleh Admin Tenant atau Super Admin.
- **Role bawaan** (seed default):
  | Role | Deskripsi |
  |---|---|
  | `super-admin` | Akses penuh lintas tenant, kelola tenant & role global |
  | `tenant-admin` | Admin penuh di dalam tenant-nya (kelola user, role, semua modul) |
  | `manager` | Akses CRUD penuh ke modul operasional, tanpa kelola user |
  | `staff` | Akses terbatas (view + create, tanpa delete), sesuai permission yang diberikan |
- Permission dicek di 3 lapis (defense in depth):
  1. **Middleware route** (`can:products.view`)
  2. **Blade/Livewire component** (`@can('products.edit')`) untuk sembunyikan tombol/menu
  3. **Policy class** per model (`ProductPolicy`) untuk validasi final di level controller/action
- Gunakan **Laravel Policy** untuk setiap model, jangan hanya cek permission string manual di controller.

---

## 6. Sistem Menu Dinamis Berbasis Hak Akses

- Menu disimpan di tabel `menus` (bukan hardcode di Blade), agar mudah dikelola tanpa deploy ulang.
- Buat `MenuService` yang:
  1. Ambil semua menu aktif, urutkan berdasarkan `order`.
  2. Filter menu yang `permission_name`-nya dimiliki user (`auth()->user()->can($menu->permission_name)`).
  3. Susun struktur parent-child (untuk submenu/dropdown).
  4. Cache hasil per user+role (invalidate cache saat role/permission user berubah).
- Sidebar/menu harus **collapsible di mobile** (hamburger menu), gunakan Alpine.js untuk toggle state, tanpa reload halaman.

---

## 7. Contoh Modul Lengkap: CRUD Produk + Search + Export Excel

Modul `Products` menjadi **acuan pola (blueprint)** yang wajib diikuti untuk modul-modul lain di aplikasi ini.

### Fitur wajib per modul CRUD:
1. **List/Index** — tabel data dengan pagination (Livewire component), responsif (di mobile berubah jadi card-list, bukan tabel yang di-scroll horizontal).
2. **Search** — input search real-time (debounce 300ms via Livewire `wire:model.live.debounce.300ms`) yang mencari di kolom relevan (`name`, `sku`, `category`).
3. **Filter** tambahan (contoh: status aktif/nonaktif, kategori) via dropdown.
4. **Sorting** kolom (klik header tabel).
5. **Create/Edit** — form modal atau halaman terpisah, dengan validasi Form Request (`StoreProductRequest`, `UpdateProductRequest`).
6. **Delete** — soft delete, dengan konfirmasi modal (jangan pakai `confirm()` bawaan browser, gunakan modal Alpine.js agar konsisten & mobile-friendly).
7. **Export Excel** — tombol "Export to Excel" yang mengekspor hasil **sesuai filter/search yang sedang aktif** (bukan semua data), menggunakan `maatwebsite/excel`, nama file: `products_export_YYYYMMDD_HHmmss.xlsx`.
8. Semua aksi (create/update/delete/export) tercatat ke `audit_logs`.
9. Otorisasi: setiap aksi dicek lewat `ProductPolicy` (`viewAny`, `view`, `create`, `update`, `delete`, `export`).

### Struktur file untuk modul ini (pola yang harus diikuti modul lain):
```
app/Models/Product.php
app/Policies/ProductPolicy.php
app/Http/Requests/StoreProductRequest.php
app/Http/Requests/UpdateProductRequest.php
app/Livewire/Products/ProductIndex.php
app/Livewire/Products/ProductForm.php
app/Exports/ProductsExport.php
resources/views/livewire/products/index.blade.php
resources/views/livewire/products/form.blade.php
database/factories/ProductFactory.php
database/seeders/ProductSeeder.php
tests/Feature/ProductTest.php
```

---

## 8. Modul Admin: Kelola Tenant, User, dan Hak Akses

Selain modul operasional (contoh: Produk), aplikasi **wajib** menyediakan 3 modul admin berikut sejak awal. Modul ini mengikuti pola CRUD yang sama seperti bagian 7, ditambah aturan akses khusus karena sifatnya sensitif.

### 8.1 Kelola Tenant (`super-admin` only)

Hanya bisa diakses oleh role `super-admin` (lintas tenant). Tidak muncul di menu tenant-admin/manager/staff.

- **List tenant**: nama, slug, jumlah user, status aktif/nonaktif, tanggal dibuat.
- **Create/Edit tenant**: nama, slug (auto-generate dari nama, unique), status aktif.
- **Nonaktifkan tenant** (bukan hapus permanen): tenant nonaktif → semua user di tenant tsb otomatis tidak bisa login (dicek di `Authenticate` listener / event `Login`).
- **Detail tenant**: ringkasan jumlah user per role, jumlah data per modul (opsional, untuk monitoring).
- Saat tenant baru dibuat, otomatis dibuatkan 1 user `tenant-admin` awal (form create tenant menyertakan field nama & email admin awal) beserta role default (`tenant-admin`, `manager`, `staff`) yang di-clone dari role/permission template global.
- File: `app/Livewire/Tenants/TenantIndex.php`, `TenantForm.php`, `app/Policies/TenantPolicy.php` (hanya `super-admin` yang lolos).

### 8.2 Kelola User (`tenant-admin` ke atas, khusus tenant sendiri; `super-admin` lintas tenant)

- **List user**: nama, email, role, status aktif/nonaktif, terakhir login, dengan search (nama/email) dan filter by role.
- **Create user**: nama, email (unique per tenant), password (atau opsi "kirim link set password" via email daripada input manual — lebih aman), pilih role (multi-role diperbolehkan jika dibutuhkan), status aktif.
- **Edit user**: ubah data & role. Ubah password hanya lewat aksi terpisah "Reset Password" (generate token reset, bukan tampilkan/ubah password langsung oleh admin).
- **Nonaktifkan/hapus user** (soft delete): user nonaktif tidak bisa login, sesi aktifnya di-invalidate.
- `tenant-admin` **hanya** bisa mengelola user dalam tenant-nya sendiri (Policy + Global Scope memastikan ini, lihat bagian 3).
- `tenant-admin` **tidak bisa** menaikkan role dirinya sendiri atau user lain menjadi `super-admin` (validasi eksplisit di `UserPolicy::update` / `UserRequest`, jangan hanya andalkan UI).
- Setiap perubahan role/status user tercatat di `audit_logs` dengan detail role lama → role baru.
- File: `app/Livewire/Users/UserIndex.php`, `UserForm.php`, `app/Policies/UserPolicy.php`, `app/Http/Requests/StoreUserRequest.php`, `UpdateUserRequest.php`.

### 8.3 Kelola Role & Hak Akses (`tenant-admin` ke atas)

- **List role**: nama role, jumlah user dengan role tsb, jumlah permission yang dimiliki.
- **Create/Edit role**: nama role custom (selain 4 role default yang tidak boleh dihapus/diubah nama-nya — proteksi eksplisit di kode), lalu pilih permission via **matrix checkbox** yang dikelompokkan per modul (contoh: grup "Produk" berisi checkbox `products.view`, `products.create`, `products.edit`, `products.delete`, `products.export`).
- **Detail role**: lihat daftar user yang memakai role tsb.
- `tenant-admin` hanya bisa membuat/mengedit role **dalam tenant-nya sendiri** (role custom scoped by `tenant_id`); role global bawaan sistem (4 role default) hanya bisa diubah `super-admin`.
- Permission list (`products.view`, dst) sendiri **tidak** bisa ditambah/hapus lewat UI — permission adalah representasi fitur di kode, hanya `super-admin`/developer yang menambah lewat migration/seeder. UI hanya untuk *assign* permission ke role.
- Validasi: role tidak boleh dihapus jika masih dipakai ≥1 user aktif (munculkan pesan error, bukan hapus paksa).
- File: `app/Livewire/Roles/RoleIndex.php`, `RoleForm.php`, `app/Policies/RolePolicy.php`.

### 8.4 Menu untuk modul admin ini

Tambahkan ke `MenuSeeder` (lihat bagian 11):

| Menu | permission_name | Terlihat oleh |
|---|---|---|
| Kelola Tenant | `tenants.manage` | super-admin |
| Kelola User | `users.view` | tenant-admin, super-admin |
| Role & Hak Akses | `roles.view` | tenant-admin, super-admin |

### 8.5 Keamanan tambahan khusus modul admin ini

- Semua aksi di 3 modul ini **wajib** masuk `audit_logs` (perubahan role/permission adalah target umum serangan privilege escalation).
- Tambahkan konfirmasi eksplisit (ketik ulang nama/email) untuk aksi destruktif seperti nonaktifkan tenant atau hapus user, agar tidak ter-klik tidak sengaja.
- Cegah user menghapus/menonaktifkan akunnya sendiri dari modul ini.
- Batasi rate perubahan role sensitif (opsional: notifikasi email ke `super-admin` setiap kali ada user baru diberi role `tenant-admin`).

---

## 9. Dukungan Mobile (Mobile-First)

- Semua layout dibangun **mobile-first** dengan Tailwind (`sm:`, `md:`, `lg:` sebagai breakpoint tambahan, bukan default).
- Sidebar menu menjadi **bottom-sheet / off-canvas drawer** di layar < 768px.
- Tabel data pada layar kecil beralih ke **card layout** (setiap baris jadi card berisi label:value).
- Tombol aksi minimal berukuran 44x44px (standar touch target).
- Form input menggunakan `type` HTML5 yang sesuai (`tel`, `email`, `number`) agar keyboard mobile otomatis menyesuaikan.
- Uji dengan Chrome DevTools device emulation minimal di breakpoint 360px, 768px, 1024px.

---

## 10. Keamanan (Prioritas Utama)

Checklist wajib diimplementasikan:

- [ ] **Password**: hashing bcrypt (default Laravel), minimum 10 karakter, dicek terhadap daftar password umum (`Password::defaults()` dengan `uncompromised()`).
- [ ] **Rate limiting** login (`throttle:login`, max 5 percobaan/menit) + lockout sementara setelah gagal berulang, dicatat ke `audit_logs` sebagai `failed_login`.
- [ ] **CSRF protection** aktif di semua form (bawaan Laravel, jangan dimatikan).
- [ ] **Mass assignment protection**: gunakan `$fillable` eksplisit di setiap model, jangan `$guarded = []`.
- [ ] **SQL Injection**: hanya gunakan Eloquent/Query Builder dengan parameter binding, tidak ada raw query dengan string concat dari input user.
- [ ] **XSS**: gunakan `{{ }}` Blade (auto-escape), hindari `{!! !!}` kecuali untuk konten yang sudah disanitasi eksplisit (gunakan `HTMLPurifier` jika perlu rich text).
- [ ] **Tenant isolation**: double-check di Policy + Global Scope + Middleware (lihat bagian 3).
- [ ] **Authorization**: setiap route terproteksi middleware `auth`, `verified` (jika email verification aktif), dan `can:*` sesuai permission.
- [ ] **File upload** (jika ada): validasi tipe MIME asli (bukan hanya ekstensi), batasi ukuran, simpan di luar `public/` dengan nama file random (UUID), scan tipe konten sebelum simpan.
- [ ] **HTTPS enforced** di production (`URL::forceScheme('https')` + `APP_ENV=production` config).
- [ ] **Security headers**: gunakan middleware untuk set `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Content-Security-Policy`, `Referrer-Policy`.
- [ ] **Session security**: `SESSION_SECURE_COOKIE=true` di production, `SESSION_HTTP_ONLY=true`, regenerasi session ID setelah login.
- [ ] **Environment/secrets**: semua kredensial di `.env`, `.env` masuk `.gitignore`, sediakan `.env.example` tanpa nilai sensitif.
- [ ] **Audit log**: setiap create/update/delete/export/login/logout/failed_login tercatat dengan user, IP, timestamp.
- [ ] **Dependency scanning**: jalankan `composer audit` dan `npm audit` secara berkala.
- [ ] **Error handling**: `APP_DEBUG=false` di production agar stack trace tidak bocor ke user.
- [ ] **2FA (opsional tapi disarankan)**: sediakan hook untuk Two-Factor Authentication (misal via Laravel Fortify) untuk role admin ke atas.
- [ ] **Backup**: skedul backup file SQLite otomatis (`spatie/laravel-backup`) karena seluruh data ada di satu file.

---

## 11. Data Default (Seeder)

Seeder wajib membuat data awal supaya aplikasi langsung bisa dipakai setelah instalasi:

```
Tenant default:
  - name: "Demo Company"
  - slug: "demo"

User default (tenant "Demo Company"):
  - Super Admin  : superadmin@example.com / password: Password123! (tenant_id: null, role: super-admin)
  - Tenant Admin : admin@demo.test        / password: Password123! (role: tenant-admin)
  - Manager      : manager@demo.test      / password: Password123! (role: manager)
  - Staff        : staff@demo.test        / password: Password123! (role: staff)

Permission default: products.view, products.create, products.edit, products.delete, products.export,
                     users.view, users.create, users.edit, users.delete,
                     roles.view, roles.create, roles.edit, roles.delete,
                     tenants.view, tenants.manage (khusus super-admin)

Menu default: Dashboard, Produk, Pengguna, Role & Hak Akses, Pengaturan Tenant (khusus super-admin)

Contoh data Produk: minimal 15 baris dummy (via factory) untuk demo search/export.
```

> **PENTING**: Tampilkan warning jelas di README dan halaman login (mode demo) bahwa password default **wajib diganti** sebelum dipakai di production. Tambahkan command Artisan `php artisan app:force-password-reset` opsional untuk memaksa ganti password saat login pertama.

---

## 12. Struktur Folder (Ringkas)

```
app/
  Http/
    Controllers/
    Requests/
    Middleware/
      EnsureTenantAccess.php
  Livewire/
    Products/
    Users/
    Roles/
  Models/
    Concerns/
      BelongsToTenant.php
    Tenant.php
    User.php
    Product.php
  Policies/
  Services/
    MenuService.php
  Exports/
database/
  migrations/
  seeders/
  factories/
resources/
  views/
    layouts/
      app.blade.php        (layout utama, sidebar + topbar responsif)
    livewire/
    components/
  css/app.css
  js/app.js
routes/
  web.php
tests/
database.sqlite
.env.example
README.md
AGENT_PROMPT.md   <-- file ini
```

---

## 13. Instruksi Langkah demi Langkah untuk AI Coding Agent

Ikuti urutan ini agar hasil konsisten dan tidak ada dependency yang hilang:

1. `laravel new app-name` lalu install Breeze stack Livewire: `composer require laravel/breeze --dev && php artisan breeze:install livewire`.
2. Set `.env` ke `DB_CONNECTION=sqlite`, buat file `database/database.sqlite` kosong.
3. Install package: `spatie/laravel-permission`, `maatwebsite/excel`, `blade-ui-kit/blade-heroicons`, `spatie/laravel-backup` (opsional).
4. Publish & jalankan migration package permission.
5. Buat migration `tenants`, tambahkan kolom `tenant_id` ke `users`, buat migration `menus`, `products`, `audit_logs`.
6. Buat trait `BelongsToTenant` + `TenantScope`, terapkan ke model `Product` (dan model tenant-aware lain).
7. Buat middleware `EnsureTenantAccess`, daftarkan di `bootstrap/app.php`.
8. Buat seeder: `TenantSeeder`, `RolePermissionSeeder`, `UserSeeder`, `MenuSeeder`, `ProductSeeder`. Panggil semua di `DatabaseSeeder`.
9. Buat `MenuService` + komponen Blade `<x-sidebar>` yang memanggilnya, pastikan responsif mobile (Alpine.js untuk toggle).
10. Bangun layout utama `layouts/app.blade.php`: topbar (nama tenant, user, logout), sidebar dinamis, area konten, mobile drawer.
11. Bangun 3 modul admin sesuai bagian 8: **Kelola Tenant** (super-admin only), **Kelola User**, **Kelola Role & Hak Akses** (matrix permission per modul). Ini harus selesai sebelum modul operasional lain, karena modul lain butuh role/permission ini sudah bisa dikelola.
12. Bangun modul `Products` mengikuti pola di bagian 7 (Model → Policy → Requests → Livewire components → Views → Export → Seeder → Test), sebagai contoh blueprint modul operasional.
13. Terapkan security checklist di bagian 10 satu per satu, jangan dilewati — beri perhatian ekstra pada proteksi privilege escalation di modul Kelola User & Role (lihat bagian 8.5).
14. Tulis `README.md` berisi: cara install, cara jalankan (`php artisan serve`), daftar akun default beserta passwordnya, cara membuat modul CRUD baru mengikuti pola modul Produk, dan cara kerja modul admin (Tenant/User/Role).
15. Jalankan `php artisan test` (Pest) pastikan semua test hijau sebelum dianggap selesai, termasuk test isolasi tenant dan test privilege escalation.
16. Jalankan `composer audit` untuk memastikan tidak ada dependency dengan kerentanan diketahui.

---

## 14. Kriteria Penerimaan (Definition of Done)

- [ ] Aplikasi bisa di-install dari nol dengan `composer install && php artisan migrate --seed && php artisan serve` tanpa error.
- [ ] Login dengan 4 akun default berhasil, masing-masing melihat menu yang berbeda sesuai role.
- [ ] User `staff` tidak bisa mengakses menu/route yang bukan haknya (dicoba akses URL langsung → dapat 403, bukan error 500).
- [ ] Modul Produk: create/edit/delete/search/export semuanya berfungsi dan tercatat di `audit_logs`.
- [ ] Export Excel menghasilkan file `.xlsx` valid dan datanya sesuai filter yang aktif saat export.
- [ ] Tampilan diuji baik di layar desktop (≥1024px) maupun mobile (≤414px), sidebar berubah jadi drawer di mobile.
- [ ] Tidak ada data tenant A yang bisa diakses oleh user tenant B (diuji lewat test otomatis).
- [ ] Semua item checklist keamanan di bagian 10 terpenuhi.
- [ ] Modul Kelola Tenant hanya bisa diakses `super-admin`; Kelola User & Role hanya bisa mengelola data tenant sendiri untuk `tenant-admin`.
- [ ] `tenant-admin` tidak bisa menaikkan role dirinya/user lain menjadi `super-admin` (diuji lewat test otomatis).
- [ ] Tidak ada credential/secret yang ter-commit ke repo.

---

## 15. Prompt Siap Pakai (Copy-Paste ke AI Coding Agent)

Gunakan teks di bawah ini sebagai prompt awal ke Claude Code / AI coding agent lain:

```
Buatkan saya template aplikasi web menggunakan Laravel 11 + SQLite dengan spesifikasi berikut,
ikuti dokumen AGENT_PROMPT.md di root repo ini sebagai sumber kebenaran utama:

1. Multi-tenant (single database, kolom tenant_id, isolasi via Global Scope + Policy + Middleware).
2. Multi-user dengan role & permission granular menggunakan spatie/laravel-permission
   (role default: super-admin, tenant-admin, manager, staff).
3. Menu sidebar dinamis dari database, otomatis menyesuaikan hak akses user yang login,
   responsif dan collapsible di mobile (gunakan Alpine.js).
4. Stack: Laravel + Livewire 3 + Alpine.js + Tailwind CSS (mobile-first).
5. Buatkan 1 modul contoh lengkap "Products" dengan CRUD, search real-time, filter, sorting,
   soft delete, dan export Excel (maatwebsite/excel) sesuai hasil filter aktif.
6. Buatkan 3 modul admin bawaan: Kelola Tenant (khusus super-admin), Kelola User, dan
   Kelola Role & Hak Akses (matrix permission per modul), sesuai detail di bagian 8
   dokumen AGENT_PROMPT.md.
7. Seed data default: 1 tenant demo, 4 user (satu per role) dengan password default yang jelas
   didokumentasikan, plus 15 data produk dummy.
8. Terapkan checklist keamanan: rate limiting login, hashing password bcrypt, CSRF, proteksi
   mass-assignment, proteksi XSS/SQL injection, security headers, audit log untuk semua aksi
   penting (termasuk perubahan role/tenant), session security, dan larangan commit file .env.
9. Ikuti struktur folder dan urutan langkah build di bagian 12 dan 13 dokumen AGENT_PROMPT.md.
10. Tulis README.md yang menjelaskan cara install, akun default, dan cara menambah modul CRUD
    baru dengan mengikuti pola modul Products sebagai blueprint.
11. Pastikan semua kriteria di bagian 14 (Definition of Done) terpenuhi sebelum menganggap
    tugas selesai.

Kerjakan bertahap: mulai dari setup project & auth, lalu struktur multi-tenant & RBAC,
lalu sistem menu, kemudian modul admin (Tenant, User, Role & Hak Akses), lalu modul Products,
dan terakhir hardening keamanan + testing.
```

---

*Dokumen ini dirancang agar bisa langsung dipahami AI coding agent tanpa konteks tambahan. Update dokumen ini setiap kali pola arsitektur berubah, agar tetap menjadi single source of truth untuk pengembangan selanjutnya.*
