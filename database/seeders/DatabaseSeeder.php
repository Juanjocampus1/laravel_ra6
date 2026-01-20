<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear 5 usuarios y entre 3 y 6 posts por usuario
        $users = User::factory()->count(5)->create();

        foreach ($users as $user) {
            $count = rand(3, 6);
            Post::factory()->count($count)->for($user)->create();
            $this->command->info("Usuario {$user->email} -> {$count} publicaciones creadas");
        }

        $this->command->info('Seed completado: usuarios y publicaciones creados.');
    }
}
