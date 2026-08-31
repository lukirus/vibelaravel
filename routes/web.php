<?php

use App\Exports\ProductsExport;
use App\Livewire\Dashboard;
use App\Livewire\News\NewsForm;
use App\Livewire\News\NewsIndex;
use App\Livewire\Products\ProductForm;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Roles\RoleForm;
use App\Livewire\Roles\RoleIndex;
use App\Livewire\Tenants\TenantDetail;
use App\Livewire\Tenants\TenantForm;
use App\Livewire\Tenants\TenantIndex;
use App\Livewire\Users\UserForm;
use App\Livewire\Users\UserIndex;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

// Welcome page
Route::view('/', 'welcome');

// Authenticated & verified routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    // Profile
    Route::view('profile', 'profile')->name('profile');

    // Products (example CRUD module)
    Route::get('products', ProductIndex::class)
        ->middleware('can:products.view')
        ->name('products.index');
    Route::get('products/create', ProductForm::class)
        ->middleware('can:products.create')
        ->name('products.create');
    Route::get('products/{product}/edit', ProductForm::class)
        ->middleware('can:products.edit')
        ->name('products.edit');
    Route::get('products/export', function () {
        if (! auth()->user()->can('products.export')) {
            abort(403);
        }

        $export = new ProductsExport(
            search: request('search', ''),
            categoryFilter: request('category', ''),
            statusFilter: request('status', ''),
        );
        $export->logExport();

        return Excel::download(
            $export,
            'products_export_' . now()->format('Ymd_His') . '.xlsx'
        );
    })->middleware('can:products.export')->name('products.export');

    // News
    Route::get('news', NewsIndex::class)
        ->middleware('can:news.view')
        ->name('news.index');
    Route::get('news/create', NewsForm::class)
        ->middleware('can:news.create')
        ->name('news.create');
    Route::get('news/{news}/edit', NewsForm::class)
        ->middleware('can:news.edit')
        ->name('news.edit');

    // User Management
    Route::get('users', UserIndex::class)
        ->middleware('can:users.view')
        ->name('users.index');
    Route::get('users/create', UserForm::class)
        ->middleware('can:users.create')
        ->name('users.create');
    Route::get('users/{user}/edit', UserForm::class)
        ->middleware('can:users.edit')
        ->name('users.edit');

    // Role & Permission Management
    Route::get('roles', RoleIndex::class)
        ->middleware('can:roles.view')
        ->name('roles.index');
    Route::get('roles/create', RoleForm::class)
        ->middleware('can:roles.create')
        ->name('roles.create');
    Route::get('roles/{role}/edit', RoleForm::class)
        ->middleware('can:roles.edit')
        ->name('roles.edit');

    // Tenant Management (super-admin only)
    Route::get('tenants', TenantIndex::class)
        ->middleware('can:tenants.manage')
        ->name('tenants.index');
    Route::get('tenants/create', TenantForm::class)
        ->middleware('can:tenants.manage')
        ->name('tenants.create');
    Route::get('tenants/{tenant}/edit', TenantForm::class)
        ->middleware('can:tenants.manage')
        ->name('tenants.edit');
    Route::get('tenants/{tenant}', TenantDetail::class)
        ->middleware('can:tenants.manage')
        ->name('tenants.show');
});

require __DIR__.'/auth.php';
