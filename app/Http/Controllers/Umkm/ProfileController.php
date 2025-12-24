<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $umkm = auth()->user()->umkm;
        return view('umkm.profile.edit', compact('umkm'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $user = auth()->user();
        $umkm = $user->umkm;

        if (!$umkm) {
            $umkm = new Umkm();
            $umkm->user_id = $user->id;
        }

        $umkm->name = $request->name;
        $umkm->description = $request->description;
        $umkm->address = $request->address;

        if ($request->hasFile('logo')) {
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $umkm->logo = $request->file('logo')->store('umkm-logos', 'public');
        }

        $umkm->save();

        return redirect()->route('umkm.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
