<?php

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'changed_by',
        'event',
        'previous_status',
        'new_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'previous_status' => ComplaintStatus::class,
            'new_status' => ComplaintStatus::class,
        ];
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'changed_by'
        );
    }

    public function eventLabel(): string
    {
        return match ($this->event) {
            'submitted' => 'Complaint Submitted',
            'updated' => 'Complaint Updated',
            'withdrawn' => 'Complaint Withdrawn',
            'status_changed' => 'Status Updated',
            'response_added' => 'Response Added',
            default => 'Complaint Activity',
        };
    }
}