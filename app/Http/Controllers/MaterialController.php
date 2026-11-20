<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Subject;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    // =========================
    // ADMIN - DAFTAR MATERI
    // =========================

    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $materials = Material::with('subject')
            ->latest()
            ->get();

        return view('materi-admin', compact('materials'));
    }


    // =========================
    // ADMIN - TAMBAH MATERI
    // =========================

    public function create()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $subjects = Subject::orderBy('name')->get();

        return view('materi-create', compact('subjects'));
    }


    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|in:10,11,12',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Material::create([
            'subject_id' => $request->subject_id,
            'grade' => $request->grade,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()
            ->route('admin.materials')
            ->with('success', 'Materi berhasil ditambahkan.');
    }


    // =========================
    // ADMIN - EDIT MATERI
    // =========================

    public function edit(Material $material)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $subjects = Subject::orderBy('name')->get();

        return view('materi-edit', compact('material', 'subjects'));
    }


    public function update(Request $request, Material $material)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|in:10,11,12',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $material->update([
            'subject_id' => $request->subject_id,
            'grade' => $request->grade,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()
            ->route('admin.materials')
            ->with('success', 'Materi berhasil diperbarui.');
    }


    // =========================
    // ADMIN - HAPUS MATERI
    // =========================

    public function destroy(Material $material)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $material->delete();

        return redirect()
            ->route('admin.materials')
            ->with('success', 'Materi berhasil dihapus.');
    }


    // =========================
    // SISWA - DETAIL MATERI
    // =========================

    public function show(Material $material)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403);
        }

        // Siswa harus memilih kelas terlebih dahulu
        if ($user->role !== 'admin' && !$user->grade) {
            return redirect()
                ->route('profil')
                ->with('warning', 'Silakan pilih kelas terlebih dahulu.');
        }

        // Pastikan materi memiliki kelas yang valid
        if (!in_array($material->grade, ['10', '11', '12'], true)) {
            abort(404);
        }

        // Materi bisa dilihat setelah kelas dipilih.
        // Siswa dapat membuka materi kelas lain melalui filter pelajaran.
        $material->load('subject');

        return view('materi-detail', compact('material'));
    }
}
