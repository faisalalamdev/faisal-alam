<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly MediaUploader $uploader)
    {
    }

    /**
     * Admin profile page.
     */
    public function index(Request $request): View
    {
        return view('admin.modules.profile.profile', [
            'adminData' => [
                'session' => [
                    'at' => $request->session()->get('admin_signed_in_at'),
                    'remember' => (bool) $request->cookie(auth('admin')->getRecallerName()),
                ],
            ],
        ]);
    }

    /**
     * Update name, email and other details.
     */
    public function update(Request $request): JsonResponse
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($admin->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'title' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $admin->update($data);

        return response()->json(['message' => 'Profile updated', 'user' => $admin->toAdminArray()]);
    }

    /**
     * Upload a new profile photo.
     */
    public function avatar(Request $request): JsonResponse
    {
        $admin = $request->user('admin');
        $request->validate(['image' => ['required', 'string']]);

        $admin->update(['avatar' => $this->uploader->image($request->input('image'), $admin->avatar, 'avatars', 'image', 2 * 1024 * 1024)]);

        return response()->json(['message' => 'Profile photo updated', 'user' => $admin->toAdminArray()]);
    }

    /**
     * Remove the profile photo.
     */
    public function removeAvatar(Request $request): JsonResponse
    {
        $admin = $request->user('admin');
        $this->uploader->delete($admin->avatar);
        $admin->update(['avatar' => null]);

        return response()->json(['message' => 'Profile photo removed', 'user' => $admin->toAdminArray()]);
    }

    /**
     * Change the password.
     */
    public function password(Request $request): JsonResponse
    {
        $admin = $request->user('admin');

        $request->validate([
            'current' => ['required', 'current_password:admin'],
            'newPass' => ['required', 'different:current', Password::min(8)],
            'confirm' => ['required', 'same:newPass'],
        ], [
            'current.current_password' => 'Current password is incorrect.',
            'newPass.different' => 'New password must be different.',
            'confirm.same' => 'Passwords do not match.',
        ]);

        $admin->update(['password' => Hash::make($request->input('newPass'))]);

        return response()->json(['message' => 'Your password has been updated successfully.']);
    }
}
