<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\PermissionRegistrar;

class ImpersonateController extends Controller
{
    public function loginAsLearner(User $user)
    {
        abort_unless(auth()->user()->canImpersonate(), 403);

        abort_unless($user->hasRole('learner'), 403);

        app(PermissionRegistrar::class)->forgetCachedPermissions();


        auth()->user()->impersonate($user);
        auth()->user()->refresh();

        return redirect()->route('learner.dashboard');
    }

    public function loginAsUser(User $user)
    {
        abort_unless(auth()->user()->canImpersonate(), 403);

        abort_unless($user->hasRole('admin') || $user->hasRole('manager'), 403);

        app(PermissionRegistrar::class)->forgetCachedPermissions();


        auth()->user()->impersonate($user);
        auth()->user()->refresh();

        return redirect()->route('admin.dashboard');
    }

    public function exit()
    {
        abort_unless(auth()->user()->isImpersonated(), 403);

        app(PermissionRegistrar::class)->forgetCachedPermissions();


        auth()->user()->leaveImpersonation();

        auth()->user()->refresh();

        return redirect()->route('admin.dashboard');
    }
}
