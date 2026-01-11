<?php

require_once "user.php";

class Doctor extends User
{
    private $specialization;
    private $departmentId;

    public function __construct(
        string $specialization,
        int $departmentId
    ) {
        $this->specialization = $specialization;
        $this->departmentId = $departmentId;
    }


    // GETTERS
    public function getSpecialization(): string
    {
        return $this->specialization;
    }
    public function getDepartmentId(): string
    {
        return $this->departmentId;
    }

    // SETTERS

    public function setSpecialization($specialization): void
    {
        $this->specialization = $specialization;
    }
    public function setDepartmentId($departmentId): void
    {
        $this->departmentId = $departmentId;
    }
}
