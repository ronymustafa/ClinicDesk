<?php

require_once "BaseModel.php";
class AppointmentModel extends BaseModel{
    public function getAll(){
        return $this->execute("
            SELECT a.*,
                p.name AS patient_name,
                d.name AS doctor_name
            FROM appointments a
            JOIN users p ON a.patient_id = p.id
            JOIN users d ON a.doctor_id = d.id
            ORDER BY a.appt_date DESC, a.appt_time DESC
        ")->fetch_all(MYSQLI_ASSOC);    }

    public function create(array $data){
        return $this -> execute("
        insert into appointments
        (patient_id, doctor_id, appt_date, appt_time, reason, status)
        values(?, ?, ?, ?, ?, ?)
        ",
        "iissss", [
            $data['patient_id'],
            $data['doctor_id'],
            $data['appt_date'],
            $data['appt_time'],
            $data['reason'],
            "pending"
        ]);
    }

    public function updateStatus(int $id, string $status){
        return $this -> execute("
        update appointments set status=? where id=?",
        "si", [
            $status,
            $id
        ]);
    }
}