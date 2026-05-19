<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Admin;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $email = base64_decode($token);
        $admin = Admin::where('email', $email)->first();

        if (!$admin) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        return $next($request);
    }
}