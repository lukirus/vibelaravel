# VibeLaravel — Laravel Multi-Tenant SaaS Starter Kit

Template aplikasi web berbasis **Laravel + SQLite** dengan fitur multi-tenant, role-based access control (RBAC), menu dinamis, dan contoh modul CRUD lengkap (Products).

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13.x (PHP 8.2+) |
| Database | SQLite |
| Auth | Laravel Breeze (Livewire + Volt) |
| Frontend | Livewire 3 + Alpine.js |
| Styling | Tailwind CSS 3 |
| RBAC | spatie/laravel-permission |
| Export | maatwebsite/excel |
| Icons | blade-ui-kit/blade-heroicons |
| Testing | PHPUnit |

## Fitur Utama

- **Multi-tenant**: Satu database, shared schema dengan kolom `tenant_id`. Isolasi data via Global Scope + Policy + Middleware.
- **4 Role Default**: super-admin, tenant-admin, manager, staff — dengan permission granular (`module.action`).
- **Menu Dinamis**: Menu sidebar dari database, otomatis menyesuaikan hak akses user yang login, dengan caching.
- **Modul Admin Bawaan**:
  - Kelola Tenant (super-admin only)
  - Kelola User (tenant-admin + super-admin)
  - Kelola Role & Hak Akses (matrix permission per modul)
- **Modul CRUD Produk**: Contoh blueprint — list/search/filter/sort, create/edit, soft delete, export Excel sesuai filter aktif.
- **Audit Trail**: Semua aksi penting (create/update/delete/export/login) tercatat di `audit_logs`.
- **Responsif Mobile**: Sidebar menjadi drawer, tabel menjadi card layout di layar kecil.
- **Keamanan**: Rate limiting login, CSRF, XSS protection, security headers, password hashing bcrypt, tenant isolation 3 lapis.

## Cara Install

```bash
# 1. Clone / download repo
git clone <repo-url> vibelaravel
cd vibelaravel

# 2. Install dependencies
composer install
npm install && npm run build

# 3. Setup environment
cp .env.example .env
# Pastikan DB_CONNECTION=sqlite di .env
touch database/database.sqlite

# 4. Generate key & migrate + seed
php artisan key:generate
php artisan migrate --seed

# 5. Jalankan aplikasi
php artisan serve
# Buka http://localhost:8000
```

## Akun Default

| Role | Email | Password | Tenant |
|---|---|---|---|
| **Super Admin** | superadmin@example.com | Password123! | Tanpa tenant (lintas tenant) |
| **Tenant Admin** | admin@demo.test | Password123! | Demo Company |
| **Manager** | manager@demo.test | Password123! | Demo Company |
| **Staff** | staff@demo.test | Password123! | Demo Company |

> ⚠️ **PENTING**: Ganti semua password default sebelum deploy ke production!

## Struktur Folder

```
app/
  Http/
    Middleware/
      EnsureTenantAccess.php    # Validasi user hanya akses tenant-nya
      SecurityHeaders.php       # Security headers (X-Frame-Options, CSP, dll)
  Livewire/
    Products/                   # Contoh modul CRUD (blueprint)
    Tenants/                    # Kelola tenant (super-admin only)
    Users/                      # Kelola user
    Roles/                      # Kelola role & permission
  Models/
    Concerns/
      BelongsToTenant.php       # Trait: auto-set tenant_id + register TenantScope
    Scopes/
      TenantScope.php           # Global Scope filter tenant_id
    Tenant.php, User.php, Product.php, Menu.php, AuditLog.php
  Policies/                     # Policy per model (defense in depth)
  Services/
    MenuService.php             # Ambil menu, filter by permission, cache, build tree
    AuditLogger.php             # Log semua aksi penting ke audit_logs
  Exports/
    ProductsExport.php          # Export Excel dengan filter
```

## Cara Menambah Modul CRUD Baru

Gunakan modul **Products** sebagai blueprint. Berikut langkah-langkahnya:

### 1. Buat Migration

```bash
php artisan make:migration create_invoices_table
```

Pastikan tabel punya kolom `tenant_id` (FK ke `tenants`).

### 2. Buat Model

```php
// app/Models/Invoice.php
#[Fillable(['tenant_id', 'number', 'amount', 'status', ...])]
class Invoice extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;
}
```

### 3. Buat Policy

```bash
php artisan make:policy InvoicePolicy --model=Invoice
```

Implement method: `viewAny`, `view`, `create`, `update`, `delete` dengan pengecekan `$user->can('invoices.xxx')` dan `tenant_id`.

### 4. Tambah Permission

Tambahkan permission di `RolePermissionSeeder`:
```php
'invoices.view', 'invoices.create', 'invoices.edit', 'invoices.delete', 'invoices.export'
```
Assign ke role yang sesuai.

### 5. Buat Livewire Components

- `InvoiceIndex.php` — list dengan search, filter, sort, pagination
- `InvoiceForm.php` — form create/edit
- View: `resources/views/livewire/invoices/index.blade.php` dan `form.blade.php`

Gunakan `TenantScope` otomatis via trait `BelongsToTenant`.

### 6. Tambah Routes

```php
Route::get('invoices', InvoiceIndex::class)->middleware('can:invoices.view')->name('invoices.index');
Route::get('invoices/create', InvoiceForm::class)->middleware('can:invoices.create')->name('invoices.create');
Route::get('invoices/{invoice}/edit', InvoiceForm::class)->middleware('can:invoices.edit')->name('invoices.edit');
```

### 7. Tambah Menu

Tambahkan entry di `MenuSeeder` atau langsung insert ke tabel `menus`.

### 8. Buat Test

```php
class InvoiceTest extends TestCase
{
    use RefreshDatabase;
    // test CRUD, permission, tenant isolation...
}
```

### 9. Tambah Export (Opsional)

Buat class di `app/Exports/` dan route export.

## Arsitektur Multi-Tenant

Pendekatan: **Single database, shared schema, kolom `tenant_id`**.

Isolasi data 3 lapis (defense in depth):
1. **Global Scope** (`TenantScope`) — otomatis filter query WHERE tenant_id = user->tenant_id
2. **Middleware** (`EnsureTenantAccess`) — cek tenant aktif, user aktif
3. **Policy** (`ProductPolicy`, `UserPolicy`, dll) — validasi final di level aksi

Super Admin (role `super-admin`, `tenant_id = null`) bisa lintas tenant — semua scope dan middleware di-skip untuk role ini.

## Role & Permission

| Role | Deskripsi |
|---|---|
| `super-admin` | Akses penuh lintas tenant, kelola tenant & role global |
| `tenant-admin` | Admin penuh dalam tenant (kelola user, role, semua modul) |
| `manager` | CRUD penuh modul operasional, tanpa kelola user |
| `staff` | View + create saja |

Permission format: `module.action` (contoh: `products.view`, `users.create`).

## Keamanan

- Password hashing bcrypt, minimum 10 karakter
- Rate limiting login (5 percobaan/menit)
- CSRF protection di semua form
- Mass assignment protection (`$fillable` eksplisit)
- XSS protection (Blade `{{ }}` auto-escape)
- Security headers: X-Frame-Options, X-Content-Type-Options, Referrer-Policy
- Tenant isolation 3 lapis
- Audit log semua aksi penting
- Soft deletes untuk data

## Testing

```bash
php artisan test
```

Test mencakup:
- Tenant isolation (user tenant A tidak bisa lihat data tenant B)
- Privilege escalation prevention (tenant-admin tidak bisa assign super-admin)
- Permission enforcement (staff tidak bisa akses route admin)
- Inactive tenant/user check

## License

MIT
