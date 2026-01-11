<?php

include_once "../BaseModel.php";
include_once "../Models/Prescription.php";

class PrescriptionRepository extends BaseModel
{
    public function getTableName(): string
    {
        return "prescriptions";
    }

    public function fromArray($arr): object
    {
        $prescription = new Prescription(
            (int)$arr["id"],
            (int)$arr["name"],
            (int)$arr["instructions"],
            (int)$arr["created_at"]
        );
        return $prescription;
    }
    public function toArray(): array
    {
        return [];
    }

    public function addPrescription(array $data): int
    {
        $qry = "INSERT INTO {$this->table} (name, instructions, created_at)
                VALUES (:name, :instructions, :created_at)";

        $stmt = $this->db->prepare($qry);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }
    public function totalPrescriptions(): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }
    public function deletePrescription(int $id): bool
    {
        return $this->deleteById($id);
    }
    public function updatePrescription(int $id, array $data): bool
    {
        $data['id'] = $id;
        $qry = "UPDATE {$this->table} SET
                    name = :name,
                    instructions = :instructions
                WHERE id = :id";

        $stmt = $this->db->prepare($qry);
        return $stmt->execute($data);
    }

}