<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class CommentPolicy
{
    public function create(User $user): bool
    {
        return $user->isReader();
    }

    public function update(User $user, Comment $comment): bool
    {
        return Gate::allows('edit-comment', $comment);
    }

    public function delete(User $user, Comment $comment): bool
    {
        return Gate::allows('delete-comment', $comment);
    }
}
