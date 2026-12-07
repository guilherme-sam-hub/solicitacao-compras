<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Paulo - Aprovador (Etapa 2)
        User::create([
            'name' => 'Paulo',
            'email' => 'paulo@teste.com',
            'password' => bcrypt('password'),
            'papel' => 'aprovador'
        ]);

        // Rafaella - Autorizadora (Etapa 4)
        User::create([
            'name' => 'Rafaella',
            'email' => 'rafaella@teste.com',
            'password' => bcrypt('password'),
            'papel' => 'autorizador'
        ]);

        // Beatriz - ADM (Etapas 3 e 5 - Orçamentos e Compras)
        User::create([
            'name' => 'Beatriz',
            'email' => 'beatriz@teste.com',
            'password' => bcrypt('password'),
            'papel' => 'adm'
        ]);
    }
}
