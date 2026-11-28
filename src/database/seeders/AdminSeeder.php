<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Actividad 11: crea (o actualiza) el administrador de la tienda.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@tokio.test'],
            ['name' => 'Administradora', 'password' => bcrypt('admin1234')]
        );

        // role no está en $fillable, así que se asigna a mano
        $admin->role = 'admin';
        $admin->save();
    }
}
