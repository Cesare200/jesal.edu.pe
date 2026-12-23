<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class MesaPartesUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MesaPartesRoleSeeder::class);

        $user = User::query()->firstOrNew([
            'email' => 'usuario-mesapartes@jesal.edu.pe',
        ]);

        if ($user->exists) {
            $user->syncRoles('mesa_partes');
            $this->command?->info('El usuario usuario-mesapartes ya existía; se conservó su contraseña y se sincronizó su rol.');

            return;
        }

        $temporaryPassword = bin2hex(random_bytes(18));

        $user->fill([
            'name' => 'usuario-mesapartes',
            'password' => $temporaryPassword,
        ])->save();

        $user->syncRoles('mesa_partes');

        $this->command?->info('Usuario: usuario-mesapartes@jesal.edu.pe');
        $this->command?->info('Contraseña temporal (guárdala ahora): '.$temporaryPassword);
    }
}
