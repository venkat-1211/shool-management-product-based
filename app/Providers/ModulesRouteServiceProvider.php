<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

class ModulesRouteServiceProvider extends ServiceProvider
{
    public function map()
    {
        $this->loadModuleWebRoutes();
    }

    /**
     * Auto-load all module web.php files with web middleware.
     */
    protected function loadModuleWebRoutes()
    {
        $modulesPath = base_path('Modules');
        $modules = File::directories($modulesPath);

        foreach ($modules as $module) {
            $webRoutes = $module . '/Routes/web.php';

            if (File::exists($webRoutes)) {
                $moduleName = basename($module);

                Route::middleware('web')
                    ->namespace("Modules\\$moduleName\\Http\\Controllers")
                    ->group($webRoutes);
            }
        }
    }
}
