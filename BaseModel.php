<?php

require_once "config.php";

abstract class BaseModel{

    protected PDO $db;
    protected $table;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->table = $this->getTableName();
    }

    abstract protected function getTableName(): string;
    abstract protected function fromArray($arr): object;
    abstract protected function toArray(): array;

    public function getAll(): array
    {
        $qry = "SELECT * FROM $this->table";

        $stmt = $this->db->prepare($qry);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $arr = [];
        foreach ($result as $key => $value) {
            $arr[] = $this->fromArray($value);
        }
        return $arr;
    }

    public function getAllByRole($table, $role)
    {
        $sql = "SELECT u.*, d.*
        FROM users u
        JOIN $table d ON d.id = u.id
        WHERE u.role = '$role' ;";
        $stm = $this->db->query($sql);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {

        $qry = "SELECT * FROM $this->table WHERE id=$id";

        $stmt = $this->db->prepare($qry);
        $stmt->execute();

        $result = $stmt->fetchAll();
        print_r($result);
    }

    public function getBy($column, $value)
    {

        $qry = "SELECT * FROM $this->table WHERE $column = $value";

        $stmt = $this->db->prepare($qry);
        $stmt->execute();

        $result = $stmt->fetchAll();
        print_r($result);
    }

    public function insert($data)
    {
        $keys = array_keys($data);

        $columns = implode(", ", $keys);
        $values = implode(", ", array_fill(0, count($data), "?"));

        $qry = "INSERT INTO $this->table ($columns) values($values)";

        $stmt = $this->db->prepare($qry);
        $stmt->execute(array_values($data));
    }



}