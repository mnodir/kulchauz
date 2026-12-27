<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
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
        if ($request->has('phone')) {
            $phone = $validated['phone'] ?? null;
            $key = User::phoneKey($phone);
            if ($key === '' || $key === '998') {
                $phone = null;
            } elseif ($key !== User::phoneKey($user->phone)) {
                if (strlen($key) < 12) {
                    throw ValidationException::withMessages(['phone' => 'Telefon raqamni to‘liq kiriting.']);
                }
                $isTaken = User::withPhone($phone)->contains(fn (User $other): bool => $other->id !== $user->id && ! $other->is_courier);
                if ($isTaken) {
                    throw ValidationException::withMessages(['phone' => 'Bu telefon raqam boshqa hisobga biriktirilgan.']);
                }
            }
            $user->phone = $phone;
        }

        if ($request->hasFile('profile_photo')) {
            $oldPhoto = $user->profile_photo;
            $newPhoto = app(ImageOptimizer::class)->store($request->file('profile_photo'), 'profile-photos', 512);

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
