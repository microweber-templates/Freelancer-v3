<?php

namespace Templates\Freelancer\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class FreelancerTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Freelancer';

    protected string $moduleNameLower = 'freelancer';

    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $name = '';
            try {
                if (function_exists('template_name')) {
                    $name = strtolower((string) template_name());
                }
            } catch (\Throwable $e) {
                $name = '';
            }
            if ($name === 'freelancer') {
                $view->with('disable_header', true);
                $view->with('disable_footer', true);
            }
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
