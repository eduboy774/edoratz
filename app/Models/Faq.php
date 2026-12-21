<?php

namespace App\Models;

use App\Models\Concerns\LogsStaffChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['company_id', 'question', 'answer', 'sort_order'])]
class Faq extends Model
{
    use HasFactory, HasTranslations, LogsStaffChanges;

    public array $translatable = ['question', 'answer'];

    /** Empty for questions about the whole group. */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
