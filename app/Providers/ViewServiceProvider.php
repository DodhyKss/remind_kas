<?php

namespace App\Providers;

use App\Models\BayarKas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // data bayar kas
        View::composer('components.app', function ($view) {
            if (!Auth::check() || Auth::user()->role == 0) {
                $view->with('status_bayar_minggu_ini', 'Sudah Bayar');
                return;
            }

            $mingguIni = min(ceil(date('j') / 7), 4);
            $getDataBayarUser = BayarKas::where('user_id', Auth::user()->id)->where('minggu', $mingguIni)->first();
            $status_bayar_minggu_ini = 'Belum Bayar';
            if (empty($getDataBayarUser)) {
                $status_bayar_minggu_ini = 'Belum Bayar';
            } else {
                $status_bayar_minggu_ini = 'Sudah Bayar';
            }
            
            $view->with('status_bayar_minggu_ini', $status_bayar_minggu_ini);
        });
    }
}
