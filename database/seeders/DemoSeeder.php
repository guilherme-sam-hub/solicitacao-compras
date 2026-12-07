<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Substituir e-mails pelos contatos reais da equipe ao publicar
        $usuarios = [
        ['name' => 'Maria Solicitante', 'email' => 'maria@example.com',
            'papel' => 'solicitante'],
        ['name' => 'Paulo (Aprovação)', 'email' => 'paulo@example.com',
            'papel' => 'aprovador'],
        ['name' => 'Equipe ADM',        'email' => 'adm@example.com',
             'papel' => 'adm'],
        ['name' => 'Rafaella (Compras)', 'email' => 'rafaella@example.com',
            'papel' => 'autorizador'],
        ];

        foreach ($usuarios as $u) {
            User::create([
                'name' => $u['name'],
                'email' => $u['email'],
                'password' => Hash::make('senha123'),
                'papel' => $u['papel'],
            ]);
        }
    }
}
