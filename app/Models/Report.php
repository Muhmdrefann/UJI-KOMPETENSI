<?php

namespace App\Models;

use App\Enums\ReporterUrgency;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    protected $fillable = [
        'ticket_number',
        'reporter_id',
        'category_id',
        'location',
        'title',
        'description',
        'reporter_urgency',
        'priority',
        'status',
        'is_anonymous',
        'assigned_to',
        'due_at',
        'completed_at',
        'reporter_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'reporter_urgency' => ReporterUrgency::class,
            'priority' => ReportPriority::class,
            'status' => ReportStatus::class,
            'is_anonymous' => 'boolean',
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
            'reporter_confirmed_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FacilityCategory::class, 'category_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ReportEvent::class);
    }

    public function rating(): HasOne
    {
        return $this->hasOne(ReportRating::class);
    }
}
