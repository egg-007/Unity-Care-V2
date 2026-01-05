<?php

require_once "../BaseModel.php";
require_once "../Models/Doctor.php";

class DoctorRepository extends User{


    public function getTableName(): string{
        return "doctors";
    }
    public function fromArray($arr): object{

        $config = new config();

        $doctor = new Doctor(
            $config->getPdo(),
            (int)$arr["id"],
            $arr["username"],
            $arr["role"],
            $arr["first_name"],
            $arr["last_name"],
            $arr["email"],
            $arr["phone_number"],
            $arr["password_hash"],
            $arr["created_at"],
            $arr["address"],
            $arr["specialization"],
            (int)$arr["dept_id"]
        );
        return $doctor;
    }
    public function toArray(): array{

    }
}