<?php

namespace App\Providers;

use App\Models\ContentPage;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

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
        Schema::defaultStringLength(191);

        Gate::before(fn ($user): ?bool => $user instanceof User && $user->hasRole('super_admin') ? true : null);

        View::composer('components.public.header', function (ViewContract $view): void {
            $navigationGroups = ContentPage::query()
                ->where('is_published', true)
                ->where('show_in_menu', true)
                ->orderBy('menu_order')
                ->get()
                ->groupBy('menu_group')
                ->map(fn (Collection $pages): Collection => $pages->groupBy('menu_subgroup'));

            $view->with('navigationGroups', $navigationGroups);
        });
    }
}
