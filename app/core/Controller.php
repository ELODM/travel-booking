

<?php


class Controller {
    
    
    protected function view($viewPath, $data = []) {
        
        if (isset($_SESSION['flash'])) {
            $data['flash'] = $_SESSION['flash'];
            unset($_SESSION['flash']);
        }

        
        $data['auth'] = Auth::user();

        
        extract($data);
        
        
        $viewFile = "../app/views/{$viewPath}.php";
        
        if (!file_exists($viewFile)) {
            die("View not found: {$viewPath}");
        }

        
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        
        require "../app/views/layouts/main.php";
    }

    
    protected function viewPartial($viewPath, $data = []) {
        extract($data);
        $viewFile = "../app/views/{$viewPath}.php";
        
        if (file_exists($viewFile)) {
            require $viewFile;
        }
    }

    
    protected function redirect($path) {
        header("Location: " . APP_URL . $path);
        exit;
    }

    
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    
    protected function requireAuth() {
        if (!Auth::check()) {
            $this->setFlash('error', 'Please login to continue.');
            $this->redirect('/login');
        }
    }

    
    protected function requireAdmin() {
        if (!Auth::isAdmin()) {
            $this->setFlash('error', 'Access denied.');
            $this->redirect('/');
        }
    }
}