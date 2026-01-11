<?php

require_once "config/config.php";

abstract class BaseModel{

    protected PDO $db;
    protected $table;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->table = $this->getTableName();
    }

    abstract protected function getTableName(): string;
    abstract protected function fromArray($data): object;
    abstract protected function toArray(): array;


    public function getAll(): array
    {
        $qry = "SELECT * FROM {$this->table}";

        $stmt = $this->db->prepare($qry);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => $this->fromArray($row), $results);
    }


    public function getById($id)
    {

        $qry = "SELECT * FROM {$this->table} WHERE id=:id";

        $stmt = $this->db->prepare($qry);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $this->fromArray($result) : null;
    }

    public function getByValue($column, $value)
    {

        $qry = "SELECT * FROM {$this->table} WHERE {$column} = :value";

        $stmt = $this->db->prepare($qry);
        $stmt->execute(['value' => $value]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => $this->fromArray($row), $result);
    }

    public function deleteById($id){
        $qry = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($qry);
        return $stmt->execute(['id' => $id]);
    }

    public function deleteByIdDP($id,$data){
        if($data === "doctors" || $data === "patients"){
            $query = "
            DELETE u, d
            FROM users u
            INNER JOIN {$data} d ON d.id = u.id
            WHERE u.id = :id";
        }
        else
            $query = "DELETE FROM {$data} WHERE id = :id";

        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

}