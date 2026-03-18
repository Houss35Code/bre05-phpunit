<?php

declare(strict_types=1);

class Post
{
    private string $title;
    private string $content;
    private string $slug;
    private bool $private;

    public function __construct(
        string $title,
        string $content,
        string $slug,
        bool $private = false
    ) {
        $this->setTitle($title);
        $this->setContent($content);
        $this->setSlug($slug);
        $this->private = $private;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        if (empty($title)) {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }
        $this->title = $title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        if (empty($content)) {
            throw new InvalidArgumentException("Le contenu ne peut pas être vide.");
        }
        $this->content = $content;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        if (empty($slug)) {
            throw new InvalidArgumentException("Le slug ne peut pas être vide.");
        }
        if (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
            throw new InvalidArgumentException("Le slug contient des caractères invalides.");
        }
        $this->slug = $slug;
    }

    public function isPrivate(): bool
    {
        return $this->private;
    }

    public function setPrivate(bool $private): void
    {
        $this->private = $private;
    }
}