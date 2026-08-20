<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #1f2937; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 2px solid #5E6AD2; padding-bottom: 16px; margin-bottom: 24px; }
        .header h1 { color: #5E6AD2; font-size: 20px; margin: 0 0 4px; }
        .meta { color: #6b7280; font-size: 11px; }

        h2.section { font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; margin: 24px 0 8px; }

        table.stats { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.stats td { width: 25%; padding: 10px 12px; border: 1px solid #e5e7eb; }
        table.stats .stat-label { font-size: 10px; text-transform: uppercase; color: #6b7280; }
        table.stats .stat-value { font-size: 16px; font-weight: bold; color: #111827; margin-top: 2px; }

        .bars { border: 1px solid #e5e7eb; padding: 12px 14px; }
        .bar-row { margin-bottom: 8px; }
        .bar-label { display: inline-block; width: 90px; font-size: 10px; color: #6b7280; }
        .bar-track { display: inline-block; width: 280px; height: 8px; background: #f3f4f6; border-radius: 4px; vertical-align: middle; }
        .bar-fill { height: 8px; border-radius: 4px; }
        .bar-value { display: inline-block; width: 30px; text-align: right; font-size: 11px; font-weight: bold; color: #111827; }

        .footer { margin-top: 32px; padding-top: 12px; border-top: 1px solid #e5e7eb; color: #9ca3af; font-size: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Sistema ARO</h1>
        <p class="meta">Generado el {{ now()->format('d \d\e F \d\e Y') }}</p>
    </div>

    <h2 class="section">Negocios</h2>
    <table class="stats">
        <tr>
            <td><div class="stat-label">Abiertos</div><div class="stat-value">{{ $dealsOpen }}</div></td>
            <td><div class="stat-label">Valor en pipeline</div><div class="stat-value">${{ number_format($pipelineValue, 0) }}</div></td>
            <td><div class="stat-label">Ganados / Perdidos</div><div class="stat-value">{{ $dealsWon }} / {{ $dealsLost }}</div></td>
            <td><div class="stat-label">Tasa de cierre</div><div class="stat-value">{{ $winRate !== null ? $winRate.'%' : '—' }}</div></td>
        </tr>
    </table>
    <div class="bars">
        @php $dealsMax = max($dealsWon, $dealsLost, 1); @endphp
        <x-report-bar-pdf label="Ganados" :value="$dealsWon" :max="$dealsMax" color="#10b981" />
        <x-report-bar-pdf label="Perdidos" :value="$dealsLost" :max="$dealsMax" color="#f87171" />
    </div>

    <h2 class="section">Seguimientos</h2>
    <table class="stats">
        <tr>
            <td><div class="stat-label">Pendientes</div><div class="stat-value">{{ $activitiesPending }}</div></td>
            <td><div class="stat-label">Vencidos</div><div class="stat-value">{{ $activitiesOverdue }}</div></td>
            <td><div class="stat-label">Completados (7 días)</div><div class="stat-value">{{ $activitiesCompleted7d }}</div></td>
            <td></td>
        </tr>
    </table>

    <h2 class="section">Propuestas</h2>
    <table class="stats">
        <tr>
            <td><div class="stat-label">Total</div><div class="stat-value">{{ $proposalsTotal }}</div></td>
            <td><div class="stat-label">Enviadas</div><div class="stat-value">{{ $proposalsByStatus['sent'] ?? 0 }}</div></td>
            <td><div class="stat-label">Aceptadas</div><div class="stat-value">{{ $proposalsByStatus['accepted'] ?? 0 }}</div></td>
            <td><div class="stat-label">Tasa de aceptación</div><div class="stat-value">{{ $proposalAcceptanceRate !== null ? $proposalAcceptanceRate.'%' : '—' }}</div></td>
        </tr>
    </table>
    <div class="bars">
        @php $proposalsMax = max($proposalsByStatus->max() ?? 0, 1); @endphp
        <x-report-bar-pdf label="Borrador" :value="$proposalsByStatus['draft'] ?? 0" :max="$proposalsMax" color="#9ca3af" />
        <x-report-bar-pdf label="Enviada" :value="$proposalsByStatus['sent'] ?? 0" :max="$proposalsMax" color="#5E6AD2" />
        <x-report-bar-pdf label="Aceptada" :value="$proposalsByStatus['accepted'] ?? 0" :max="$proposalsMax" color="#10b981" />
        <x-report-bar-pdf label="Rechazada" :value="$proposalsByStatus['rejected'] ?? 0" :max="$proposalsMax" color="#f87171" />
    </div>

    <h2 class="section">Empleados Digitales</h2>
    <table class="stats">
        <tr>
            <td><div class="stat-label">Tareas ejecutadas</div><div class="stat-value">{{ $tasksTotal }}</div></td>
            <td><div class="stat-label">Completadas</div><div class="stat-value">{{ $tasksByStatus['completed'] ?? 0 }}</div></td>
            <td><div class="stat-label">Fallidas</div><div class="stat-value">{{ $tasksByStatus['failed'] ?? 0 }}</div></td>
            <td><div class="stat-label">En proceso</div><div class="stat-value">{{ $tasksByStatus['running'] ?? 0 }}</div></td>
        </tr>
    </table>
    <div class="bars">
        @php $tasksMax = max($tasksByStatus->max() ?? 0, 1); @endphp
        <x-report-bar-pdf label="Pendiente" :value="$tasksByStatus['pending'] ?? 0" :max="$tasksMax" color="#9ca3af" />
        <x-report-bar-pdf label="En proceso" :value="$tasksByStatus['running'] ?? 0" :max="$tasksMax" color="#5E6AD2" />
        <x-report-bar-pdf label="Completada" :value="$tasksByStatus['completed'] ?? 0" :max="$tasksMax" color="#10b981" />
        <x-report-bar-pdf label="Fallida" :value="$tasksByStatus['failed'] ?? 0" :max="$tasksMax" color="#f87171" />
    </div>

    <div class="footer">
        Sistema ARO &middot; ARO Automatización de Negocios
    </div>
</body>
</html>
