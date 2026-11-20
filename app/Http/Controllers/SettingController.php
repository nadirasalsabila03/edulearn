<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk administrator.');
        }
    }

    // HALAMAN PENGATURAN
    public function index()
    {
        $this->checkAdmin();

        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([
                'app_name' => 'EduLearn',
                'app_description' => 'Platform pembelajaran online',
                'academic_year' => '2026/2027',
                'quiz_duration' => 5,
            ]);
        }

        return view('admin-pengaturan', compact('setting'));
    }

    // SIMPAN PENGATURAN
    public function update(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string|max:1000',
            'academic_year' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'quiz_duration' => 'required|integer|in:5,10,15,30',
        ], [
            'app_name.required' => 'Nama website wajib diisi.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
            'quiz_duration.in' => 'Durasi kuis tidak valid.',
        ]);

        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();
        }

        $setting->fill($validated);
        $setting->save();

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    // HALAMAN PROFIL ADMIN
    public function profile()
    {
        $this->checkAdmin();

        $admin = Auth::user();

        return view('admin-profil', compact('admin'));
    }

    // PERBARUI PROFIL ADMIN
    public function updateProfile(Request $request)
    {
        $this->checkAdmin();

        $admin = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()
            ->route('admin.profile')
            ->with('success', 'Profil administrator berhasil diperbarui.');
    }
}
