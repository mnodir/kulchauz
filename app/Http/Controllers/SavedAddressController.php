<?php

namespace App\Http\Controllers;

use App\Models\SavedAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SavedAddressController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'min:4', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = $request->user();
        $existing = $user->savedAddresses()->where('label', $data['label'])->first();
        if (! $existing && $user->savedAddresses()->count() >= SavedAddress::LIMIT) {
            return response()->json(['message' => 'Ko‘pi bilan '.SavedAddress::LIMIT.' ta manzil saqlash mumkin.'], 422);
        }

        $address = $existing ?? new SavedAddress(['user_id' => $user->id]);
        $address->fill($data)->save();

        return response()->json(['address' => $address->fresh()->toCheckoutArray()], $existing ? 200 : 201);
    }

    public function destroy(Request $request, SavedAddress $savedAddress): JsonResponse
    {
        abort_unless((int) $savedAddress->user_id === (int) $request->user()->id, 404);

        $savedAddress->delete();

        return response()->json(['ok' => true]);
    }
}
