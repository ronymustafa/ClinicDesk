<?php

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Auth.php';

class UsersController{
    private UserModel $userModel;
    public function __construct(){
        Auth::requireRole('admin');
        $this -> userModel = new UserModel();
    }

    public function index(){
        $users = $this -> userModel -> getAllUsers();
        require_once "views/users/index.php";
    }
}