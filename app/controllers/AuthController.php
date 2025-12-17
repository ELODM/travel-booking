<?php

class AuthController extends Controller {

    private $userModel;

    public function __construct() {
        require_once '../app/models/User.php';
        $this->userModel = new User();
    }

    
    public function showRegister() {
    
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/register', [
            'title' => 'Create Account'
        ]);
    }


    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
        }
        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/register');
        }

        
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';


        $errors = [];

        if (empty($name) || strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match';
        }
        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'This email is already registered';
        }

        if (!empty($errors)) {
            $this->view('auth/register', [
                'title' => 'Create Account',
                'errors' => $errors,
                'old' => ['name' => $name, 'email' => $email]
            ]);
            return;
        }


        $userId = $this->userModel->register([
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);

    
        $this->userModel->createPreferences($userId);

        
        $token = $this->userModel->createVerificationToken($userId);

        
        
        $this->setFlash('success', 'Account created successfully! Please login.');
        $this->redirect('/login');
    }

    
    public function showLogin() {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $this->view('auth/login', [
            'title' => 'Login'
        ]);
    }

    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }

    
        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        
        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $this->view('auth/login', [
                'title' => 'Login',
                'errors' => ['Invalid email or password'],
                'old' => ['email' => $email]
            ]);
            return;
        }

        
        Auth::login($user);

    
        if ($user['role'] === 'admin') {
            $this->redirect('/admin');
        }

        $this->setFlash('success', 'Welcome back, ' . $user['name'] . '!');
        $this->redirect('/');
    }


    public function logout() {
        Auth::logout();
        $this->redirect('/login');
    }

    
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}