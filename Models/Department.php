<?php

class department
{
    private $id;
    private $name;
    private $location;
    private $created_at;

    public function __construct(
        int $id,
        string $name,
        string $location,
        string $created_at
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->location = $location;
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

    public function getLocation(): string
    {
        return $this->location;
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
        $this->name = $name;
    }
    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }
    public function setLocation($location): void
    {
        $this->location = $location;
    }
}