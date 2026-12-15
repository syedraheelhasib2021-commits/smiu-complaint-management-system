<?php

namespace App\Models;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'tracking_id',
        'title',
        'description',
        'priority',
        'status',
        'withdrawn_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ComplaintStatus::class,
            'priority' => ComplaintPriority::class,
            'withdrawn_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(
            ComplaintAttachment::class
        );
    }

    public function responses(): HasMany
    {
        return $this->hasMany(
            ComplaintResponse::class
        )->orderBy('created_at')
         ->orderBy('id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(
            ComplaintStatusHistory::class
        )->orderBy('created_at')
         ->orderBy('id');
    }

    public function scopeNotWithdrawn(
        Builder $query
    ): Builder {
        return $query->whereNull('withdrawn_at');
    }

    public function scopeWithdrawn(
        Builder $query
    ): Builder {
        return $query->whereNotNull('withdrawn_at');
    }

    public function isWithdrawn(): bool
    {
        return $this->withdrawn_at !== null;
    }

    public function isEditable(): bool
    {
        return !$this->isWithdrawn()
            && $this->status === ComplaintStatus::Pending;
    }

    public function isWithdrawable(): bool
    {
        return $this->isEditable();
    }

    public static function generateTrackingId(): string
    {
        do {
            $trackingId = 'SMIU-'
                . now()->format('Y')
                . '-'
                . strtoupper(bin2hex(random_bytes(6)));

        } while (
            self::where('tracking_id', $trackingId)
                ->exists()
        );

        return $trackingId;
    }
}