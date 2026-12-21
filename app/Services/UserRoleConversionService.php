<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserRoleConversionService
{
    private const ADMIN_ROLES = ['super_admin', 'admin', 'manager'];

    private const LEARNER_TYPES = [
        0 => 'External Contractors',
        1 => 'Salaried Employees',
        2 => 'Hourly Employees',
        3 => 'Internal Contractors',
    ];

    public function moveToAdmin(User $user, User $actor, string $role, array $groups = []): string
    {
        $this->assertSuperAdminActor($actor);
        $this->assertNotProtectedUser($user, $actor);

        if (!$user->hasRole('learner')) {
            throw new InvalidArgumentException('This user is not a learner.');
        }

        if ($user->hasRole('super_admin')) {
            throw new InvalidArgumentException('Cannot change role for a super admin.');
        }

        if (!in_array($role, self::ADMIN_ROLES, true)) {
            throw new InvalidArgumentException('Please select a valid admin role.');
        }

        if ($role === 'manager' && empty($groups)) {
            throw new InvalidArgumentException('Please select at least one group for the Manager role.');
        }

        DB::transaction(function () use ($user, $role, $groups) {
            $user->syncRoles([$role]);

            if ($role === 'manager') {
                $user->group_managers()->sync($groups);
            } else {
                $user->group_managers()->detach();
            }

            $this->forgetPermissionCache();
        });

        $roleTitle = Role::where('name', $role)->value('title') ?? $role;

        return "User has been moved to {$roleTitle}. Their learning history has been preserved.";
    }

    public function moveToLearner(User $user, User $actor, int $learnerType): string
    {
        $this->assertSuperAdminActor($actor);
        $this->assertNotProtectedUser($user, $actor);

        if ($user->hasRole('super_admin')) {
            throw new InvalidArgumentException('Cannot move a super admin to learner.');
        }

        if ($user->hasRole('learner') && !$user->hasAnyRole([
            'admin',
            'manager',
            'scheduling_admin',
            'scheduling_manager',
            'scheduling_clerk',
        ])) {
            throw new InvalidArgumentException('This user is already a learner.');
        }

        if (!array_key_exists($learnerType, self::LEARNER_TYPES)) {
            throw new InvalidArgumentException('Please select a valid learner type.');
        }

        $this->assertValidEmailForLearner($user);

        DB::transaction(function () use ($user, $learnerType) {
            $user->syncRoles(['learner']);

            // External (0) / Internal (3): keep existing company_id; otherwise clear it.
            $companyId = in_array($learnerType, [0, 3], true)
                ? $user->company_id
                : null;

            $user->update([
                'learner_type' => $learnerType,
                'company_id' => $companyId,
            ]);
            $user->group_managers()->detach();
            $this->forgetPermissionCache();
        });

        $typeLabel = self::LEARNER_TYPES[$learnerType];

        return "User has been moved to Learner ({$typeLabel}). Their activity history has been preserved.";
    }

    private function assertSuperAdminActor(User $actor): void
    {
        if (!$actor->hasRole('super_admin')) {
            throw new InvalidArgumentException('Only a super admin can perform this action.');
        }
    }

    private function assertNotProtectedUser(User $user, User $actor): void
    {
        if ((int) $user->id === 1) {
            throw new InvalidArgumentException('This user cannot be converted.');
        }

        if ((int) $user->id === (int) $actor->id) {
            throw new InvalidArgumentException('You cannot convert your own account.');
        }
    }

    private function assertValidEmailForLearner(User $user): void
    {
        $email = trim((string) $user->email);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A valid email address is required before moving to learner.');
        }

        if (str_ends_with(strtolower($email), '@learner.com')) {
            throw new InvalidArgumentException('This user has a placeholder learner email. Please set a real email before moving to learner.');
        }
    }

    private function forgetPermissionCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
