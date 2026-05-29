<?php

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . "/../core/Auth.php";
require_once __DIR__ . "/../core/CSRF.php";
class AuthController{
    private UserModel $userModel;
    public function __construct(){
        $this -> userModel = new UserModel();
    }
    // Show login form
    public function loginForm(){
        if (Auth::check()){
            header("Location: index.php?page=dashboard");
            exit;
        }
        require_once "views/auth/login.php";
    }
    
    public function login(){
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=auth&action=loginForm");
            exit;
        }
        // Validate CSRF
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            die('CSRF token invalid');
        }
        // Validate input
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? "";
        // Check if user exists
        $user = $this -> userModel -> findByEmail($email);

        if (!$user){
            die('Invalid credentials');
        }
        // Verify account
        if ((int)$user['is_active'] === 0){
            die('Account is suspended');
        }
        // Verify password
        if (!password_verify($password, $user['password'])){
            die('Invalid credentials');
        }
        // Login user
        Auth::login($user);
        // Redirect to role-based dashboard
        switch ($user['role']){
            case 'admin':
                redirect("index.php?page=dashboard&role=admin");
                break;
            case 'doctor':
                redirect("index.php?page=dashboard&role=doctor");
                break;
            case 'patient':
                redirect("index.php?page=dashboard&role=patient");
                break;
            default:
                redirect("index.php?page=auth&action=loginForm");
        }
        exit;
    }
    // Logout user
    public function logout(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Invalid request');
        }
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            die('CSRF token invalid');
        }
        Auth::logout();
    }
}