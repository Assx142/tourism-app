<?php
/**
 * Маршрутизатор (роутер) — сопоставляет URL с контроллерами и действиями.
 */
class Router
{
    private array $routes = [];

    public function add(string $method, string $pattern, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'pattern'    => $pattern,
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch(string $uri): void
    {
        $uri    = parse_url($uri, PHP_URL_PATH) ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        // Маршруты приложения (вариант 12 — Турагентство)
        $this->add('GET',  '/',                       'Home', 'index');
        $this->add('GET',  '/tour/list',              'Tour', 'list');
        $this->add('GET',  '/tour/create',            'Tour', 'createForm');
        $this->add('POST', '/tour/create',            'Tour', 'create');
        $this->add('GET',  '/tour/edit/([0-9]+)',     'Tour', 'editForm');
        $this->add('POST', '/tour/edit/([0-9]+)',     'Tour', 'update');
        $this->add('GET',  '/tour/delete/([0-9]+)',   'Tour', 'delete');
        $this->add('POST', '/tour/delete/([0-9]+)',   'Tour', 'delete');
        $this->add('GET',  '/tour/view/([0-9]+)',     'Tour', 'view');
        // REST API (задание №4)
        $this->add('GET',  '/api/tours',              'Api',  'tours');
        $this->add('GET',  '/api/tours/([0-9]+)',     'Api',  'tourItem');
        // Демонстрация кастомного обработчика ошибок
        $this->add('GET',  '/test-error',             'Test', 'index');

        foreach ($this->routes as $route) {
            $pattern = '#^' . $route['pattern'] . '$#';
            if (preg_match($pattern, $uri, $matches) && $route['method'] === $method) {
                array_shift($matches);
                $controllerClass = $route['controller'] . 'Controller';
                $controllerFile  = __DIR__ . '/../controllers/' . $controllerClass . '.php';

                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $controllerClass();
                    call_user_func_array([$controller, $route['action']], $matches);
                    return;
                }
            }
        }

        http_response_code(404);
        View::render('errors/404');
    }
}