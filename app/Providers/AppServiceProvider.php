<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // CockroachDB workaround
        if (DB::getDriverName() === 'pgsql') {
            Schema::defaultStringLength(191);

            DB::listen(function ($query) {
                // Ignore unsupported "session_replication_role" queries
                if (str_contains($query->sql, 'SET session_replication_role')) {
                    // do nothing
                }
            });
        }
    }
}
