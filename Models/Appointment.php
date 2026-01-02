<?php
class Appointment{
    protected $id;
    protected $date;
    protected $time;
    protected $status;
    protected $doctor_id;
    protected $reason;
    protected $patient_id;
    protected $created_at;

    // GETTERS
    public function getId():int{
        return $this->id;
    }
    public function getDate():string{
        return $this->date;
    }
    public function getStatus():string{
        return $this->status;
    }
    public function getDoctorId():string{
        return $this->doctor_id;
    }
    public function getTime():string{
        return $this->time;
    }
    public function getReason():string{
        return $this->reason;
    }
    public function getPatientId():string{
        return $this->patient_id;
    }

    public function getCreatedAt():string{
        return $this->created_at;
    }
    
    // SETTERS

    public function setId($id):void{
        $this->id = $id;
    }
    public function setDate($date):void{
        $this->date = $date;
    }
    public function setStatus($status):void{
        $this->status = $status;
    }
    public function setDoctorId($doctor_id):void{
        $this->doctor_id = $doctor_id;
    }
    public function setTime($time):void{
        $this->time = $time;
    }
    public function setReason($reason):void{
        $this->reason = $reason;
    }
    public function setPatientId($patient_id):void{
        $this->patient_id = $patient_id;
    }

    public function setCreatedAt($created_at):void{
        $this->created_at = $created_at;
    }
}
