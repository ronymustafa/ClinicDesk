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
}