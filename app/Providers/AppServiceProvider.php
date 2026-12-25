<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('layouts.admin-master', function (ViewInstance $view): void {
            $user = Auth::user();

            if (! $user instanceof User) {
                $view->with('adminNotifications', collect())
                    ->with('adminUnreadNotificationCount', 0);

                return;
            }

            $view->with('adminNotifications', $user->notifications()->latest()->limit(5)->get())
                ->with('adminUnreadNotificationCount', $user->unreadNotifications()->count());
        });
    }
}
