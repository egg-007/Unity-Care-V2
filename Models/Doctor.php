<?php

require_once "user.php";

class Doctor extends User{
    protected $specialization;
    protected $departmentId;

    // GETTERS
    public function getSpecialization():string{
        return $this->specialization;
    }
    public function getDepartmentId():string{
        return $this->departmentId;
    }
    
    // SETTERS

    public function setSpecialization($specialization):void{
        $this->specialization = $specialization;
    }
    public function setDepartmentId($departmentId):void{
        $this->departmentId = $departmentId;
    }
}
