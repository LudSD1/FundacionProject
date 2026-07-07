<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Pagos</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #145da0; padding-bottom: 10px; }
        .header h1 { color: #145da0; font-size: 24px; margin: 0 0 5px 0; }
        .header p { color: #555; margin: 0; font-size: 14px; }
        .filters { margin-bottom: 20px; color: #666; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #145da0; color: white; text-align: left; padding: 10px; font-size: 11px; text-transform: uppercase; }
        td { padding: 8px 10px; border-bottom: 1px solid #ddd; font-size: 11px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 10px; font-weight: bold; }
        .badge-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .footer { position: fixed; bottom: -20px; left: 0; right: 0; text-align: center; font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 10px; }
        .totals-box { width: 100%; margin-top: 20px; border: 1px solid #ddd; border-radius: 5px; page-break-inside: avoid; }
        .totals-box th, .totals-box td { background: none; color: #333; padding: 8px 15px; border: none; border-bottom: 1px solid #ddd; }
        .totals-box .header-total { background-color: #f2f2f2; font-weight: bold; color: #333; border-bottom: 2px solid #ddd; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE PAGOS Y APORTES</h1>
        <p>Fundación Grado - Sistema de Tesorería</p>
    </div>

    <div class="filters">
        <strong>Fecha de Genereación:</strong> {{ now()->format('d/m/Y H:i') }} <br>
        @if($fechaInicio && $fechaFin)
            <strong>Filtro de Fechas:</strong> Del {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
        @else
            <strong>Filtro de Fechas:</strong> Todos los registros históricos
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Estudiante</th>
                <th>Curso</th>
                <th>Fecha Pag.</th>
                <th class="text-right">Total Bs.</th>
                <th class="text-right">Pagado Bs.</th>
                <th class="text-right">Saldo Bs.</th>
                <th class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aportes as $aporte)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $aporte->datosEstudiante }}</strong><br>
                        <span style="font-size: 9px; color: #777;">CI: {{ $aporte->paganteci ?? $aporte->user->CI ?? 'N/A' }}</span>
                    </td>
                    <td>{{ Str::limit($aporte->curso->nombreCurso ?? 'N/A', 40) }}</td>
                    <td>{{ \Carbon\Carbon::parse($aporte->created_at)->format('d/m/Y') }}<br><span style="font-size: 9px; color: #777;">{{ \Carbon\Carbon::parse($aporte->created_at)->format('H:i') }}</span></td>
                    <td class="text-right">{{ number_format($aporte->monto_a_pagar, 2) }}</td>
                    <td class="text-right text-success fw-bold">{{ number_format($aporte->monto_pagado, 2) }}</td>
                    <td class="text-right">{{ number_format($aporte->restante_a_pagar, 2) }}</td>
                    <td class="text-center">
                        @if($aporte->restante_a_pagar == 0)
                            <span class="badge badge-success">Pagado</span>
                        @else
                            <span class="badge badge-warning">En Deuda</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4">No se encontraron pagos en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals-box" style="width: 50%; margin-left: auto;">
        <tr class="header-total">
            <th colspan="2" style="text-align: center;">Resumen de Totales</th>
        </tr>
        <tr>
            <td><strong>Monto Total Recaudado:</strong></td>
            <td class="text-right" style="color: #155724; font-weight: bold;">{{ number_format($aportes->sum('monto_pagado'), 2) }} Bs.</td>
        </tr>
        <tr>
            <td><strong>Monto en Deuda (Pendiente):</strong></td>
            <td class="text-right" style="color: #856404; font-weight: bold;">{{ number_format($aportes->sum('restante_a_pagar'), 2) }} Bs.</td>
        </tr>
        <tr>
            <td><strong>Total General Evaluado:</strong></td>
            <td class="text-right" style="font-weight: bold;">{{ number_format($aportes->sum('monto_a_pagar'), 2) }} Bs.</td>
        </tr>
    </table>

    <div class="footer">
        <p>Página emitida por el Sistema Administrativo de Fundación Grado. Documento generado el {{ now()->format('d/m/Y H:i:s') }}.</p>
    </div>
</body>
</html>
