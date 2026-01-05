<?php

require_once "BaseModel.php";
require_once "../Models/User.php";

abstract class UserRepository extends BaseModel{

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    

}