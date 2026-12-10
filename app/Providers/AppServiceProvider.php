<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        $this->trustCodespacesForwarding();
    }

    /**
     * Local preview through GitHub Codespaces port forwarding. The forwarder terminates HTTPS and
     * proxies to the dev server on localhost, so without this Laravel builds http:// links and the
     * browser blocks the stylesheets as mixed content. Active only inside a codespace, in the local
     * environment, for a loopback connection addressed to this codespace's own forwarded host.
     */
    private function trustCodespacesForwarding(): void
    {
        $codespace = getenv('CODESPACE_NAME');
        $domain = getenv('GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN');

        if (! $codespace || ! $domain || ! $this->app->environment('local') || $this->app->runningInConsole()) {
            return;
        }

        $request = $this->app['request'];
        $host = (string) ($request->headers->get('X-Forwarded-Host') ?: $request->getHost());
        $loopback = in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true);

        if ($loopback && preg_match('/^'.preg_quote($codespace, '/').'-\d+\.'.preg_quote($domain, '/').'$/', $host)) {
            TrustProxies::at(['127.0.0.1', '::1']);
            URL::forceScheme('https');
        }
    }
}
