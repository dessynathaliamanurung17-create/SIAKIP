<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Cegah Clickjacking (halaman tidak bisa disematkan di iframe situs lain)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Cegah MIME-Type Sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Batasi informasi Referer saat keluar ke situs eksternal
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Izinkan kamera hanya untuk domain sendiri (Face ID); blokir mikrofon & lokasi
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');

        // Proteksi XSS tambahan untuk browser lama
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        return $response;
    }
}
