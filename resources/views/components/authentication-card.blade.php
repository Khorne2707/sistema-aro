@props(['title' => null, 'subtitle' => null])

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-10 sm:pt-0 bg-slate-50">
    <div>
        {{ $logo }}
    </div>

    @if ($title)
        <div class="mt-6 text-center">
            <h1 class="text-2xl font-bold text-slate-900">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div class="w-full sm:max-w-md mt-8 px-8 py-8 bg-white border border-slate-200 shadow-sm sm:rounded-xl">
        {{ $slot }}
    </div>

    <p class="mt-8 text-xs text-slate-400">Sistema ARO &middot; ARO Automatización de Negocios</p>
</div>
