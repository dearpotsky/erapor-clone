<?php

namespace App\Http\Middleware;

use App\Models\Sekolah;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDapodikSynced
{
    public function handle(Request $request, Closure $next): Response
    {
        $hasDapodik = Sekolah::whereNotNull('dapodik_sekolah_id')
            ->where('dapodik_sekolah_id', '<>', '')
            ->exists();

        if (!$hasDapodik) {
            return redirect()->route('ambildapo.index')
                ->withErrors(['dapodik' => 'Data sekolah dari Dapodik belum tersedia. Silakan lakukan Ambil Data Dapodik terlebih dahulu.']);
        }

        return $next($request);
    }
}
