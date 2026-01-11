<?php
class Appointment
{
    private $id;
    private $date;
    private $time;
    private $status;
    private $doctor_id;
    private $reason;
    private $patient_id;
    private $created_at;

    public function __construct(
        null|int $id,
        string $date,
        string $time,
        string $status,
        int $doctor_id,
        string $reason,
        int $patient_id,
        string $created_at
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->time = $time;
        $this->status = $status;
        $this->doctor_id = $doctor_id;
        $this->reason = $reason;
        $this->patient_id = $patient_id;
        $this->created_at = $created_at;
    }


    // GETTERS
    public function getId(): int
    {
        return $this->id;
    }
    public function getDate(): string
    {
        return $this->date;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getDoctorId(): string
    {
        return $this->doctor_id;
    }
    public function getTime(): string
    {
        return $this->time;
    }
    public function getReason(): string
    {
        return $this->reason;
    }
    public function getPatientId(): string
    {
        return $this->patient_id;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }

    // SETTERS

    public function setId($id): void
    {
        $this->id = $id;
    }
    public function setDate($date): void
    {
        $this->date = $date;
    }
    public function setStatus($status): void
    {
        $this->status = $status;
    }
    public function setDoctorId($doctor_id): void
    {
        $this->doctor_id = $doctor_id;
    }
    public function setTime($time): void
    {
        $this->time = $time;
    }
    public function setReason($reason): void
    {
        $this->reason = $reason;
    }
    public function setPatientId($patient_id): void
    {
        $this->patient_id = $patient_id;
    }

    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }
}
