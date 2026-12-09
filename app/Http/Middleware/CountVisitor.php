<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountVisitor
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $isBot = preg_match('/bot|crawl|spider|preview/i', (string) $request->userAgent());

        // Staf yang sedang login dan bot tidak dihitung
        if ($request->isMethod('get') && $response->getStatusCode() === 200 && ! $isBot && ! auth()->check()) {
            try {
                // Di belakang Cloudflare, IP asli ada di header CF-Connecting-IP
                $ip = $request->header('CF-Connecting-IP', $request->ip());

                $key = [
                    'tanggal' => now('Asia/Jakarta')->toDateString(),
                    'situs'   => str_contains($request->getHost(), 'bahtera') ? 'Bahtera' : 'Mirasa',
                ];
                // IP tidak disimpan, hanya kode acaknya
                $key['pengunjung'] = hash_hmac('sha256', $ip . $request->userAgent() . $key['tanggal'], config('app.key'));

                DB::table('kunjungan')->insertOrIgnore($key + ['jumlah_halaman' => 0]);
                DB::table('kunjungan')->where($key)->increment('jumlah_halaman');
            } catch (\Throwable $e) {
                report($e); // Penghitung gagal tidak boleh merusak website
            }
        }

        return $response;
    }
}
