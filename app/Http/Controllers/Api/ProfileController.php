<?php

namespace App\Http\Controllers\Api;

use App\Rules\BelarusPhone;
use App\Rules\RealEmail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController
{
    public function update(Request $request)
    {
        $user = $request->user();
        $request->merge(['phone' => BelarusPhone::normalize($request->input('phone'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', new RealEmail, 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', new BelarusPhone],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($data);

        return response()->json([
            'message' => 'Профиль сохранён',
            'user' => $user->fresh(),
        ]);
    }
}
