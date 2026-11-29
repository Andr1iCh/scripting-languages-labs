<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $createPost = Permission::findOrCreate('createPost', 'web');
        $updatePost = Permission::findOrCreate('updatePost', 'web');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost', 'web');
        $createMovie = Permission::findOrCreate('createMovie', 'web');
        $updateMovie = Permission::findOrCreate('updateMovie', 'web');
        $updateOwnMovie = Permission::findOrCreate('updateOwnMovie', 'web');
        $deleteMovie = Permission::findOrCreate('deleteMovie', 'web');
        $deleteOwnUpcomingMovie = Permission::findOrCreate('deleteOwnUpcomingMovie', 'web');

        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions([
            $createPost,
            $updateOwnPost,
        ]);

        $editor = Role::findOrCreate('film-editor', 'web');
        $editor->syncPermissions([
            $createMovie,
            $updateOwnMovie,
            $deleteOwnUpcomingMovie,
        ]);

        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            $createPost,
            $updatePost,
            $updateOwnPost,
            $createMovie,
            $updateMovie,
            $deleteMovie,
        ]);
    }
}
