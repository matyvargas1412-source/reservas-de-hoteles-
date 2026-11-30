<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateHotelAdmin extends Command
{
    protected $signature = 'hotel:admin';
    protected $description = 'Crea o habilita una cuenta de administrador del hotel';

    public function handle(): int
    {
        $name = $this->ask('Nombre del administrador');
        $email = strtolower(trim((string) $this->ask('Correo electrónico')));
        $password = $this->ask('Contraseña (mínimo 10 caracteres)');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Ingresa un correo válido.');

            return self::FAILURE;
        }

        if (strlen((string) $password) < 10) {
            $this->components->error('La contraseña debe tener al menos 10 caracteres.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password), 'role' => 'master_admin', 'hotel_id' => null, 'is_active' => true],
        );

        $this->components->info("Acceso de administrador listo para {$user->email}.");

        return self::SUCCESS;
    }
}