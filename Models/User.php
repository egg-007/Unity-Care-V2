<?php
class User
{
    protected $id;
    protected $username;
    protected $role;
    protected $first_name;
    protected $last_name;
    protected $email;
    protected $phone_number;
    protected $password_hash;
    protected $address;
    protected $created_at;

    public function __construct(
        $id,
        $username,
        $role,
        $first_name,
        $last_name,
        $email,
        $phone_number,
        $password_hash,
        $address,
        $created_at
    ) 
    {
        $this->id = $id;
        $this->username = $username;
        $this->role = $role;
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email;
        $this->phone_number = $phone_number;
        $this->password_hash = $password_hash;
        $this->address = $address;
        $this->created_at = $created_at;
    }

    // GETTERS
    public function getId(): int
    {
        return $this->id;
    }
    public function getUserName(): string
    {
        return $this->username;
    }
    public function getFirstName(): string
    {
        return $this->first_name;
    }
    public function getLastName(): string
    {
        return $this->last_name;
    }
    public function getRole(): string
    {
        return $this->role;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getPhoneNumber(): string
    {
        return $this->phone_number;
    }
    public function getPassword_hash(): string
    {
        return $this->password_hash;
    }
    public function getAddress(): string
    {
        return $this->address;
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
    public function setUserName($username): void
    {
        $this->username = $username;
    }
    public function setFirstName($first_name): void
    {
        $this->first_name = $first_name;
    }
    public function setLastName($last_name): void
    {
        $this->last_name = $last_name;
    }
    public function setRole($role): void
    {
        $this->role = $role;
    }
    public function setEmail($email): void
    {
        $this->email = $email;
    }
    public function setPhoneNumber($phone_number): void
    {
        $this->phone_number = $phone_number;
    }
    public function setPassword_hash($password_hash): void
    {
        $this->password_hash = $password_hash;
    }
    public function setAddress($address): void
    {
        $this->address = $address;
    }
    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }
}
