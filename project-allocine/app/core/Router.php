<?php

class Router {
    private $routes = [];

    public function add(string $path, string $controller, string $method): self {
        $this->routes[$path] = ['controller' => $controller, 'method' => $method];
        return $this;
    }

    public function dispatch(string $url): void {
        foreach ($this->routes as $path => $route) {
            // Remplacement dynamique des paramètres nommés en regex avec capture nommée correcte
            $pattern = '#^' . preg_replace_callback('/\{([a-z_]+)\}/', function ($matches) {
                return '(?P<' . $matches[1] . '>[0-9]+)';
            }, $path) . '$#';

            if (preg_match($pattern, $url, $matches)) {
                $controller = $route['controller'];
                $method = $route['method'];

                require_once __DIR__ . '/../controllers/' . $controller . '.php';
                $controllerInstance = new $controller();

                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key) && $key !== '0') {
                        $params[] = (int)$value;
                    }
                }

                if (!empty($params)) {
                    call_user_func_array([$controllerInstance, $method], $params);
                } else {
                    $controllerInstance->$method();
                }
                return;
            }
        }

        http_response_code(404);
        echo "Route non trouvée: $url";
    }
}
