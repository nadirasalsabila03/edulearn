<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\Material;

class SubjectController extends Controller
{
    // =========================
    // HALAMAN PELAJARAN SISWA
    // =========================

    public function index()
    {
        if (!auth()->check()) {
            abort(403);
    }

        $subjects = Subject::with('materials')->get();

        return view('pelajaran', compact('subjects'));
    }

    // =========================
    // ADMIN - DAFTAR PELAJARAN
    // =========================

    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $subjects = Subject::latest()->get();

        return view('pelajaran-admin', compact('subjects'));
    }


    // =========================
    // ADMIN - TAMBAH PELAJARAN
    // =========================

    public function create()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('pelajaran-create');
    }


    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Subject::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.subjects')
            ->with('success', 'Pelajaran berhasil ditambahkan.');
    }


    // =========================
    // ADMIN - EDIT PELAJARAN
    // =========================

    public function edit(Subject $subject)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('pelajaran-edit', compact('subject'));
    }


    public function update(Request $request, Subject $subject)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $subject->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.subjects')
            ->with('success', 'Pelajaran berhasil diperbarui.');
    }


    // =========================
    // ADMIN - HAPUS PELAJARAN
    // =========================

    public function destroy(Subject $subject)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $subject->delete();

        return redirect()
            ->route('admin.subjects')
            ->with('success', 'Pelajaran berhasil dihapus.');
    }
}