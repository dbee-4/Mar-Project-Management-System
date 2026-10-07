<?php

class Router
{
    private array $routes = [];

    public function get(string $uri, string $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    public function post(string $uri, string $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    private function addRoute(
        string $method,
        string $uri,
        string $action
    ): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'uri' => $this->normalizeUri($uri),
            'action' => $action,
        ];
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $requestUri = parse_url(
            $_SERVER['REQUEST_URI'] ?? '/',
            PHP_URL_PATH
        );

        // Strip the base path dynamically from the request URI
        $basePath = getBaseUrl();

        if ($basePath !== '' && str_starts_with($requestUri, $basePath)) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        $requestUri = $this->normalizeUri($requestUri);

        foreach ($this->routes as $route) {
            if (
                $route['method'] !== strtoupper($requestMethod)
                || $route['uri'] !== $requestUri
            ) {
                continue;
            }

            $this->callAction($route['action']);

            return;
        }

        http_response_code(404);
        echo '404 - Page Not Found';
    }

    private function callAction(string $action): void
    {
        [$controllerName, $method] = explode('@', $action);

        if (!class_exists($controllerName)) {
            throw new RuntimeException(
                "Controller not found: {$controllerName}"
            );
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            if ($method === 'view' && method_exists($controller, 'show')) {
                $method = 'show';
            } else {
                throw new RuntimeException(
                    "Controller method not found: {$action}"
                );
            }
        }

        $controller->$method();
    }

    private function normalizeUri(string $uri): string
    {
        $uri = '/' . trim($uri, '/');

        return $uri === '//' ? '/' : $uri;
    }
}