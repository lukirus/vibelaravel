<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['tenant_id', 'title', 'content', 'news_date', 'sender', 'is_active', 'created_by'])]
class News extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'news_date' => 'date',
        ];
    }
}
