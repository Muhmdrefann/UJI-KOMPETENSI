<?php

namespace App\Enums;

enum ReportStatus: string
{
    case New = 'new';
    case Verified = 'verified';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Rejected = 'rejected';
    case Deferred = 'deferred';
    case Reopened = 'reopened';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::Verified => 'Diverifikasi',
            self::Assigned => 'Ditugaskan',
            self::InProgress => 'Dalam Proses',
            self::Completed => 'Selesai',
            self::Rejected => 'Ditolak',
            self::Deferred => 'Ditunda',
            self::Reopened => 'Dibuka Kembali',
        };
    }
}
