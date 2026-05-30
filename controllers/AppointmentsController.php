<?php

require_once __DIR__ . "/../models/AppointmentModel.php";
require_once __DIR__ . "/../models/UserModel.php";

class AppointmentsController{
    private AppointmentModel $model;
    private UserModel $userModel;

    public function __construct() {
        $this -> model = new AppointmentModel();
        $this -> userModel = new UserModel();
    }


    public function index(){
        $appointments = $this -> model -> getAll();
        require_once "views/appointments/index.php";
    }

    public function create(){
        $patients = $this -> userModel -> getPatients();
        $doctors = $this -> userModel -> getDoctors();

        require_once "views/appointments/create.php";
    }

    public function store(){
        $this -> model -> create($_POST);
        header("Location: index.php?page=appointments&action=index");
        exit;
    }

    public function confirm(){
        $id = $_GET['id'];
        $this -> model -> updateStatus($id, 'confirmed');

        header("Location: index.php?page=appointmemts&action=index");
        exit;
    }

    public function cancel(){
        $id = $_GET['id'];
        $this -> model -> updateStatus($id, 'canceled');

        header("Location: index.php?page=appointmemts&action=index");
        exit;
    }
}