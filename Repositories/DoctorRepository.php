<?php

include_once "../BaseModel.php";
include_once "../Models/Doctor.php";

class DoctorRepository extends BaseModel{


    public function getTableName(): string{
        return "doctors";
    }
    public function fromArray($arr): object{

        $doctor = new Doctor(
            $arr["specialization"],
            (int)$arr["department_id"]
        );
        return $doctor;
    }
    public function toArray(): array{
        return [];
    }

    public function deleteDoctor(int $id): bool
    {
        return $this->deleteById($id);
    }

    public function addDoctor(array $data): int
    {
        $qry = "INSERT INTO {$this->table} (specialization, department_id)
                VALUES (:specialization, :department_id)";

        $stmt = $this->db->prepare($qry);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function updateDoctor(int $id, array $data): bool
    {
        $data['id'] = $id;
        $qry = "UPDATE {$this->table} SET
                    specialization = :specialization,
                    department_id = :department_id
                WHERE id = :id";

        $stmt = $this->db->prepare($qry);
        return $stmt->execute($data);
    }

    public function totalDoctors(): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    

}