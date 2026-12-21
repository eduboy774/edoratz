<?php

namespace App\Models;

use App\Enums\ProgramMode;
use App\Models\Concerns\LogsStaffChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['title', 'track', 'duration', 'mode', 'intake_date', 'is_open', 'description'])]
class AcademyProgram extends Model
{
    use HasFactory, HasTranslations, LogsStaffChanges;

    public array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'mode' => ProgramMode::class,
            'intake_date' => 'date',
            'is_open' => 'boolean',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(AcademyApplication::class, 'program_id');
    }
}
