<?php

namespace App\Exports;

use App\Models\Aportes;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class AportesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $fechaInicio;
    protected $fechaFin;

    public function __construct($fechaInicio = null, $fechaFin = null)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function collection()
    {
        $query = Aportes::with(['user', 'curso']);

        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->fechaInicio)->startOfDay(),
                Carbon::parse($this->fechaFin)->endOfDay()
            ]);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Estudiante / Pagante',
            'Carnet de Identidad',
            'Curso',
            'Fecha de Registro',
            'Monto a Pagar (Bs.)',
            'Monto Cancelado (Bs.)',
            'Saldo Restante (Bs.)',
            'Estado'
        ];
    }

    public function map($aporte): array
    {
        $estado = $aporte->restante_a_pagar == 0 ? 'Pagado Totalmente' : 'Pago Pendiente';

        return [
            $aporte->id,
            $aporte->datosEstudiante,
            $aporte->paganteci ?? $aporte->user->CI ?? 'N/A',
            $aporte->curso->nombreCurso ?? 'N/A',
            Carbon::parse($aporte->created_at)->format('d/m/Y H:i'),
            number_format($aporte->monto_a_pagar, 2),
            number_format($aporte->monto_pagado, 2),
            number_format($aporte->restante_a_pagar, 2),
            $estado
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'color' => ['rgb' => '145da0']]],
        ];
    }
}
