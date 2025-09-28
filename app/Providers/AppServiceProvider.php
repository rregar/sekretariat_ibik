<?php

namespace App\Providers;

use App\Models\IncomingLetterRecipient;
use App\Observers\IncomingLetterRecipientObserver;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        // URL::forceScheme('https');
        IncomingLetterRecipient::observe(IncomingLetterRecipientObserver::class);
    }
}
