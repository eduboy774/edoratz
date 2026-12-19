<?php

namespace App\Models;

use App\Enums\EnquiryStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id', 'service_id', 'name', 'phone', 'email', 'message', 'status', 'notes', 'assigned_to',
    'source_page', 'ip',
])]
class Enquiry extends Model
{
    use HasFactory;

    protected $attributes = ['status' => 'new'];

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
