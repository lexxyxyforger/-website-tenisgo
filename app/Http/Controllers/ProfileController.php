<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', '✅ Password berhasil diubah.');
    }

    // ── Payment Method ─────────────────────────────────────────────────────────

    public function payment()
    {
        $user = auth()->user();
        return view('profile.payment', compact('user'));
    }

    public function updatePayment(Request $request)
    {
        $request->validate([
            'preferred_payment' => 'required|string|max:50',
        ]);

        auth()->user()->update([
            'preferred_payment' => $request->preferred_payment,
        ]);

        return back()->with('success', 'Metode pembayaran berhasil disimpan.');
    }

    // ── Static Pages ───────────────────────────────────────────────────────────

    public function help()
    {
        return view('profile.help');
    }

    public function about()
    {
        return view('profile.about');
    }

    public function destroy(Request $request)
    {
        $request->validate(['password' => 'required']);
        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        auth()->logout();
        $user->delete();
        $request->session()->invalidate();

        return redirect('/');
    }
}
