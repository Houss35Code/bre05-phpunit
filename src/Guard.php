<?php

declare(strict_types=1);

class Guard
{
    public function giveAccess(Post $post, User $user): User
    {
        if ($post->isPrivate() && in_array("ANONYMOUS", $user->getRoles())) {
            throw new InvalidArgumentException("L'utilisateur ne peut pas être anonyme.");
        }

        if ($post->isPrivate() && in_array("USER", $user->getRoles())) {
            $user->addRole("ADMIN");
        }

        if (!$post->isPrivate() && in_array("ANONYMOUS", $user->getRoles())) {
            $user->addRole("USER");
        }

        return $user;
    }

    public function removeAccess(Post $post, User $user): User
    {
        if ($post->isPrivate() && in_array("USER", $user->getRoles())) {
            $user->removeRole("USER");
        } elseif ($post->isPrivate() && in_array("ADMIN", $user->getRoles())) {
            $user->removeRole("ADMIN");
            $user->addRole("USER");
        }

        if (!$post->isPrivate() && in_array("USER", $user->getRoles())) {
            $user->removeRole("USER");
        } elseif (!$post->isPrivate() && in_array("ADMIN", $user->getRoles())) {
            $user->removeRole("ADMIN");
            $user->addRole("USER");
        }

        return $user;
    }
}