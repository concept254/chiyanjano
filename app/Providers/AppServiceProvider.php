<?php

namespace App\Providers;

use App\Models\FocusArea;
use App\Models\Helpline;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer(['layouts.site', 'site.home'], function ($view) {
            $view->with([
                'settings' => Setting::map(),
                'navFocus' => FocusArea::published()->ordered()->get(['title', 'slug', 'icon']),
                'navServices' => Service::published()->ordered()->get(['title', 'slug', 'icon']),
                'hasProducts' => Product::published()->exists(),
                'topHelpline' => Helpline::published()->ordered()->first(),
            ]);
        });
    }
}
