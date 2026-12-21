<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleToggleController extends Controller
{
    public function toggleLearnerMode()
    {
        $user = Auth::user();

       //If NOT currently impersonating, verify they are staff
        if (!session()->has('impersonating_learner') && !auth()->user()->isImpersonated()) {
            if (!$user->hasAnyRole(['admin', 'super_admin', 'manager'])) {
                abort(403, 'Unauthorized');
            }

            // Get the role, replace underscores with spaces, then capitalize
            $rawRole = $user->getRoleNames()->first(); 
            $formattedRole = ucwords(str_replace('_', ' ', $rawRole));

            session()->put('impersonating_learner', true);
            session()->put('original_role_name', $formattedRole); 
            
            return redirect()->route('learner.dashboard');
        }

        //If already impersonating, stop it and clear session
        session()->forget(['impersonating_learner', 'original_role_name']);
        
        return redirect()->route('admin.dashboard');
    }
}
