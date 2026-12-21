<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class ProfileController extends Controller
{
    //
    public function index()
    {
        $data['page_title'] = 'Profile';
        $data['learner'] = auth()->user();
        return view('profile.show', $data);
    }

    public function demo()
    {
        $data['page_title'] = 'Form Field';
        $data['learner'] = auth()->user();
        return view('profile.demo', $data);
    }

    public function edit(User $profile)
    {
        return response()->json($profile);
    }

    public function update(Request $request)
    {
        $user = User::find($request->user_id);
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:255',
            'password' => 'nullable|min:6|confirmed', 
        ]);
        $updateData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password ? bcrypt($request->password) : $user->password, // ✅ Only update if provided
            'status' => (int) $request->status ?? $user->status, 
        ];

        if ($request->hasFile('profile_photo')) {
            $existingImagePath = User::where('id', $user->id)->value('profile_path');
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath); 
                unlinkFile($fileName, 'user-avatars');
            }
            $updateData['profile_path'] = storeImage($request->file('profile_photo'), 'user-avatars', 'profile_' . time());
        }

        $user->update($updateData);

        return response()->json(['success' => true, 'message' => 'Profile updated successfully']);
    }

    public function deleteImage(Request $request)
    {
        $user = User::find($request->user_id);
        $existingImagePath = User::where('id', $user->id)->value('profile_path');
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath); 
            unlinkFile($fileName, 'user-avatars');
        }
        $user->update(['profile_path' => null]);
        return response()->json(['success' => true, 'message' => 'Profile image deleted successfully']); 
    }

}
