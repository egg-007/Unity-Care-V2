<?php
class Prescription
{
    private $id;
    private $name;
    private $instructions;
    private $created_at;

    public function __construct(
        int $id,
        string $name,
        string $instructions,
        string $created_at
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->instructions = $instructions;
        $this->created_at = $created_at;
    }


    // GETTERS
    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }

    public function getInstructions(): string
    {
        return $this->instructions;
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
    public function setName($name): void
    {
        $this->name = $$name;
    }
    public function setInstructions($instructions): void
    {
        $this->instructions = $instructions;
    }

    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }
}
