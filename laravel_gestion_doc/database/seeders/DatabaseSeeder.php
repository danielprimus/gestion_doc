<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Usuarios precargados del sistema 
     */
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Ana Contreras',   'email' => 'ana@gestiondoc.test'],
            ['name' => 'Bruno Diaz',      'email' => 'bruno@gestiondoc.test'],
            ['name' => 'Carla Estevez',   'email' => 'carla@gestiondoc.test'],
        ];

        foreach ($usuarios as $u) {

            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'     => $u['name'],
                    'password' => '12345678',
                ]
            );
        }
    }
}
