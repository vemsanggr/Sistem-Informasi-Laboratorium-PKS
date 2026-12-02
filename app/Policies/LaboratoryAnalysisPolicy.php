<?php

namespace App\Policies;

use App\Models\LaboratoryAnalysis;
use App\Models\User;

class LaboratoryAnalysisPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            User::ROLE_ANALIS_LAB,
            User::ROLE_ASISTEN_LAB,
            User::ROLE_VIEWER,
            User::ROLE_ADMIN_IT
        );
    }

    public function view(User $user, LaboratoryAnalysis $analysis): bool
    {
        if ($user->hasRole(User::ROLE_ASISTEN_LAB, User::ROLE_VIEWER, User::ROLE_ADMIN_IT)) {
            return true;
        }

        return $user->hasRole(User::ROLE_ANALIS_LAB)
            && (int) $analysis->created_by === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_ANALIS_LAB);
    }

    public function update(User $user, LaboratoryAnalysis $analysis): bool
    {
        if ($user->hasRole(User::ROLE_ASISTEN_LAB)) {
            return true;
        }

        return $user->hasRole(User::ROLE_ANALIS_LAB)
            && (int) $analysis->created_by === (int) $user->id
            && $analysis->status === 'draft';
    }

    public function approve(User $user, LaboratoryAnalysis $analysis): bool
    {
        return $user->hasRole(User::ROLE_ASISTEN_LAB)
            && $analysis->status === 'draft';
    }

    public function delete(User $user, LaboratoryAnalysis $analysis): bool
    {
        return false;
    }
}
