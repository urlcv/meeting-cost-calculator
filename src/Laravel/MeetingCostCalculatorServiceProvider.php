<?php

declare(strict_types=1);

namespace URLCV\MeetingCostCalculator\Laravel;

use Illuminate\Support\ServiceProvider;

/**
 * Laravel service provider for the Meeting Cost Calculator package.
 * Loads Blade views for the frontend Alpine.js tool.
 */
class MeetingCostCalculatorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'meeting-cost-calculator');
    }
}

