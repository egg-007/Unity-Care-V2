<?php

include_once "BaseModel.php";
include_once "../Models/Appointment.php";

class AppointmentRepository extends BaseModel
{
    public function getTableName(): string
    {
        return "appointments";
    }

    public function fromArray($arr): object
    {
        $appointment = new Appointment(
            (int)$arr["id"],
            $arr["date"],
            $arr["time"],
            $arr["status"],
            (int)$arr["doctor_id"],
            $arr["reason"],
            (int)$arr["patient_id"],
            $arr["created_at"]
        );
        return $appointment;
    }

    public function toArray(): array
    {
        return [];
    }

    public function totalOfAppointments(): int
    {
        $qry = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    public function deleteAppointment(int $id): bool
    {
        return $this->deleteById($id);
    }

    public function addAppointment(array $data): int
    {
        $qry = "INSERT INTO {$this->table} (date, time, status, doctor_id, reason, patient_id, created_at)
                VALUES (:date, :time, :status, :doctor_id, :reason, :patient_id, :created_at)";

        $stmt = $this->db->prepare($qry);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function updateAppointment(int $id, array $data): bool
    {
        $data['id'] = $id;
        $qry = "UPDATE {$this->table} SET 
                    date = :date, 
                    time = :time, 
                    status = :status, 
                    doctor_id = :doctor_id, 
                    reason = :reason, 
                    patient_id = :patient_id 
                WHERE id = :id";

        $stmt = $this->db->prepare($qry);
        return $stmt->execute($data);
    }

    public function showAllAppointments(): array
    {
        return $this->getAll();
    }
}