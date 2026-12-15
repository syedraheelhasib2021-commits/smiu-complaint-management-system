<?php

namespace App\Enums;

enum ComplaintStatus: string
{
    case Pending = 'pending';
    case UnderReview = 'under_review';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::UnderReview => 'Under Review',
            self::InProgress => 'In Progress',
            self::Resolved => 'Resolved',
            self::Rejected => 'Rejected',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'text-bg-warning',
            self::UnderReview => 'text-bg-info',
            self::InProgress => 'text-bg-primary',
            self::Resolved => 'text-bg-success',
            self::Rejected => 'text-bg-danger',
        };
    }

    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [
                self::UnderReview,
            ],

            self::UnderReview => [
                self::InProgress,
                self::Rejected,
            ],

            self::InProgress => [
                self::Resolved,
            ],

            self::Resolved,
            self::Rejected => [],
        };
    }

    public function canTransitionTo(self $status): bool
    {
        return in_array(
            $status,
            $this->allowedTransitions(),
            true
        );
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}