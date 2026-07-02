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

            // Cambiamos correos y contraseñas por defecto
            $usuario->email = 'usuario' . $usuario->id . '@ejemplo.com';
            $usuario->password = Hash::make('12345678'); // Contraseña rápida para pruebas
            
            // Opcional: También reemplazamos nombres, CIs y celulares para total privacidad
            $usuario->name = 'Usuario';
            $usuario->lastname1 = 'Anonimo';
            $usuario->lastname2 = $usuario->id;
            $usuario->CI = '00000' . $usuario->id;
            $usuario->Celular = '70000000'; // Número falso

            $usuario->save();
            $contador++;
        }

        $this->command->info("¡Listo! Se han anonimizado los datos de $contador usuarios.");
        $this->command->info("Todos los usuarios no-administradores ahora se conectan con:");
        $this->command->info("- Correo: usuario[ID]@ejemplo.com");
        $this->command->info("- Contraseña: 12345678");
    }
}
