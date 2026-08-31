<?php

namespace App\Livewire;

use App\Models\News;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Dashboard extends Component
{
    public function render()
    {
        $now = now();

        $newsThisMonth = News::whereYear('news_date', $now->year)
            ->whereMonth('news_date', $now->month)
            ->count();

        $monthlyCounts = News::whereYear('news_date', $now->year)
            ->pluck('news_date')
            ->countBy(fn ($date) => $date->month);

        $newsPerMonth = collect(range(1, 12))
            ->map(fn ($month) => (int) ($monthlyCounts[$month] ?? 0))
            ->values()
            ->all();

        return view('livewire.dashboard', [
            'productCount' => Product::count(),
            'userCount' => User::count(),
            'tenantCount' => Tenant::count(),
            'roleCount' => Role::count(),
            'newsThisMonth' => $newsThisMonth,
            'newsPerMonth' => $newsPerMonth,
            'currentYear' => $now->year,
        ])->layout('layouts.app', ['header' => 'Dashboard']);
    }
}
