<?php

include_once "../BaseModel.php";
include_once "../Models/Department.php";

class DepartmentRepository extends BaseModel
{
    protected function getTableName(): string
    {
        return "departments";
    }

    public function fromArray($arr): object
    {
        $department = new Department(
            (int)$arr["id"],
            $arr["name"],
            $arr["location"],
            $arr["created_at"]
        );
        return $department;
    }

    public function toArray(): array
    {
        return [];
    }


    public function getAllDepartmentsWithDoctorCount(): array
    {
        $query = "
            SELECT d.*, COUNT(doc.id) as doctor_count
            FROM departments d
            LEFT JOIN doctors doc ON doc.department_id = d.id
            LEFT JOIN users u ON doc.id = u.id AND u.role = 'doctor'
            GROUP BY d.id
            ORDER BY d.name ASC
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function totalDepartments(): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    public function deleteDepartment(int $id): bool
    {
        return $this->deleteById($id);
    }

    public function addDepartment(array $data): int
    {
        $qry = "INSERT INTO {$this->table} (name, location, created_at)
                VALUES (:name, :location, :created_at)";
        $stmt = $this->db->prepare($qry);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function updateDepartment(int $id, array $data): bool
    {
        $data['id'] = $id;
        $qry = "UPDATE {$this->table} SET 
                    name = :name, 
                    location = :location 
                WHERE id = :id";
        $stmt = $this->db->prepare($qry);
        return $stmt->execute($data);
    }

    public function showAllDepartments(): array
    {
        return $this->getAll();
    }

}