<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testCanBeCreatedWithValidData(): void
    {
        $user = new User("John", "Doe", "john@example.com", "Password1!");

        $this->assertSame("John", $user->getFirstName());
        $this->assertSame("Doe", $user->getLastName());
        $this->assertSame("john@example.com", $user->getEmail());
        $this->assertSame(["ANONYMOUS"], $user->getRoles());
    }

    public function testCannotBeCreatedWithEmptyFirstName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("", "Doe", "john@example.com", "Password1!");
    }

    public function testCannotBeCreatedWithEmptyLastName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "", "john@example.com", "Password1!");
    }

    public function testCannotBeCreatedWithInvalidEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "Doe", "invalid", "Password1!");
    }

    public function testCannotBeCreatedWithPasswordTooShort(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "Doe", "john@example.com", "Pass1!");
    }

    public function testCannotBeCreatedWithPasswordWithoutNumber(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "Doe", "john@example.com", "Password!");
    }

    public function testCannotBeCreatedWithPasswordWithoutUppercase(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "Doe", "john@example.com", "password1!");
    }

    public function testCannotBeCreatedWithPasswordWithoutSpecialChar(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "Doe", "john@example.com", "Password1");
    }

    public function testCannotBeCreatedWithInvalidRole(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User("John", "Doe", "john@example.com", "Password1!", ["SUPERADMIN"]);
    }

    public function testAnonymousIsRemovedWhenUserRoleIsAdded(): void
    {
        $user = new User("John", "Doe", "john@example.com", "Password1!");
        $user->addRole("USER");

        $this->assertNotContains("ANONYMOUS", $user->getRoles());
        $this->assertContains("USER", $user->getRoles());
    }

    public function testAddRole(): void
    {
        $user = new User("John", "Doe", "john@example.com", "Password1!");
        $roles = $user->addRole("USER");

        $this->assertContains("USER", $roles);
    }

    public function testRemoveRole(): void
    {
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["USER"]);
        $roles = $user->removeRole("USER");

        $this->assertSame(["ANONYMOUS"], $roles);
    }
}