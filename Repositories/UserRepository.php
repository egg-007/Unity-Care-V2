<?php

require_once "BaseModel.php";
require_once "../Models/User.php";

abstract class UserRepository extends BaseModel{

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function insertUser($data){
        $query = "INSERT INTO users (username, role, first_name, last_name, email, phone_number, password_hash, created_at) 
                  VALUES (:username, :role, :first_name, :last_name, :email, :phone_number, :password_hash, :created_at)";
        $stmt = $this->db->prepare($query);
        $stmt->execute($data);
        //return last id
        return (int) $this->db->lastInsertId();
    }

    public function updateUser($id, $data){
        $data['id'] = $id;
        $query = "UPDATE users SET 
                    username = :username, 
                    role = :role, 
                    first_name = :first_name, 
                    last_name = :last_name, 
                    email = :email, 
                    phone_number = :phone_number, 
                    password_hash = :password_hash 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }

    public function deleteUser($id){
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    public function totalUsers(): int{
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }
    
}   