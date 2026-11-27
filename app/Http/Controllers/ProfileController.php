<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Ism maydonini to‘ldiring.',
            'profile_photo.image' => 'Profil rasmi rasm fayli bo‘lishi kerak.',
            'profile_photo.mimes' => 'Rasm JPG, PNG yoki WEBP formatida bo‘lishi kerak.',
            'profile_photo.max' => 'Rasm hajmi 2 MB dan oshmasligi kerak.',
        ]);

        $user = $request->user();
        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;

        if ($request->hasFile('profile_photo')) {
            $oldPhoto = $user->profile_photo;
            $newPhoto = $request->file('profile_photo')->store('profile-photos', 'public');

            $user->profile_photo = $newPhoto;

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profil muvaffaqiyatli saqlandi.',
                'user' => [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'profile_photo_url' => $user->profile_photo
                        ? Storage::disk('public')->url($user->profile_photo)
                        : null,
                ],
            ]);
        }

        return Redirect::route('home')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}