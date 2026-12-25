<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_forwarded_headers_are_honoured_only_when_a_proxy_is_configured(): void
    {
        // Two segments, so the route cannot be taken for a cafe slug.
        Route::get('/_test/scheme', fn () => request()->getScheme());
        $headers = ['X-Forwarded-Proto' => 'https'];

        config()->set('trustedproxy.proxies', null);
        $this->get('/_test/scheme', $headers)->assertContent('http');

        config()->set('trustedproxy.proxies', '*');
        $this->get('/_test/scheme', $headers)->assertContent('https');
    }
}
