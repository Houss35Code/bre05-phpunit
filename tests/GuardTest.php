<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class GuardTest extends TestCase
{
    // giveAccess — post privé + ANONYMOUS => exception
    public function testGiveAccessPrivatePostAnonymousUserThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $post = new Post("Titre", "Contenu", "titre", true);
        $user = new User("John", "Doe", "john@example.com", "Password1!");

        $guard = new Guard();
        $guard->giveAccess($post, $user);
    }

    // giveAccess — post privé + USER => devient ADMIN
    public function testGiveAccessPrivatePostUserBecomesAdmin(): void
    {
        $post = new Post("Titre", "Contenu", "titre", true);
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["USER"]);

        $guard = new Guard();
        $guard->giveAccess($post, $user);

        $this->assertContains("ADMIN", $user->getRoles());
    }

    // giveAccess — post privé + ADMIN => rien ne se passe
    public function testGiveAccessPrivatePostAdminUserUnchanged(): void
    {
        $post = new Post("Titre", "Contenu", "titre", true);
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["ADMIN"]);

        $guard = new Guard();
        $guard->giveAccess($post, $user);

        $this->assertSame(["ADMIN"], $user->getRoles());
    }

    // giveAccess — post public + ANONYMOUS => devient USER
    public function testGiveAccessPublicPostAnonymousBecomesUser(): void
    {
        $post = new Post("Titre", "Contenu", "titre");
        $user = new User("John", "Doe", "john@example.com", "Password1!");

        $guard = new Guard();
        $guard->giveAccess($post, $user);

        $this->assertContains("USER", $user->getRoles());
        $this->assertNotContains("ANONYMOUS", $user->getRoles());
    }

    // giveAccess — post public + USER => rien ne se passe
    public function testGiveAccessPublicPostUserUnchanged(): void
    {
        $post = new Post("Titre", "Contenu", "titre");
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["USER"]);

        $guard = new Guard();
        $guard->giveAccess($post, $user);

        $this->assertSame(["USER"], $user->getRoles());
    }

    // removeAccess — post privé + ANONYMOUS => rien ne se passe
    public function testRemoveAccessPrivatePostAnonymousUnchanged(): void
    {
        $post = new Post("Titre", "Contenu", "titre", true);
        $user = new User("John", "Doe", "john@example.com", "Password1!");

        $guard = new Guard();
        $guard->removeAccess($post, $user);

        $this->assertSame(["ANONYMOUS"], $user->getRoles());
    }

    // removeAccess — post privé + USER => devient ANONYMOUS
    public function testRemoveAccessPrivatePostUserBecomesAnonymous(): void
    {
        $post = new Post("Titre", "Contenu", "titre", true);
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["USER"]);

        $guard = new Guard();
        $guard->removeAccess($post, $user);

        $this->assertSame(["ANONYMOUS"], $user->getRoles());
    }

    // removeAccess — post privé + ADMIN => devient USER
    public function testRemoveAccessPrivatePostAdminBecomesUser(): void
    {
        $post = new Post("Titre", "Contenu", "titre", true);
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["ADMIN"]);

        $guard = new Guard();
        $guard->removeAccess($post, $user);

        $this->assertSame(["USER"], $user->getRoles());
    }

    // removeAccess — post public + ANONYMOUS => rien ne se passe
    public function testRemoveAccessPublicPostAnonymousUnchanged(): void
    {
        $post = new Post("Titre", "Contenu", "titre");
        $user = new User("John", "Doe", "john@example.com", "Password1!");

        $guard = new Guard();
        $guard->removeAccess($post, $user);

        $this->assertSame(["ANONYMOUS"], $user->getRoles());
    }

    // removeAccess — post public + USER => devient ANONYMOUS
    public function testRemoveAccessPublicPostUserBecomesAnonymous(): void
    {
        $post = new Post("Titre", "Contenu", "titre");
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["USER"]);

        $guard = new Guard();
        $guard->removeAccess($post, $user);

        $this->assertSame(["ANONYMOUS"], $user->getRoles());
    }

    // removeAccess — post public + ADMIN => devient USER
    public function testRemoveAccessPublicPostAdminBecomesUser(): void
    {
        $post = new Post("Titre", "Contenu", "titre");
        $user = new User("John", "Doe", "john@example.com", "Password1!", ["ADMIN"]);

        $guard = new Guard();
        $guard->removeAccess($post, $user);

        $this->assertSame(["USER"], $user->getRoles());
    }
}