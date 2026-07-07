<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AnonimizarDatosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Iniciando proceso de anonimización de datos...');

        $usuarios = User::all();
        $contador = 0;

        foreach ($usuarios as $usuario) {
            // Si el usuario es Administrador, lo saltamos para que no pierdas tu acceso
            if ($usuario->hasRole('Administrador')) {
                continue;
            }

            // Generamos correos con apariencia real basados en su nombre y apellido
            $nombreLimpio = strtolower(explode(' ', trim($usuario->name))[0]);
            $apellidoLimpio = strtolower(explode(' ', trim($usuario->lastname1))[0]);
            $usuario->email = $nombreLimpio . '.' . $apellidoLimpio . $usuario->id . '@gmail.com';
            
            $usuario->password = Hash::make('12345678'); // Contraseña rápida para pruebas
            
            $usuario->save();
            $contador++;
        }

        $this->command->info("¡Listo! Se han anonimizado los datos de $contador usuarios.");
        $this->command->info("Todos los usuarios no-administradores ahora se conectan con:");
        $this->command->info("- Correo: primer_nombre.primer_apellido[ID]@gmail.com (Ej: juan.perez5@gmail.com)");
        $this->command->info("- Contraseña: 12345678");
    }
}
