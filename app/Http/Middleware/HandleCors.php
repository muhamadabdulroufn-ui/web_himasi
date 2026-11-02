<?php

namespace App\Http\Middleware;

use Asm89\Stack\CorsService;
use Closure;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCors
{
    private $cors;
    private $paths;

    public function __construct()
    {
        $config = config('cors', []);
        $this->paths = $config['paths'] ?? [];

        foreach (['allowed_methods', 'allowed_origins', 'allowed_origins_patterns', 'allowed_headers'] as $key) {
            if (!isset($config[$key]) || !is_array($config[$key])) {
                throw new \RuntimeException('CORS config `' . $key . '` should be an array');
            }
        }

        $origins = $config['allowed_origins'];
        $originPatterns = $config['allowed_origins_patterns'];

        foreach ($origins as $origin) {
            if (strpos($origin, '*') !== false) {
                $pattern = preg_quote($origin, '#');
                $originPatterns[] = '#^' . str_replace('\*', '.*', $pattern) . '\z#u';
            }
        }

        $this->cors = new CorsService([
            'supportsCredentials' => $config['supports_credentials'] ?? false,
            'allowedOrigins' => $origins,
            'allowedOriginsPatterns' => $originPatterns,
            'allowedHeaders' => $config['allowed_headers'],
            'allowedMethods' => $config['allowed_methods'],
            'exposedHeaders' => $config['exposed_headers'] ?? [],
            'maxAge' => $config['max_age'] ?? 0,
        ]);
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->shouldRun($request)) {
            return $next($request);
        }

        if ($this->cors->isPreflightRequest($request)) {
            $response = $this->cors->handlePreflightRequest($request);
            $this->cors->varyHeader($response, 'Access-Control-Request-Method');

            return $response;
        }

        $response = $next($request);

        if ($request->getMethod() === 'OPTIONS') {
            $this->cors->varyHeader($response, 'Access-Control-Request-Method');
        }

        return $this->addHeaders($request, $response);
    }

    public function onRequestHandled(RequestHandled $event): void
    {
        if ($this->shouldRun($event->request)) {
            $this->addHeaders($event->request, $event->response);
        }
    }

    private function addHeaders(Request $request, Response $response): Response
    {
        if (!$response->headers->has('Access-Control-Allow-Origin')) {
            $this->cors->addActualRequestHeaders($response, $request);
        }

        return $response;
    }

    private function shouldRun(Request $request): bool
    {
        $paths = isset($this->paths[$request->getHost()])
            ? $this->paths[$request->getHost()]
            : array_filter($this->paths, 'is_string');

        foreach ($paths as $path) {
            if ($request->is(trim($path, '/'))) {
                return true;
            }
        }

        return false;
    }
}
