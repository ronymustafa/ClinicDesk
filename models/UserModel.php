<?php
require_once "BaseModel.php";
class UserModel extends BaseModel {
    public function findById(int $id){
        $result = $this -> execute(
            "select * from users where id = ? limit 1",
            "i",
            [$id]
        );
        return $result -> fetch_assoc() ?: null;
    }

    public function findByEmail(string $email){
        $result = $this -> execute(
            "select * from users where email = ? limit 1",
            "s",
            [$email]
        );
        return $result -> fetch_assoc() ?: null;
    }

    public function create(array $data): int{
        $hashedPassword = password_hash($data["password"], PASSWORD_BCRYPT);
    
        $this -> execute(
            "insert into users (name, email, password, role, phone)
            values (?, ?, ?, ?, ?)",
            "sssss",
            [
                $data["name"],
                $data["email"],
                $hashedPassword,
                $data["role"],
                $data["phone"]
            ]
        );
        return $this -> db -> lastInsertId();
    }

    public function update(int $id, array $data): bool{
        return $this -> execute(
            "update users set name=?, phone=? where id=?",
            "ssi",
            [
                $data["name"],
                $data["phone"],
                $id
            ]
        );
    }

    public function getAllUsers(): array{
        $result = $this -> execute("select * from users order by id desc");
        return $result -> fetch_all(MYSQLI_ASSOC);
    }

    public function createUser(array $data): bool{
        return $this -> execute(
            "insert into users (name, email, password, role, phone)
            values (?, ?, ?, ?, ?)",
            "sssss",
            [
                $data["name"],
                $data["email"],
                $data["password"],
                $data["role"],
                $data["phone"]
            ]
        );
    }

    public function updateUser(int $id, array $data): bool{
        return $this -> execute(
            "update users set name=?, email=?, role=?, phone=? where id=?",
            "ssssi",
            [
                $data["name"],
                $data["email"],
                $data["role"],
                $data["phone"],
                $id
            ]
        );
    }

    public function delete(int $id): bool{
        return $this -> execute(
            "delete from users where id=?",
            "i",
            [$id]
        );
    }

    public function getPatients(){
        return $this -> execute(
            "select * from users where role='patient' and is_active=1"
        ) -> fetch_all(MYSQLI_ASSOC);
    }

    public function getDoctors(){
        return $this -> execute(
            "select * from users where role='doctor' and is_active=1"
        ) -> fetch_all(MYSQLI_ASSOC);
    }
}