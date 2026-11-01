<?php

namespace App\Providers;

use App\Services\Llm\GeminiClient;
use App\Services\Llm\GroqClient;
use App\Services\Llm\LlmClientInterface;
use App\Services\Llm\OpenCodeClient;
use App\Services\Llm\ResilientLlmManager;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LlmClientInterface::class, function ($app) {
            $resolve = function (string $provider) use ($app) {
                return match (strtolower($provider)) {
                    'opencode' => $app->make(OpenCodeClient::class),
                    'groq' => $app->make(GroqClient::class),
                    default => $app->make(GeminiClient::class),
                };
            };

            $primaryProvider = config('llm.primary', 'opencode');
            $primary = $resolve($primaryProvider);

            $fallbackConfig = config('llm.fallback', 'gemini,groq');
            $fallbackNames = is_array($fallbackConfig)
                ? $fallbackConfig
                : array_map('trim', explode(',', (string) $fallbackConfig));

            $fallbackNames = array_values(array_filter(
                $fallbackNames,
                fn (string $name) => strtolower($name) !== strtolower($primaryProvider)
            ));

            $fallbackClients = array_map($resolve, $fallbackNames);

            return new ResilientLlmManager(
                primaryClient: $primary,
                fallbackClient: ! empty($fallbackClients) ? $fallbackClients : $resolve('gemini'),
                autoFallback: (bool) config('llm.auto_fallback', true)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
