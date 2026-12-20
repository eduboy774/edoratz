<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Models\Concerns\LogsFollowUp;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'program_id', 'full_name', 'phone', 'email', 'gender', 'region', 'institution', 'course', 'graduation_year',
    'motivation', 'cv_path', 'status', 'notes',
])]
class AcademyApplication extends Model
{
    use HasFactory, LogsFollowUp;

    protected $attributes = ['status' => 'received'];

    protected function casts(): array
    {
        return ['status' => ApplicationStatus::class];
    }

    protected static function booted(): void
    {
        static::creating(function (self $application) {
            $application->reference ??= static::nextReference();
        });

        // The CV goes with the application, but only once the deletion is certain
        static::deleted(function (self $application) {
            DB::afterCommit(fn () => Storage::disk('cvs')->delete($application->cv_path));
        });
    }

    /**
     * EA-2027-0012: numbered from 0001 each year (FR-17).
     * The column is unique, so if two applications arrive at the same moment the second insert fails.
     * AcademyController catches that and tries again.
     */
    public static function nextReference(): string
    {
        $prefix = 'EA-'.now()->year.'-';

        $last = static::where('reference', 'like', $prefix.'%')
            ->orderByRaw('length(reference) desc')
            ->orderByDesc('reference')
            ->value('reference');

        $number = $last ? (int) substr($last, strlen($prefix)) : 0;

        return $prefix.str_pad((string) ($number + 1), 4, '0', STR_PAD_LEFT);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(AcademyProgram::class, 'program_id');
    }
}
