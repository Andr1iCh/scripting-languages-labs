<?php

namespace App\Policies;

use App\Models\Movie;
use App\Models\User;

class MoviePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->create($user);
    }

    public function create(User $user): bool
    {
        return $user->checkPermissionTo('createMovie');
    }

    public function update(User $user, Movie $movie): bool
    {
        return $user->checkPermissionTo('updateMovie')
            || ($user->checkPermissionTo('updateOwnMovie') && $movie->user_id === $user->id);
    }

    public function delete(User $user, Movie $movie): bool
    {
        return $user->checkPermissionTo('deleteMovie')
            || ($user->checkPermissionTo('deleteOwnUpcomingMovie')
                && $movie->user_id === $user->id
                && $movie->release_date?->isAfter(today()) === true);
    }

    public function reschedule(User $user, Movie $movie): bool
    {
        return $user->checkPermissionTo('updateMovie')
            || ($this->update($user, $movie) && $movie->release_date?->isAfter(today()) === true);
    }
}
