<?php

namespace Templates\Hospital\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class HospitalTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Hospital';

    protected string $moduleNameLower = 'hospital';

    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $view->with('disable_header', true);
            $view->with('disable_footer', true);
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
