<?php

namespace App\Livewire\News;

use App\Models\News;
use App\Services\AuditLogger;
use Livewire\Component;

class NewsForm extends Component
{
    public ?News $news = null;
    public string $title = '';
    public string $content = '';
    public string $news_date = '';
    public string $sender = '';
    public bool $is_active = true;
    public bool $isEditing = false;

    public function mount(?News $news = null): void
    {
        if (! auth()->user()->can('news.create') && ! auth()->user()->can('news.edit')) {
            abort(403);
        }

        if ($news?->exists) {
            $this->news = $news;
            $this->title = $news->title;
            $this->content = $news->content;
            $this->news_date = $news->news_date->format('Y-m-d');
            $this->sender = $news->sender;
            $this->is_active = $news->is_active;
            $this->isEditing = true;
        } else {
            $this->news_date = now()->format('Y-m-d');
        }
    }

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'news_date' => 'required|date',
            'sender' => 'required|string|max:255',
            'is_active' => 'boolean',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'news_date' => $this->news_date,
            'sender' => $this->sender,
            'is_active' => $this->is_active,
        ];

        if ($this->news) {
            $oldData = $this->news->only(['title', 'news_date', 'sender', 'is_active']);
            $this->news->update($data);

            AuditLogger::log('news_update', News::class, $this->news->id, $oldData, $data);

            session()->flash('status', 'Berita berhasil diperbarui.');
        } else {
            $data['created_by'] = auth()->id();
            $news = News::create($data);

            AuditLogger::log('news_create', News::class, $news->id, null, $data);

            session()->flash('status', 'Berita baru berhasil dibuat.');
        }

        $this->redirect(route('news.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.news.form')->layout('layouts.app', [
            'header' => $this->isEditing ? 'Edit Berita' : 'Tambah Berita',
        ]);
    }
}
