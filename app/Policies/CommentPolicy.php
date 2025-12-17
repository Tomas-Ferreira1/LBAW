<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the comment.
     */
    public function view(?User $user, Comment $comment): bool
    {
        if ($comment->isactive) {
            return true;
        }

        if ($user) {
            return $this->viewhidden($user, $comment);
        }

        return false;
    }

    /**
     * Determine whether the user can view a hidden comment.
     */
    public function viewhidden(User $user, Comment $comment): bool
    {
        return $user->id === $comment->author_id || (bool) $user->is_admin;
    }

    /**
     * Determine whether the user can update the comment.
     */
    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->author_id;
    }

    /**
     * Determine whether the user can delete the comment.
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->author_id;
    }

    public function interact(User $user, Comment $comment): bool
    {
        return $user->id !== $comment->author_id;
    }

    public function hide(User $user, Comment $comment): bool
    {
        if (!$comment->isactive) return false;

        return $user->id === $comment->author_id || $user->is_admin;
    }

    public function unhide(User $user, Comment $comment): bool
    {
        if ($comment->isactive) return false;

        return $user->id === $comment->author_id || (bool) $user->is_admin;
    }
}
