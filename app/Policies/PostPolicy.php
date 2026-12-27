<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Determine whether the user can view any posts.
     */
    public function viewAny(User $user): bool
    {
        return $this->canManagePosts($user);
    }

    /**
     * Determine whether the user can view the post.
     */
    public function view(User $user, Post $post): bool
    {
        return $this->canManagePosts($user);
    }

    /**
     * Determine whether the user can create posts.
     */
    public function create(User $user): bool
    {
        return $this->canManagePosts($user);
    }

    /**
     * Determine whether the user can update the post.
     */
    public function update(User $user, Post $post): bool
    {
        return $this->canManagePosts($user);
    }

    /**
     * Determine whether the user can delete the post.
     */
    public function delete(User $user, Post $post): bool
    {
        return $this->canManagePosts($user);
    }

    protected function canManagePosts(User $user): bool
    {
        return $user->is_active
            && in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
    }
}
