<?php

namespace App\Providers;

use App\Models\Course;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $globalActiveCourse = null;
            try {
                if (Schema::hasTable('courses')) {
                    $globalActiveCourse = Course::where('is_session_active', true)->first();
                }
            } catch (Throwable) {
                $globalActiveCourse = null;
            }
            $view->with('globalActiveCourse', $globalActiveCourse);
        });
    }
}
