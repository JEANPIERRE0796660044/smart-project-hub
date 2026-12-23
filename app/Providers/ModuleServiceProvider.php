<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
class ModuleServiceProvider extends ServiceProvider {
    public function register(): void {
        $path = app_path('Modules');
        if (!is_dir($path)) return;
        foreach (glob($path . '/*/ModuleServiceProvider.php') as $file) {
            $name = basename(dirname($file));
            $class = "App\\Modules\\{$name}\\ModuleServiceProvider";
            if (class_exists($class)) $this->app->register($class);
        }
    }
}
