<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceReadOnlyViewer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'viewer') {
            $isReadMethod = in_array($request->method(), ['GET', 'HEAD'], true);
            $isAllowedPost = $request->routeIs('logout', 'public.check-bill.post');
            $isBlockedGet = $request->routeIs('admin.pelanggan.create');

            if ((!$isReadMethod && !$isAllowedPost) || $isBlockedGet) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Akun ini hanya memiliki akses lihat (read-only) dan tidak dapat mengubah data.',
                    ], 403);
                }

                return redirect()->back()->with('error', 'Akun ini hanya memiliki akses lihat (read-only) dan tidak dapat mengubah data.');
            }
        }

        return $next($request);
    }
}
