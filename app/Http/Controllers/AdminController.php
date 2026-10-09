<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subject;
use App\Models\Material;
use App\Models\Quiz;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('admin', [
            'totalUsers' => User::count(),
            'totalSubjects' => Subject::count(),
            'totalMaterials' => Material::count(),
            'totalQuizzes' => Quiz::count(),
        ]);
    }
}