<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use SimpleStatsIo\FilamentPlugin\Pages\SimplestatsDashboard;
use SimpleStatsIo\FilamentPlugin\SimplestatsPlugin;

beforeEach(function () {
    Http::fake();

    $panel = Panel::make()->id('admin')->path('admin')->default()->plugin(SimplestatsPlugin::make());

    Filament::registerPanel($panel);
    Filament::setCurrentPanel($panel);
});

it('no longer offers the cycle comparison', function () {
    Livewire::test(SimplestatsDashboard::class)
        ->assertSet('filters.comparison', '0')
        ->assertSee('Previous period')
        ->assertDontSee('Previous cycle');
});

it('shows a cycle comparison from the url as period', function () {
    Livewire::withQueryParams(['filters' => ['preset' => 'last_30_days', 'comparison' => 'cycle']])
        ->test(SimplestatsDashboard::class)
        ->assertSet('filters.preset', 'last_30_days')
        ->assertSet('filters.comparison', 'period');
});

it('shows a cycle comparison from the session as period', function () {
    session()->put((new SimplestatsDashboard)->getFiltersSessionKey(), [
        'preset' => 'last_30_days',
        'comparison' => 'cycle',
    ]);

    Livewire::test(SimplestatsDashboard::class)
        ->assertSet('filters.comparison', 'period');
});

it('keeps the other comparison values', function (string $comparison) {
    Livewire::withQueryParams(['filters' => ['comparison' => $comparison]])
        ->test(SimplestatsDashboard::class)
        ->assertSet('filters.comparison', $comparison);
})->with(['0', 'period', 'year']);
