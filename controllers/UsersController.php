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

    public function create(){
        require_once "views/users/create.php";
    }

    public function store(){
        $data = [
            "name" => $_POST['name'],
            "email" => $_POST['email'],
            "password" => password_hash($_POST['password'], PASSWORD_BCRYPT),
            "role" => $_POST['role'],
            "phone" => $_POST['phone']
        ];

        $this -> userModel -> createUser($data);
        header("Location: index.php?page=users&action=index");
        exit;
    }

    public function edit(){
        $id = $_GET['id'];
        $user = $this -> userModel -> findById($id);

        require_once "views/users/edit.php";
    }

    public function update(){
        $id = $_POST['id'];
        $data = [
            "name" => $_POST['name'],
            "email" => $_POST['email'],
            "role" => $_POST['role'],
            "phone" => $_POST['phone']
        ];

        $this -> userModel -> updateUser($id, $data);
        header("Location: index.php?page=users&action=index");
        exit;
    }

    public function delete(){
        $id = $_GET['id'];
        if (!$id){
            die("Invalid user ID");
        }
        $this -> userModel -> delete($id);
        header("Location: index.php?page=users&action=index");
        exit;
    }
}