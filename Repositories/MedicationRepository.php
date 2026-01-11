<?php

include_once "../BaseModel.php";
include_once "../Models/Medication.php";    

class MedicationRepository extends BaseModel{

    public function getTableName(): string{
        return "medications";
    }
    public function fromArray($arr): object{

        $medication = new Medication(
            (int)$arr["id"],
            $arr["name"],
            $arr["instructions"],
            $arr["created_at"],
        );
        return $medication;
    }
    public function toArray(): array{
        return [];
    }

    public function addMedication(array $data): int
    {
        $qry = "INSERT INTO {$this->table} (name, instructions, created_at)
                VALUES (:name, :instructions, :created_at)";

        $stmt = $this->db->prepare($qry);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function totalMedications(): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }
    public function deleteMedication(int $id): bool
    {
        return $this->deleteById($id);
    }
    public function updateMedication(int $id, array $data): bool
    {
        $data['id'] = $id;
        $qry = "UPDATE {$this->table} SET
                    name = :name,
                    instructions = :instructions
                WHERE id = :id";

        $stmt = $this->db->prepare($qry);
        return $stmt->execute($data);
    }
    public function totalOfMedicationsForPatient(int $patientId): int
    {
        $qry = "
            SELECT COUNT(*) as total 
            FROM patient_medications 
            WHERE patient_id = :patient_id
        ";
        $stmt = $this->db->prepare($qry);
        $stmt->execute(['patient_id' => $patientId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }
}