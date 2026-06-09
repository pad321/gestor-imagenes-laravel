<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Album;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buscamos o creamos al usuario de prueba ID 1 [cite: 72]
        $user = User::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Consumimos la API externa de JSONPlaceholder [cite: 70]
        $response = Http::get('https://jsonplaceholder.typicode.com/albums', [
            'userId' => 1,
            '_limit' => 5,
        ]);

        if ($response->successful()) {
            foreach ($response->json() as $item) {
                Album::firstOrCreate(
                    ['title' => $item['title'], 'user_id' => $user->id],
                    ['description' => 'Importado desde JSONPlaceholder']
                );
            }
        }
    }
}