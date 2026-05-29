<?php

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';

class DashboardController{
    private Database $db;
    public function __construct(){
        $this -> db = Database::getInstance();
    }

    public function index(){
        $user = Auth::currentUser();
        if (!$user){
            header("Location: index.php?page=auth&action=loginForm");
            exit;
        }
        switch ($user['role']){
            case 'admin':
                $this -> admin();
                break;
            case 'doctor':
                $this -> doctor($user['id']);
                break;
            case 'patient':
                $this -> patient($user['id']);
                break;
        }
    }


    private function admin(){
        $users = $this -> db -> query("
        select role, count(*) as total
        from users
        group by role
        ") -> fetch_all(MYSQLI_ASSOC);

        $appointmentsToday = $this -> db -> query("
        select count(*) as total
        from appointments
        where appt_date = CURDATE()
        ") -> fetch_assoc();
        require_once "views/dashboard/admin.php";
    }

    private function doctor($doctorId){
        $todayAppointments = $this -> db -> query("
        select *
        from appointments
        where doctor_id = (select id from doctors where user_id = ?)
        and appt_date = CURDATE()
        ", "i", [$doctorId]) -> fetch_all(MYSQLI_ASSOC);
        require_once "views/dashboard/doctor.php";
    }

    private function patient($patientId){
        $myAppointments = $this -> db -> query("
        select *
        from appointments
        where patient_id = ?
        order by appt_date desc
        ", "i", [$patientId]) -> fetch_all(MYSQLI_ASSOC);
        require_once "views/dashboard/patient.php";
    }
}