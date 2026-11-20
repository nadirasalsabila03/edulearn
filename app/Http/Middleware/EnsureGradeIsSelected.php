<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGradeIsSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user &&
            $user->role !== 'admin' &&
            $user->grade === null
        ) {
            return redirect()
                ->route('profil')
                ->with('warning', 'Silakan pilih kelas terlebih dahulu.');
        }

        return $next($request);
    }
}