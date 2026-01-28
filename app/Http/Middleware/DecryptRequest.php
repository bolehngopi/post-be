<?php

namespace App\Http\Middleware;

use App\Helpers\CryptoHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DecryptRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('payload')) {
            $data = CryptoHelper::decrypt($request->get('payload'));
            $request->merge($data);
        }

        return $next($request);
    }
}
