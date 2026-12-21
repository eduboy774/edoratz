<?php

namespace App\Models;

use App\Models\Concerns\LogsStaffChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['company_id', 'title', 'description', 'sort_order', 'is_active'])]
class Service extends Model
{
    use HasFactory, HasTranslations, LogsStaffChanges;

    public array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
