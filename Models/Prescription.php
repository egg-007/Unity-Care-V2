<?php
class Prescription{
    protected $id;
    protected $name;
    protected $instructions;
    protected $created_at;

    // GETTERS
    public function getId():int{
        return $this->id;
    }
    public function getName():string{
        return $this->name;
    }

    public function getInstructions():string{
        return $this->instructions;
    }

    public function getCreatedAt():string{
        return $this->created_at;
    }
    
    // SETTERS

    public function setId($id):void{
        $this->id = $id;
    }
    public function setName($name):void{
        $this->name =  $$name;
    }
    public function setInstructions($instructions):void{
        $this->instructions = $instructions;
    }

    public function setCreatedAt($created_at):void{
        $this->created_at = $created_at;
    }
}
