<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class PostTest extends TestCase
{
    public function testCanBeCreatedWithValidData(): void
    {
        $post = new Post("Mon titre", "Mon contenu", "mon-titre");

        $this->assertSame("Mon titre", $post->getTitle());
        $this->assertSame("Mon contenu", $post->getContent());
        $this->assertSame("mon-titre", $post->getSlug());
        $this->assertFalse($post->isPrivate());
    }

    public function testCannotBeCreatedWithEmptyTitle(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Post("", "Mon contenu", "mon-titre");
    }

    public function testCannotBeCreatedWithEmptyContent(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Post("Mon titre", "", "mon-titre");
    }

    public function testCannotBeCreatedWithEmptySlug(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Post("Mon titre", "Mon contenu", "");
    }

    public function testCannotBeCreatedWithInvalidSlug(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Post("Mon titre", "Mon contenu", "Mon Slug Invalide!");
    }

    public function testCanBeSetToPrivate(): void
    {
        $post = new Post("Mon titre", "Mon contenu", "mon-titre");
        $post->setPrivate(true);

        $this->assertTrue($post->isPrivate());
    }
}