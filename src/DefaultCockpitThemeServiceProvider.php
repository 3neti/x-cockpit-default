<?php

namespace LBHurtado\XCockpitDefault;

use Illuminate\Support\ServiceProvider;
use LBHurtado\XCockpit\CockpitThemes;

final class DefaultCockpitThemeServiceProvider extends ServiceProvider
{
    public function boot(CockpitThemes $themes): void
    {
        $themes->register('default', __DIR__.'/../resources/js/CockpitShell.vue');
    }
}
