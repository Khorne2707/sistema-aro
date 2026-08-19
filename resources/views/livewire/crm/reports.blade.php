<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">Reportes</h3>

    {{-- Negocios --}}
    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Negocios</h4>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Abiertos</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $dealsOpen }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Valor en pipeline</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">${{ number_format($pipelineValue, 0) }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Ganados / Perdidos</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $dealsWon }} / {{ $dealsLost }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Tasa de cierre</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $winRate !== null ? $winRate.'%' : '—' }}</p>
        </div>
    </div>

    {{-- Seguimientos --}}
    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Seguimientos</h4>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Pendientes</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $activitiesPending }}</p>
        </div>
        <div class="bg-white border {{ $activitiesOverdue > 0 ? 'border-red-300' : 'border-gray-200' }} rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Vencidos</p>
            <p class="mt-1 text-2xl font-bold {{ $activitiesOverdue > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $activitiesOverdue }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Completados (7 días)</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $activitiesCompleted7d }}</p>
        </div>
    </div>

    {{-- Propuestas --}}
    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Propuestas</h4>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Total</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $proposalsTotal }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Enviadas</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $proposalsByStatus['sent'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Aceptadas</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $proposalsByStatus['accepted'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Tasa de aceptación</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $proposalAcceptanceRate !== null ? $proposalAcceptanceRate.'%' : '—' }}</p>
        </div>
    </div>

    {{-- Empleados Digitales --}}
    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Empleados Digitales</h4>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Tareas ejecutadas</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $tasksTotal }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Completadas</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $tasksByStatus['completed'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">Fallidas</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $tasksByStatus['failed'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-xs text-gray-500 uppercase">En proceso</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $tasksByStatus['running'] ?? 0 }}</p>
        </div>
    </div>
  </div>
</div>
