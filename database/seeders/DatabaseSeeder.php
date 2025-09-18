<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Chama os seeders na ordem que quiser
        $this->call([
            AdminSeeder::class,
            PlanosSeeder::class,
            CoberturasSeeder::class,
            AtualizarFaixaEtariaSeeder::class,
        ]);
    }
}
