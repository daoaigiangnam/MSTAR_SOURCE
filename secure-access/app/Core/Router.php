<?php
declare(strict_types=1);

namespace MTechcare\SecureAccess\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->add('POST', $path, $handler); }

    private function add(string $method, string $path, callable $handler): void
    {
        $this->routes[] = [$method, '/' . trim($path, '/'), $handler];
    }

    public function dispatch(Request $request): void
    {
        $path = $request->path();
        foreach ($this->routes as [$method, $route, $handler]) {
            $names = [];
            $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', static function (array $m) use (&$names): string {
                $names[] = $m[1];
                return '([^/]+)';
            }, $route);
            if ($method !== $request->method() || !preg_match('#^' . $regex . '/?$#', $path, $matches)) {
                continue;
            }
            array_shift($matches);
            $params = [];
            foreach ($names as $index => $name) {
                $params[$name] = rawurldecode($matches[$index]);
            }
            $handler($request, $params);
            return;
        }
        Response::notFound();
    }
}