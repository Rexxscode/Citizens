<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Illuminate\Support\ServiceProvider;

class FilamentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Filament::serving(function () {
            Filament::registerNavigationGroups([
                NavigationGroup::make()
                    ->label('Access Control')
                    ->icon('heroicon-o-shield-check'),
                NavigationGroup::make()
                    ->label('Project Command')
                    ->icon('heroicon-o-clipboard-document-list'),
                NavigationGroup::make()
                    ->label('Global Monitoring')
                    ->icon('heroicon-o-signal'),
            ]);
        });
    }
}
