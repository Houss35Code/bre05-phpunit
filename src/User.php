<?php

declare(strict_types=1);

class User
{
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $password;
    private array $roles;

    public function __construct(
        string $firstName,
        string $lastName,
        string $email,
        string $password,
        array $roles = ["ANONYMOUS"]
    ) {
        $this->setFirstName($firstName);
        $this->setLastName($lastName);
        $this->setEmail($email);
        $this->setPassword($password);
        $this->setRoles($roles);
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        if (empty($firstName)) {
            throw new InvalidArgumentException("Le prénom ne peut pas être vide.");
        }
        $this->firstName = $firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        if (empty($lastName)) {
            throw new InvalidArgumentException("Le nom ne peut pas être vide.");
        }
        $this->lastName = $lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("L'email n'est pas valide.");
        }
        $this->email = $email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        if (strlen($password) < 8) {
            throw new InvalidArgumentException("Le mot de passe doit faire au moins 8 caractères.");
        }
        if (!preg_match('/[0-9]/', $password)) {
            throw new InvalidArgumentException("Le mot de passe doit contenir au moins un chiffre.");
        }
        if (!preg_match('/[A-Z]/', $password)) {
            throw new InvalidArgumentException("Le mot de passe doit contenir au moins une majuscule.");
        }
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            throw new InvalidArgumentException("Le mot de passe doit contenir au moins un caractère spécial.");
        }
        $this->password = $password;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): void
    {
        $validRoles = ["ANONYMOUS", "USER", "ADMIN"];

        foreach ($roles as $role) {
            if (!in_array($role, $validRoles)) {
                throw new InvalidArgumentException("Le rôle $role n'est pas valide.");
            }
        }

        if (!in_array("ANONYMOUS", $roles) && empty($roles)) {
            throw new InvalidArgumentException("Le tableau de rôles doit contenir au moins ANONYMOUS.");
        }

        if ((in_array("USER", $roles) || in_array("ADMIN", $roles)) && in_array("ANONYMOUS", $roles)) {
            $roles = array_filter($roles, fn($r) => $r !== "ANONYMOUS");
            $roles = array_values($roles);
        }

        $this->roles = $roles;
    }

    public function addRole(string $newRole): array
    {
        $roles = $this->roles;
        $roles[] = $newRole;
        $this->setRoles($roles);
        return $this->roles;
    }

    public function removeRole(string $role): array
    {
        $roles = array_filter($this->roles, fn($r) => $r !== $role);
        $roles = array_values($roles);

        if (empty($roles)) {
            $roles = ["ANONYMOUS"];
        }

        $this->roles = $roles;
        return $this->roles;
    }
}