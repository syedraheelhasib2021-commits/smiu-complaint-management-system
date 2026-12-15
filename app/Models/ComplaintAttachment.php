<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'original_name',
        'path',
        'mime_type',
        'size',
    ];

    protected $hidden = [
        'path',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function formattedSize(): string
    {
        if ($this->size >= 1048576) {
            return number_format(
                $this->size / 1048576,
                2
            ) . ' MB';
        }

        if ($this->size >= 1024) {
            return number_format(
                $this->size / 1024,
                2
            ) . ' KB';
        }

        return $this->size . ' bytes';
    }
}