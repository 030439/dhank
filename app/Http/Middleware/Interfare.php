<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response; 
use Illuminate\Support\Facades\Log; use Carbon\Carbon; 

class Interfare { 
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {

            $licenseExpiryDate = Carbon::createFromFormat('d-m-Y', "05-01-2025");

            $clientDomain = "example.com";// $request->getHost();
            $allowedDomain = "example.com";

            if (Carbon::now()->greaterThan($licenseExpiryDate)) {
                return response()->json(['error' => 'License has expired.'], 403);
            }

            if ($clientDomain !== $allowedDomain) {
                return response()->json(['error' => 'Machine ID does not match the license.'], 403);
            }
            return $next($request);
        } catch (\Exception $e) {
            return response()->json(['error' => 'License validation failed.', 'message' => $e->getMessage()], 500);
        }
    }
}
