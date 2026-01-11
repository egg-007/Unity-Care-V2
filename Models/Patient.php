<?php

require_once "user.php";

class Patient extends User
{
    private $gender;
    private $dateOfBirth;

    public function __construct(
        string $gender,
        string $dateOfBirth
    ) {
        $this->gender = $gender;
        $this->dateOfBirth = $dateOfBirth;
    }


    // GETTERS
    public function getGender(): string
    {
        return $this->gender;
    }
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }

    // SETTERS

    public function setGender($gender): void
    {
        $this->gender = $gender;
    }
    public function setDateOfBirth($dateOfBirth): void
    {
        $this->dateOfBirth = $dateOfBirth;
    }
}
