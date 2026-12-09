<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('translate', function ($expression) {
            return "<?php echo \\App\\Providers\\AppServiceProvider::translate($expression); ?>";
        });
    }

    public static function translate(?string $text): string
    {
        $text = (string) $text;
        $lang = strtoupper((string) request()->query('lang', 'ID'));

        if (str_starts_with($lang, 'ID')) {
            return $text;
        }

        static $dictionary = null;

        if ($dictionary === null) {
            $json = json_decode(file_get_contents(lang_path('en.json')), true) ?? [];
            $dictionary = array_change_key_case($json, CASE_LOWER);
        }

        return $dictionary[strtolower(trim($text))] ?? $text;
    }
}
