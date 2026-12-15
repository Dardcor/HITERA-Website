<?php

namespace App\Providers;

use App\Models\DataKesehatan;
use App\Models\Transaksi;
use App\Models\Tugas;
use App\Policies\DataKesehatanPolicy;
use App\Policies\TransaksiPolicy;
use App\Policies\TugasPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Transaksi::class, TransaksiPolicy::class);
        Gate::policy(DataKesehatan::class, DataKesehatanPolicy::class);
        Gate::policy(Tugas::class, TugasPolicy::class);
    }
}
