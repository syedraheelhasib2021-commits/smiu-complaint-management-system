<?php

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;

class ComplaintWorkflow
{
    public static function allowed(
        Complaint $complaint
    ): array {

        if ($complaint->isWithdrawn()) {
            return [];
        }

        return match ($complaint->status) {

            ComplaintStatus::Pending => [
                ComplaintStatus::UnderReview,
            ],

            ComplaintStatus::UnderReview => [
                ComplaintStatus::InProgress,
                ComplaintStatus::Resolved,
                ComplaintStatus::Rejected,
            ],

            ComplaintStatus::InProgress => [
                ComplaintStatus::Resolved,
                ComplaintStatus::Rejected,
            ],

            ComplaintStatus::Resolved,
            ComplaintStatus::Rejected => [],

            default => [],
        };
    }

    public static function canTransition(
        Complaint $complaint,
        ComplaintStatus $newStatus
    ): bool {

        return in_array(
            $newStatus,
            self::allowed($complaint),
            true
        );
    }
}