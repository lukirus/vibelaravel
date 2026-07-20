# VibeLaravel — Laravel Multi-Tenant SaaS Starter Kit

Dokumen ini adalah **spesifikasi teknis + status implementasi** template aplikasi web Laravel multi-tenant. Simpan di root repo sebagai `AGENT_PROMPT.md` / `CLAUDE.md` supaya AI coding agent selalu punya konteks.

---

## 1. Ringkasan Proyek

Template aplikasi web berbasis **Laravel + SQLite** — starter kit untuk aplikasi internal/SaaS kecil-menengah:

- Multi-user & **multi-tenant** (satu aplikasi, banyak organisasi, data terisolasi)
- **Role & permission** granular per user (RBAC)
- **Menu dinamis** dari database, otomatis filter berdasarkan hak akses
- Contoh **modul CRUD lengkap** (Products) + search + filter + sort + **export Excel (.xlsx)**
- **3 modul admin bawaan**: Kelola Tenant, Kelola User, Kelola Role & Permission
- **Responsif mobile** (tabel → card, sidebar → drawer)
- **Default user & data seeder** — langsung pakai setelah `migrate --seed`
- **Keamanan** defense-in-depth di setiap layer

---

## 2. Tech Stack (Aktual)

| Layer | Pilihan | Versi |
|---|---|---|
| Backend | Laravel | 13.x (PHP 8.2+) |
| Database | SQLite | file-based |
| Auth | Laravel Breeze (Livewire + Volt) | 2.x |
| Frontend interaktif | Livewire + Alpine.js | 3.x |
| Styling | Tailwind CSS | 3.x |
| Role & Permission | spatie/laravel-permission | 6.x |
| Export Excel | maatwebsite/excel | 3.x |
| Icons | blade-ui-kit/blade-heroicons | 2.x |
| Testing | PHPUnit (via Pest wrapper) | 12.x |

---

## 3. Arsitektur Multi-Tenant

**Pendekatan**: Single database, shared schema, kolom `tenant_id` (bukan database-per-tenant).

### Isolasi 3 lapis (defense in depth):

| Lapis | File | Mekanisme |
|---|---|---|
| 1. Global Scope | `app/Models/Scopes/TenantScope.php` | Auto-filter `WHERE tenant_id = user->tenant_id` di semua query |
| 2. Middleware | `app/Http/Middleware/EnsureTenantAccess.php` | Cek user & tenant aktif, logout + redirect jika nonaktif |
| 3. Policy | `app/Policies/*.php` | Validasi final per aksi (viewAny, create, update, delete) |

- Trait `BelongsToTenant` (`app/Models/Concerns/BelongsToTenant.php`) — auto-set `tenant_id` dari `auth()->user()->tenant_id` saat create record
- Super Admin (`tenant_id = null`) bypass semua scope/middleware — akses lintas tenant

---

## 4. Struktur Database

```
tenants         — id, name, slug (unique), is_active, timestamps
users           — id, tenant_id (nullable), name, email, password, is_active,
                  last_login_at, timestamps, soft_deletes
roles           — (spatie) + tenant_id (nullable = global)
permissions     — (spatie) name format: "module.action"
menus           — id, parent_id, label, route_name, icon, permission_name,
                  order, is_active, timestamps
products        — id, tenant_id, name, sku, category, price, stock,
                  description, is_active, created_by, timestamps, soft_deletes
audit_logs      — id, tenant_id, user_id, action, model_type, model_id,
                  old_values (json), new_values (json), ip_address,
                  user_agent, created_at
```

---

## 5. RBAC — Role & Permission

### 4 Role bawaan:

| Role | Tenant | Permission |
|---|---|---|
| `super-admin` | null (global) | Semua — lintas tenant, kelola tenant & role |
| `tenant-admin` | scoped | Semua modul + kelola user & role dalam tenant |
| `manager` | scoped | CRUD produk + export (tanpa kelola user/role) |
| `staff` | scoped | View + create produk saja |

### Permission format: `module.action`

```
products.view / .create / .edit / .delete / .export
users.view / .create / .edit / .delete
roles.view / .create / .edit / .delete
tenants.manage
dashboard.view
```

### Pengecekan 3 lapis:
1. **Route middleware** — `->middleware('can:products.view')`
2. **Blade/Livewire** — `@can('products.edit')`, `auth()->user()->can(...)`
3. **Policy class** — `ProductPolicy`, `UserPolicy`, `RolePolicy`, `TenantPolicy`

---

## 6. Sistem Menu Dinamis

- Tabel `menus` — bukan hardcode Blade
- `MenuService::getMenus()` — ambil semua menu aktif → filter by permission → susun tree parent-child → cache 1 jam per user+permission-hash
- Clear cache: `MenuService::clearCache($userId)`
- Sidebar: `resources/views/components/sidebar.blade.php`, dipanggil dari `layouts/app.blade.php`
- Mobile: hamburger toggle (Alpine.js `x-show`), drawer dengan backdrop overlay

### Menu default (MenuSeeder):

| Label | Route | Permission | Terlihat |
|---|---|---|---|
| Dashboard | `dashboard` | `dashboard.view` | Semua |
| Produk | `products.index` | `products.view` | Semua |
| Pengguna | `users.index` | `users.view` | tenant-admin, super-admin |
| Role & Hak Akses | `roles.index` | `roles.view` | tenant-admin, super-admin |
| Kelola Tenant | `tenants.index` | `tenants.manage` | super-admin |

---

## 7. Modul CRUD: Products (Blueprint)

**Lokasi**:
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

**Fitur**: List/Index (pagination, search real-time debounce 300ms, filter kategori & status, sort kolom, tabel desktop + card mobile), Create/Edit (form halaman terpisah, validasi FormRequest), Delete (soft delete, konfirmasi `wire:confirm`), Export Excel (sesuai filter aktif, `maatwebsite/excel`, nama file `products_export_Ymd_His.xlsx`), Audit log semua aksi.

---

## 8. Modul Admin

### 8.1 Kelola Tenant (`super-admin` only)

| Route | Component | Fungsi |
|---|---|---|
| `GET /tenants` | `TenantIndex` | List: nama, slug, user count, status, tanggal — search & filter |
| `GET /tenants/create` | `TenantForm` | Create: nama, slug (auto), status, + admin name & email |
| `GET /tenants/{tenant}/edit` | `TenantForm` | Edit: nama, slug, status |
| `GET /tenants/{tenant}` | `TenantDetail` | Detail: stats (user, produk), user per role, 5 user terbaru |

- Toggle aktif/nonaktif via `TenantIndex::toggleStatus()` — tenant nonaktif → semua user tidak bisa login
- Create tenant → otomatis buat 1 user `tenant-admin` dengan role `tenant-admin`

### 8.2 Kelola User

| Route | Component | Fungsi |
|---|---|---|
| `GET /users` | `UserIndex` | List: nama, email, role, status, last login — search, filter role & status |
| `GET /users/create` | `UserForm` | Create: nama, email, password, role, status |
| `GET /users/{user}/edit` | `UserForm` | Edit: nama, email, role, status (password tidak diedit langsung) |

- `tenant-admin` hanya lihat/edit user dalam tenant sendiri
- Tidak bisa menaikkan role ke `super-admin` (validasi di Policy + UI)
- Tidak bisa menonaktifkan akun sendiri
- Toggle status via `UserIndex::toggleStatus()`

### 8.3 Kelola Role & Permission

| Route | Component | Fungsi |
|---|---|---|
| `GET /roles` | `RoleIndex` | List: nama role, user count, permission count |
| `GET /roles/create` | `RoleForm` | Create: nama, pilih permission via checkbox matrix per modul |
| `GET /roles/{role}/edit` | `RoleForm` | Edit: nama, permission matrix |

- 4 role default tidak bisa dihapus/diubah nama
- Permission matrix dikelompokkan: Produk, Pengguna, Role, Tenant, Dashboard

---

## 9. UI/UX — Halaman Publik & Auth

### Welcome Page (`/`)
Halaman landing profesional dengan: navbar (logo + "Masuk"), hero section (headline, stats, CTA), 6 feature cards, tech stack bar, terminal install block, footer.

### Login Page (`/login`)
Split-screen layout: **kiri** — dark panel dengan SVG illustration dashboard + gradient orbs + tag fitur, **kanan** — form login dengan demo warning, 4 tombol akun demo (klik = auto-fill email + password), redirect ke `/dashboard` setelah login.

### Authenticated Layout
- Sidebar kiri (dark `bg-gray-900`): logo, tenant info, nav menu dari `MenuService`
- Topbar: hamburger (mobile), page title, tenant name / "Super Admin", user dropdown (profile, logout)
- Main content area dengan status/error alerts
- Mobile: sidebar off-canvas dengan backdrop overlay

> ⚠️ **Jangan import `alpinejs` manual di `resources/js/`.** Livewire 3 sudah bundle & start Alpine sendiri (auto-injected, tanpa perlu `@livewireStyles`/`@livewireScripts`). Import + `Alpine.start()` manual di `bootstrap.js` menyebabkan "Detected multiple instances of Alpine running" — instance kedua bisa merebut binding DOM duluan sehingga `wire:click`/`wire:model` gagal terpasang (klik tombol tidak memicu request apa pun, termasuk pernah membuat tombol Export Excel di Products diam total). `resources/js/bootstrap.js` sudah dihapus karena tidak diperlukan.

---

## 10. Keamanan — Status Implementasi

| Item | Status | Implementasi |
|---|---|---|
| Password bcrypt + hashing | ✅ | `User::$casts`, Breeze default |
| Rate limiting login (5/menit) | ✅ | `LoginForm::ensureIsNotRateLimited()` |
| CSRF protection | ✅ | Laravel default, semua form |
| Mass assignment protection | ✅ | `#[Fillable]` attribute di semua model |
| SQL Injection protection | ✅ | Eloquent + parameter binding only |
| XSS protection | ✅ | Blade `{{ }}` auto-escape |
| Tenant isolation (3 lapis) | ✅ | Global Scope + Middleware + Policy |
| Authorization middleware | ✅ | `can:permission` di semua route |
| Security headers | ✅ | `SecurityHeaders` middleware |
| Session security | ✅ | Regenerate setelah login |
| `.env` in `.gitignore` | ✅ | `.env`, `.env.backup`, `.env.production` |
| Audit log (semua aksi) | ✅ | `AuditLogger` + event listeners (login/logout/failed_login) |
| Error handling (production) | ⚠️ | Set `APP_DEBUG=false` di production |
| File upload protection | N/A | Belum ada fitur upload |
| HTTPS enforcement | ⚠️ | Konfigurasi server/production |
| 2FA | ❌ | Opsional, belum implementasi |
| Dependency scanning | ✅ | `npm audit` (0 vulnerabilities) |
| Backup SQLite | ❌ | Opsional, belum implementasi |

---

## 11. Data Seeder Default

```
Tenant: Demo Company (slug: demo)

Users:
  superadmin@example.com / Password123!  →  super-admin  (tenant: null)
  admin@demo.test        / Password123!  →  tenant-admin (tenant: demo)
  manager@demo.test      / Password123!  →  manager      (tenant: demo)
  staff@demo.test        / Password123!  →  staff        (tenant: demo)

Products: 15 data dummy (via ProductFactory)
Menus: 5 menu (Dashboard, Produk, Pengguna, Role & Hak Akses, Kelola Tenant)
```

> ⚠️ Warning demo mode ditampilkan di halaman login.

---

## 12. Struktur Folder (Aktual)

```
app/
  Http/
    Controllers/Auth/VerifyEmailController.php
    Middleware/
      EnsureTenantAccess.php       # Cek user & tenant aktif
      SecurityHeaders.php          # X-Frame-Options, X-Content-Type-Options, CSP, dll
    Requests/
      StoreProductRequest.php
      UpdateProductRequest.php
  Livewire/
    Actions/Logout.php
    Forms/LoginForm.php            # Rate limiting + autentikasi
    Products/
      ProductIndex.php             # List/search/filter/sort/delete/export
      ProductForm.php              # Create/edit form
    Tenants/
      TenantIndex.php              # List tenant + toggle status
      TenantForm.php               # Create/edit tenant + auto-create admin
      TenantDetail.php             # Detail: stats, user per role, recent users
    Users/
      UserIndex.php                # List user + toggle status
      UserForm.php                 # Create/edit user + role assignment
    Roles/
      RoleIndex.php                # List role
      RoleForm.php                 # Create/edit role + permission matrix
    Pages/Auth/                    # Breeze Volt auth pages
  Models/
    Concerns/BelongsToTenant.php   # Trait: auto-set tenant_id + register TenantScope
    Scopes/TenantScope.php         # Global Scope: WHERE tenant_id = user->tenant_id
    Tenant.php, User.php, Product.php, Menu.php, AuditLog.php
  Policies/
    TenantPolicy.php, UserPolicy.php, RolePolicy.php, ProductPolicy.php
  Services/
    MenuService.php                # Fetch menu, filter by permission, cache, build tree
    AuditLogger.php                # Log semua aksi ke audit_logs
  Exports/ProductsExport.php       # Export Excel sesuai filter
  Providers/
    AppServiceProvider.php         # Event listeners: Login, Failed, Logout → audit log
database/
  migrations/   (10 migration files)
  seeders/      (6 seeder files)
  factories/    (3 factory files)
  database.sqlite
resources/views/
  layouts/
    app.blade.php                  # Layout utama (sidebar + topbar + konten)
    guest.blade.php                # Layout auth (split-screen kiri branding, kanan form)
  components/sidebar.blade.php     # Sidebar menu dinamis + Alpine.js toggle
  livewire/
    products/index.blade.php       # Tabel desktop + card mobile
    products/form.blade.php
    tenants/index.blade.php        # Tabel + card + detail link
    tenants/form.blade.php
    tenants/detail.blade.php       # Halaman detail tenant
    users/index.blade.php
    users/form.blade.php
    roles/index.blade.php
    roles/form.blade.php
    pages/auth/login.blade.php     # Form login + 4 tombol demo account
  dashboard.blade.php              # Dashboard dengan 4 stat cards + welcome
  welcome.blade.php                # Landing page profesional
routes/
  web.php       # Semua route: public, auth, products, users, roles, tenants
  auth.php      # Route auth Breeze (register disabled)
tests/
  Feature/     (ProductTest, TenantTest, Auth/*)
  Unit/        (ExampleTest)
```

---

## 13. Event & Audit Logging

**AppServiceProvider** menangani event Laravel:

| Event | Listener | Log |
|---|---|---|
| `Illuminate\Auth\Events\Login` | AuditLogger + update `last_login_at` | `login` |
| `Illuminate\Auth\Events\Failed` | AuditLogger | `failed_login` + email |
| `Illuminate\Auth\Events\Logout` | AuditLogger | `logout` |

**AuditLogger** juga dipanggil langsung di semua aksi CRUD (create, update, delete, activate, deactivate, export) di ProductIndex, UserIndex, TenantIndex, TenantForm, ProductsExport.

---

## 14. Testing

**37 tests, 95 assertions, all passing.**

```bash
php artisan test                    # Run semua test
php artisan test --filter=Tenant    # Filter spesifik
```

Cakupan test:
- Tenant isolation (user tenant A tidak lihat data tenant B)
- Privilege escalation (tenant-admin tidak bisa assign super-admin)
- Permission enforcement (staff tidak bisa akses route admin → 403)
- Inactive tenant/user tidak bisa login
- Registration disabled (404)
- Auth flows (login, logout, password reset)
- Products CRUD

---

## 15. Kriteria Penerimaan (Definition of Done)

- [x] `composer install && npm install && npm run build && php artisan migrate --seed && php artisan serve` tanpa error
- [x] Login 4 akun default berhasil, menu berbeda per role
- [x] Staff akses URL admin langsung → 403
- [x] Produk: create/edit/delete/search/export berfungsi + tercatat di audit_logs
- [x] Export Excel valid, data sesuai filter aktif
- [x] Tampilan responsif desktop & mobile (sidebar drawer, card table)
- [x] Data tenant A tidak bisa diakses tenant B (test otomatis)
- [x] tenant-admin tidak bisa naikkan ke super-admin (test otomatis)
- [x] Security headers, rate limiting, CSRF, XSS protection aktif
- [x] `.env` tidak ter-commit (di `.gitignore`)
- [x] 37 tests passing
- [x] Halaman depan profesional (welcome page)
- [x] Halaman login split-screen dengan demo quick-fill
- [x] Registrasi publik dimatikan (404)
- [x] Demo warning di halaman login

---

## 16. Cara Menambah Modul CRUD Baru

Gunakan modul **Products** sebagai blueprint:

1. **Migration** — `php artisan make:migration create_invoices_table` (pastikan ada `tenant_id`)
2. **Model** — `#[Fillable([...])]` + trait `BelongsToTenant` + `SoftDeletes`
3. **Policy** — `php artisan make:policy InvoicePolicy --model=Invoice`, implement `viewAny`, `view`, `create`, `update`, `delete`
4. **Permission** — tambahkan di `RolePermissionSeeder` (`invoices.view`, `.create`, `.edit`, `.delete`, `.export`), assign ke role
5. **Livewire Components** — `InvoiceIndex` (list + search + filter + sort + pagination) + `InvoiceForm` (create/edit)
6. **Views** — `resources/views/livewire/invoices/index.blade.php` + `form.blade.php`
7. **Routes** — daftarkan di `web.php` dengan middleware `auth` + `can:invoices.xxx`
8. **Menu** — tambahkan entry di `MenuSeeder`
9. **Export (opsional)** — pola export Excel, ikuti `ProductsExport` sebagai template:
   - `app/Exports/{Modul}Export.php` — implement `FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles`; constructor menerima filter aktif (search/kategori/status dll), method `query()` re-apply filter yang sama seperti di Livewire index, `logExport()` untuk audit log
   - Route `GET {modul}/export` di `web.php` (didaftarkan **sebelum** route `{modul}/{id}` bila ada potensi konflik path) — cek `can:{modul}.export`, instantiate export class dari `request()` query params, panggil `logExport()`, return `Excel::download($export, "{modul}_export_" . now()->format('Ymd_His') . '.xlsx')`
   - Di Livewire `{Modul}Index`, method `exportExcel()` — cek permission, lalu `$this->redirect(route('{modul}.export') . '?' . http_build_query([...filter aktif...]), navigate: false)` — **wajib `navigate: false`**, karena `navigate: true` membuat Livewire fetch URL via SPA (akan gagal untuk response binary/file)
   - Tombol di Blade: `<button wire:click="exportExcel">` di dalam `@can('{modul}.export')`
10. **Test** — buat `tests/Feature/InvoiceTest.php`

---

*Terakhir diupdate: Juli 2026. Update dokumen ini setiap kali arsitektur berubah.*
