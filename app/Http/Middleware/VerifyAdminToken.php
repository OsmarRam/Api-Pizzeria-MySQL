<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\LoginAdmin;

class VerifyAdminToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json(['error' => 'Token no proporcionado'], 401);
        }

        $token = str_replace('Bearer ', '', $token);

        $admin = LoginAdmin::where('api_token', $token)->first();

        if (!$admin) {
            return response()->json(['error' => 'Token inválido o expirado'], 401);
        }

        $request->merge(['admin_auth' => $admin]);

        return $next($request);
    }
}