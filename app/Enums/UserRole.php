<?php

namespace App\Enums;

enum UserRole: string
{
    case Student = 'student';
    case TeacherStaff = 'teacher_staff';
    case FacilitiesAdmin = 'facilities_admin';
    case Technician = 'technician';
    case Principal = 'principal';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Siswa',
            self::TeacherStaff => 'Guru/Staf',
            self::FacilitiesAdmin => 'Admin Sarpras',
            self::Technician => 'Teknisi',
            self::Principal => 'Kepala Sekolah',
            self::SuperAdmin => 'Super Admin',
        };
    }

    public function canManageReports(): bool
    {
        return in_array($this, [self::FacilitiesAdmin, self::SuperAdmin], true);
    }

    public function canViewDashboard(): bool
    {
        return $this->canManageReports() || $this === self::Principal;
    }
}
