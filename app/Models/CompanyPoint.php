<?php

namespace App\Models;

use App\Models\Concerns\LogsStaffChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

/** A "why choose us" item on a company page. */
#[Fillable(['company_id', 'title', 'text', 'sort_order'])]
class CompanyPoint extends Model
{
    use HasFactory, HasTranslations, LogsStaffChanges;

    public array $translatable = ['title', 'text'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
