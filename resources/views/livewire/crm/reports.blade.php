<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-900">Reportes</h3>
        <a href="{{ route('crm.reports.pdf') }}" target="_blank"
           class="inline-flex items-center gap-2 rounded-md bg-accent px-4 py-2 text-sm font-medium text-white hover:bg-accent-hover transition">
            Exportar PDF
        </a>
    </div>

    {{-- Negocios --}}
    <h4 class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400 mb-3">Negocios</h4>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Abiertos</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $dealsOpen }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Valor en pipeline</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">${{ number_format($pipelineValue, 0) }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Ganados / Perdidos</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $dealsWon }} / {{ $dealsLost }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Tasa de cierre</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $winRate !== null ? $winRate.'%' : '—' }}</p>
        </div>
    </div>
    <div class="bg-white border border-slate-200 rounded-lg p-5 mb-8">
        @php $dealsMax = max($dealsWon, $dealsLost, 1); @endphp
        <x-report-bar label="Ganados" :value="$dealsWon" :max="$dealsMax" color="bg-emerald-500" />
        <x-report-bar label="Perdidos" :value="$dealsLost" :max="$dealsMax" color="bg-rose-400" />
    </div>

    {{-- Seguimientos --}}
    <h4 class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400 mb-3">Seguimientos</h4>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Pendientes</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $activitiesPending }}</p>
        </div>
        <div class="bg-white border {{ $activitiesOverdue > 0 ? 'border-rose-300' : 'border-slate-200' }} rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Vencidos</p>
            <p class="mt-1 text-2xl font-bold {{ $activitiesOverdue > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ $activitiesOverdue }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Completados (7 días)</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $activitiesCompleted7d }}</p>
        </div>
    </div>

    {{-- Propuestas --}}
    <h4 class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400 mb-3">Propuestas</h4>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Total</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $proposalsTotal }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Enviadas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $proposalsByStatus['sent'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Aceptadas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $proposalsByStatus['accepted'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Tasa de aceptación</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $proposalAcceptanceRate !== null ? $proposalAcceptanceRate.'%' : '—' }}</p>
        </div>
    </div>
    <div class="bg-white border border-slate-200 rounded-lg p-5 mb-8">
        @php $proposalsMax = max($proposalsByStatus->max() ?? 0, 1); @endphp
        <x-report-bar label="Borrador" :value="$proposalsByStatus['draft'] ?? 0" :max="$proposalsMax" color="bg-slate-400" />
        <x-report-bar label="Enviada" :value="$proposalsByStatus['sent'] ?? 0" :max="$proposalsMax" color="bg-accent" />
        <x-report-bar label="Aceptada" :value="$proposalsByStatus['accepted'] ?? 0" :max="$proposalsMax" color="bg-emerald-500" />
        <x-report-bar label="Rechazada" :value="$proposalsByStatus['rejected'] ?? 0" :max="$proposalsMax" color="bg-rose-400" />
    </div>

    {{-- Empleados Digitales --}}
    <h4 class="font-mono text-xs font-medium uppercase tracking-wider text-slate-400 mb-3">Empleados Digitales</h4>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Tareas ejecutadas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $tasksTotal }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Completadas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $tasksByStatus['completed'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Fallidas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $tasksByStatus['failed'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-slate-400">En proceso</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $tasksByStatus['running'] ?? 0 }}</p>
        </div>
    </div>
    <div class="bg-white border border-slate-200 rounded-lg p-5">
        @php $tasksMax = max($tasksByStatus->max() ?? 0, 1); @endphp
        <x-report-bar label="Pendiente" :value="$tasksByStatus['pending'] ?? 0" :max="$tasksMax" color="bg-slate-400" />
        <x-report-bar label="En proceso" :value="$tasksByStatus['running'] ?? 0" :max="$tasksMax" color="bg-accent" />
        <x-report-bar label="Completada" :value="$tasksByStatus['completed'] ?? 0" :max="$tasksMax" color="bg-emerald-500" />
        <x-report-bar label="Fallida" :value="$tasksByStatus['failed'] ?? 0" :max="$tasksMax" color="bg-rose-400" />
    </div>
  </div>
</div>
