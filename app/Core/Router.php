<?php
namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => [],
    ];

    public function get(string $pattern, string $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    public function put(string $pattern, string $handler): void
    {
        $this->addRoute('PUT', $pattern, $handler);
    }

    public function delete(string $pattern, string $handler): void
    {
        $this->addRoute('DELETE', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, string $handler): void
    {
        $regex = $this->compilePattern($pattern);
        $this->routes[$method][] = [
            'pattern' => $pattern,
            'regex' => $regex,
            'handler' => $handler,
        ];
    }

    private function compilePattern(string $pattern): string
    {
        $pattern = preg_replace('#:([a-zA-Z_][a-zA-Z0-9_]*)#', '(?P<$1>[^/]+)', $pattern);
        return '#^' . rtrim($pattern, '/') . '/?$#';
    }

    private function stripBase(string $uri): string
    {
        // Remove query string
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Nếu không parse được, trả về /
        if ($path === null || $path === false) {
            return '/';
        }
        
        // Lấy đường dẫn tương đối từ thư mục gốc của web server
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $scriptDir = dirname($scriptName);
        
        // Nếu script nằm ở thư mục gốc, scriptDir sẽ là '/' hoặc '\'
        // Chỉ strip nếu scriptDir không phải là root
        if ($scriptDir !== '/' && $scriptDir !== '\\' && $scriptDir !== '') {
            if (str_starts_with($path, $scriptDir)) {
                $path = substr($path, strlen($scriptDir));
            }
        }
        
        // Đảm bảo path bắt đầu bằng /
        if (empty($path) || $path[0] !== '/') {
            $path = '/' . $path;
        }
        
        return $path;
    }

    public function dispatch(string $method, string $uri): void
    {
        // Handle PUT and DELETE methods via POST
        if ($method === 'POST') {
            $override = $_POST['_method'] ?? '';
            if (in_array(strtoupper($override), ['PUT', 'DELETE'])) {
                $method = strtoupper($override);
            }
        }
        
        // Lấy path đã được normalize
        $path = $this->stripBase($uri);
        
        // Debug log (có thể xóa sau khi fix xong)
        error_log("Router Debug - Original URI: {$uri}");
        error_log("Router Debug - Processed Path: {$path}");
        error_log("Router Debug - Method: {$method}");
        
        // Tìm route phù hợp
        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                // Tách controller và action
                if (strpos($route['handler'], '@') === false) {
                    http_response_code(500);
                    echo "Invalid handler format: {$route['handler']}";
                    return;
                }
                
                [$controllerName, $action] = explode('@', $route['handler'], 2);
                $controllerClass = '\\App\\Controllers\\' . $controllerName;
                
                // Kiểm tra controller tồn tại
                if (!class_exists($controllerClass)) {
                    http_response_code(500);
                    echo "Controller {$controllerClass} not found";
                    error_log("Controller not found: {$controllerClass}");
                    return;
                }
                
                // Khởi tạo controller
                $controller = new $controllerClass();
                
                // Lọc parameters (chỉ lấy named groups)
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Kiểm tra method tồn tại
                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    echo "Action {$action} not found in {$controllerClass}";
                    error_log("Action not found: {$action} in {$controllerClass}");
                    return;
                }
                
                // Gọi controller action
                call_user_func_array([$controller, $action], $params);
                return;
            }
        }
        
        // Không tìm thấy route
        error_log("No route matched for: {$method} {$path}");
        http_response_code(404);
        echo '404 Not Found - Path: ' . htmlspecialchars($path);
    }
}