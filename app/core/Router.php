<?php


class Router {
    private $routes = [];

    
    public function get($path, $action) {
        $this->routes['GET'][$path] = $action;
    }

    
    public function post($path, $action) {
        $this->routes['POST'][$path] = $action;
    }

    
    public function dispatch() {
        
        $url = isset($_GET['url']) ? '/' . trim($_GET['url'], '/') : '/';
        $method = $_SERVER['REQUEST_METHOD'];

        
        if (isset($this->routes[$method][$url])) {
            return $this->callAction($this->routes[$method][$url]);
        }

        
        foreach ($this->routes[$method] ?? [] as $route => $action) {
            $pattern = $this->convertToRegex($route);
            
            if (preg_match($pattern, $url, $matches)) {
                array_shift($matches); 
                return $this->callAction($action, $matches);
            }
        }


        http_response_code(404);
        echo "404 - Page not found";
    }

    
    private function convertToRegex($route) {

        $pattern = preg_replace('/\{([a-zA-Z]+)\}/', '([^/]+)', $route);
        return '#^' . $pattern . '$#';
    }

    
    private function callAction($action, $params = []) {
    
        list($controllerName, $methodName) = explode('@', $action);
        
        $controllerFile = "../app/controllers/{$controllerName}.php";
        
        if (!file_exists($controllerFile)) {
            die("Controller not found: {$controllerName}");
        }

        require_once $controllerFile;

        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            die("Method not found: {$methodName}");
        }

        
        call_user_func_array([$controller, $methodName], $params);
    }
}