<?php 
include_once "../BaseModel.php";
include_once "../Models/Patient.php";

class PatientRepository extends BaseModel{
    public function getTableName(): string{
        return "patients";
    }
    public function fromArray($arr): object{

        $patient = new Patient(
            $arr["gender"],
            $arr["date_of_birth"]
        );
        return $patient;
    }
    public function toArray(): array{
        return [];
    }

    public function deletePatient(int $id): bool
    {
        return $this->deleteById($id);
    }

    public function addPatient(array $data): int
    {
        $qry = "INSERT INTO {$this->table} (gender, date_of_birth)
                VALUES  (:gender, :date_of_birth)";
        $stmt = $this->db->prepare($qry);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }
    public function updatePatient(int $id, array $data): bool
    {
        $data['id'] = $id;
        $qry = "UPDATE {$this->table} SET
                    gender = :  gender,
                    date_of_birth = :date_of_birth 
                WHERE id = :id";
        $stmt = $this->db->prepare($qry);
        return $stmt->execute($data);
    }
    public function totalPatients(): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    public function patientAVGAge() : float {
        $qry = "SELECT AVG(TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE())) as avg_age FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float)$result['avg_age'];
    }

    public function countPatientsByGender(string $gender): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table} WHERE gender = :gender";
        $stmt = $this->db->prepare($qry);
        $stmt->execute(['gender' => $gender]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    public function getPatientsByAgeRange(int $minAge, int $maxAge): array
    {
        $qry = "
            SELECT * FROM {$this->table} 
            WHERE TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN :minAge AND :maxAge
        ";
        $stmt = $this->db->prepare($qry);
        $stmt->execute(['minAge' => $minAge, 'maxAge' => $maxAge]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function showAllPatients(): array
    {
        return $this->getAll();
    }

}