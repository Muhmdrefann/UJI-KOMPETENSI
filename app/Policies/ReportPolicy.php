<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Report;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReportPolicy
{
    public function view(User $user, Report $report): Response
    {
        $allowed = $user->role === UserRole::SuperAdmin
            || $user->role === UserRole::FacilitiesAdmin
            || $report->reporter_id === $user->id
            || $report->assigned_to === $user->id;

        return $allowed ? Response::allow() : Response::denyAsNotFound();
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }
}
