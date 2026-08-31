<?php

namespace App\Livewire\News;

use App\Models\News;
use App\Services\AuditLogger;
use Livewire\Component;
use Livewire\WithPagination;

class NewsIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $sortField = 'news_date';
    public string $sortDirection = 'desc';

    public function mount(): void
    {
        if (! auth()->user()->can('news.view')) {
            abort(403);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function delete(News $news): void
    {
        if (! auth()->user()->can('news.delete')) {
            abort(403);
        }

        AuditLogger::log('news_delete', News::class, $news->id, [
            'title' => $news->title,
        ]);

        $news->delete();

        session()->flash('status', "Berita '{$news->title}' berhasil dihapus.");
    }

    public function toggleStatus(News $news): void
    {
        if (! auth()->user()->can('news.edit')) {
            abort(403);
        }

        $oldData = $news->only(['is_active']);
        $news->update(['is_active' => ! $news->is_active]);

        AuditLogger::log('news_update', News::class, $news->id, $oldData, $news->only(['is_active']));
    }

    public function render()
    {
        $news = News::query()
            ->when($this->search, fn ($q) => $q->where(function ($sq) {
                $sq->where('title', 'like', "%{$this->search}%")
                   ->orWhere('sender', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.news.index', [
            'news' => $news,
        ])->layout('layouts.app', ['header' => 'News']);
    }
}
