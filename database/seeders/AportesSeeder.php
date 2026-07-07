<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inscritos;
use App\Models\Aportes;
use App\Models\Cursos;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AportesSeeder extends Seeder
{
    public function run()
    {
        $this->command->info("Generando aportes y pagos de prueba...");

        // Buscar inscritos que no tengan aportes asociados
        $inscripciones = Inscritos::with(['estudiantes', 'cursos'])->get();
        
        $tiposPago = ['Transferencia', 'QR', 'Efectivo', 'Depósito Bancario'];

        foreach ($inscripciones as $inscrito) {
            $curso = $inscrito->cursos;
            $estudiante = $inscrito->estudiantes;

            // Saltar si por alguna razón no hay estudiante o curso
            if (!$curso || !$estudiante) continue;
            if ($curso->precio <= 0) continue; // Si es gratis, no generamos aporte.

            // Verificar si ya tiene pago registrado
            $existe = Aportes::where('estudiante_id', $estudiante->id)
                             ->where('cursos_id', $curso->id)
                             ->exists();

            if (!$existe) {
                // Fechas aleatorias desde la inscripción
                $fechaPago = Carbon::parse($inscrito->created_at)->addDays(rand(0, 5));

                // 20% de probabilidad de tener deuda pendiente (para que se vea bonito en el reporte)
                $deuda = rand(1, 100) <= 20;

                $montoAPagar = $curso->precio;

                if ($deuda) {
                    // Pago parcial
                    $montoPagado = round(rand(10, $montoAPagar - 10), 2);
                    $restante = round($montoAPagar - $montoPagado, 2);
                } else {
                    // Pago total
                    $montoPagado = $montoAPagar;
                    $restante = 0;
                }

                $tipo = $tiposPago[array_rand($tiposPago)];

                Aportes::create([
                    'codigopago' => strtoupper(Str::random(8)),
                    'pagante' => $estudiante->name . ' ' . $estudiante->lastname1 . ' ' . $estudiante->lastname2,
                    'paganteci' => $estudiante->CI ?? rand(1000000, 9999999),
                    'datosEstudiante' => $estudiante->name . ' ' . $estudiante->lastname1 . ' - CI: ' . ($estudiante->CI ?? rand(1000000, 9999999)),
                    'DescripcionDelPago' => 'Pago por concepto de inscripción al curso: ' . $curso->nombreCurso,
                    'monto_pagado' => $montoPagado,
                    'monto_a_pagar' => $montoAPagar,
                    'restante_a_pagar' => $restante,
                    'saldo' => 0,
                    'comprobante' => 'comprobantes/demo_pago.jpg',
                    'tipopago' => $tipo,
                    'estudiante_id' => $estudiante->id,
                    'cursos_id' => $curso->id,
                    'created_at' => $fechaPago,
                    'updated_at' => $fechaPago,
                ]);

                // Actualizar estado de pago en el inscrito según la deuda
                $inscrito->update([
                    'pago_completado' => !$deuda
                ]);
            }
        }

        $this->command->info("¡Seeder de Aportes completado exitosamente!");
    }
}
