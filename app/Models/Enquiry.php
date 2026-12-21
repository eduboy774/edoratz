<?php

namespace App\Models;

use App\Enums\EnquiryStatus;
use App\Enums\Role;
use App\Models\Concerns\LogsFollowUp;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id', 'service_id', 'name', 'phone', 'email', 'message', 'status', 'notes', 'assigned_to',
    'source_page', 'ip',
])]
class Enquiry extends Model
{
    use HasFactory, LogsFollowUp;

    public const KEEP_MONTHS = 24;

    protected $attributes = ['status' => 'new'];

    /** Company managers get only the enquiries of their own companies. */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if (! $user->hasRole(Role::SuperAdmin)) {
            $query->whereIn('company_id', $user->hasRole(Role::CompanyManager) ? $user->companies()->pluck('companies.id') : []);
        }
    }

    /** Old enough to delete, as the privacy policy says (NF-06). */
    #[Scope]
    protected function expired(Builder $query): void
    {
        $query->where('created_at', '<', now()->subMonths(self::KEEP_MONTHS));
    }

    protected function casts(): array
    {
        return ['status' => EnquiryStatus::class];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
