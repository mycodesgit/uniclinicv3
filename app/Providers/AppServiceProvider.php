<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // @assetv('js/app.js') — asset URL versioned by the file's modified time.
        // Stays the same until the file changes, so browsers can cache it and
        // wire:navigate does not treat it as a new asset on every page.
        Blade::directive('assetv', function ($path) {
            return "<?php echo e(asset({$path}) . '?v=' . @filemtime(public_path({$path}))); ?>";
        });

        $this->registerNavigateDirectives();
    }

    /**
     * Page navigation without reloads (wire:navigate), same setup as misco-app.
     *
     * livewire/livewire is in composer.json and provides these directives
     * itself, so this does nothing once `composer update` has installed it.
     * It only covers the time before that (the app was on Laravel 9, where
     * Livewire 4 cannot be installed): wire:navigate runs in the browser and
     * needs just Livewire's JavaScript plus the markup below, which matches
     * what the package outputs.
     */
    private function registerNavigateDirectives()
    {
        if (class_exists(\Livewire\Livewire::class)) {
            return;
        }

        // Keeps an element (and its event handlers) alive across page visits
        Blade::directive('persist', function ($expression) {
            return '<div x-persist="<?php echo e(' . $expression . '); ?>">';
        });

        Blade::directive('endpersist', function () {
            return '</div>';
        });

        Blade::directive('livewireStyles', function () {
            return <<<'HTML'
<style>
    :root { --livewire-progress-bar-color: #198754; }
    [x-cloak=""], [x-cloak="x-cloak"] { display: none !important; }
</style>
HTML;
        });

        // data-navigate-once: loaded on the first page only, never again on navigation
        Blade::directive('livewireScripts', function () {
            return '<?php
                $__lwFile = public_path("vendor/livewire/livewire.min.js");
                $__lwManifest = @json_decode(@file_get_contents(public_path("vendor/livewire/manifest.json")), true) ?: [];
                $__lwUrl = asset("vendor/livewire/livewire.min.js") . "?id=" . ($__lwManifest["/livewire.js"] ?? @filemtime($__lwFile));
            ?><script src="<?php echo e($__lwUrl); ?>" data-csrf="<?php echo e(csrf_token()); ?>" data-update-uri="<?php echo e(url("livewire/update")); ?>" data-module-url="<?php echo e(url("livewire")); ?>" data-navigate-once="true"></script>';
        });
    }
}
