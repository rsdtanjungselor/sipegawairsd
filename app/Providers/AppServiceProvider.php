<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router; // ✅ Ini yang benar
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Pagination\Paginator;
use App\Models\PengajuanSIP;
use Illuminate\Support\Facades\View;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(Router $router): void
    {
        // ✅ Daftarkan alias middleware spatie
        $router->aliasMiddleware('role', RoleMiddleware::class);
        $router->aliasMiddleware('permission', PermissionMiddleware::class);
        $router->aliasMiddleware('role_or_permission', RoleOrPermissionMiddleware::class);
        Paginator::useBootstrapFive();

         // Set lokal Carbon ke Indonesia
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.UTF-8'); // opsional tambahan

        // Untuk aplikasi full Indonesia
        App::setLocale('id');

        /*  Bagikan jumlah pengajuan "menunggu" ke SEMUA view (sidebar, topbar, dll.)  */
        View::composer('*', function ($view) {
            $pending = PengajuanSIP::when(
                            !auth()->guest() && !auth()->user()->hasRole('Admin'),
                            fn($q) => $q->where('user_id', auth()->id())   // pegawai → hitung milik sendiri
                        )
                        ->where('status', 'menunggu')
                        ->count();

          // Notifikasi Pengajuan Cuti
          $jumlahNotifCuti = 0;
            if (auth()->check()) {
                $user = auth()->user();

                if ($user->hasAnyRole(['Operator Cuti'])) {
                    $jumlahNotifCuti = \App\Models\PengajuanCuti::where('status_operator', 'menunggu')->count();
                } elseif ($user->hasAnyRole(['Staf Direksi', 'Kepala', 'Direktur', 'Plh', 'Plt'])) {
                    $userId = $user->id;

                    // Query dengan join ke tabel cuti_mengetahuis
                    $jumlahNotifCuti = \App\Models\PengajuanCuti::join('cuti_mengetahuis', 'pengajuan_cutis.id', '=', 'cuti_mengetahuis.pengajuan_cuti_id')
                                                ->where('pengajuan_cutis.status_operator', 'disetujui')
                                                ->where('pengajuan_cutis.status', 'menunggu')
                                                ->where('cuti_mengetahuis.user_id', $userId) // Hanya yang mengetahui
                                                ->count();
                }
            }
          

            $view->with([
                'sipPending' => $pending,
                'jumlahNotifCuti' => $jumlahNotifCuti
            ]);
        });
    }

    protected $policies = [
        \App\Models\Kgb::class => \App\Policies\KgbPolicy::class,
    ];

    
}
