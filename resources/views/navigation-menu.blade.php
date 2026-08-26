<nav x-data="{ open: false }" class="bg-white border-b border-slate-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 min-w-0">
            <div class="flex flex-1 min-w-0 items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-mark class="block h-7 w-auto" />
                        <span class="font-mono text-sm font-semibold tracking-[0.2em] text-slate-900">ARO</span>
                    </a>
                </div>

                <!-- Navigation Links (carrusel horizontal) -->
                <div
                    class="hidden sm:flex sm:items-center sm:ms-6 flex-1 min-w-0"
                    x-data="{ scrollNav(dir) { this.$refs.navScroll.scrollBy({ left: dir * 180, behavior: 'smooth' }) } }"
                >
                    <button type="button" x-on:click="scrollNav(-1)" class="shrink-0 p-1 text-slate-400 hover:text-slate-700">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>

                    <div x-ref="navScroll" class="flex items-center space-x-6 min-w-0 overflow-x-auto scroll-smooth px-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        <x-nav-link class="shrink-0" href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.companies.index') }}" :active="request()->routeIs('crm.companies.*')">
                            {{ __('Empresas') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.contacts.index') }}" :active="request()->routeIs('crm.contacts.*')">
                            {{ __('Contactos') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.deals.index') }}" :active="request()->routeIs('crm.deals.*')">
                            {{ __('Negocios') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.proposals.index') }}" :active="request()->routeIs('crm.proposals.*')">
                            {{ __('Propuestas') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.campaigns.index') }}" :active="request()->routeIs('crm.campaigns.*')">
                            {{ __('Campañas') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.inbox.index') }}" :active="request()->routeIs('crm.inbox.*')">
                            {{ __('Mensajes') }}
                            @php $needsReplyCount = Auth::user()->currentTeam->inboxConversations()->where('needs_reply', true)->count(); @endphp
                            @if ($needsReplyCount > 0)
                                <span class="ms-1.5 inline-flex items-center justify-center rounded-full bg-amber-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $needsReplyCount }}</span>
                            @endif
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.message-templates.index') }}" :active="request()->routeIs('crm.message-templates.*')">
                            {{ __('Mensajes Automáticos') }}
                        </x-nav-link>

                        <x-nav-link class="shrink-0" href="{{ route('crm.digital-employees.index') }}" :active="request()->routeIs('crm.digital-employees.*')">
                            {{ __('Empleados Digitales') }}
                        </x-nav-link>

                        @can('manage', Auth::user()->currentTeam)
                            <x-nav-link class="shrink-0" href="{{ route('crm.reports.index') }}" :active="request()->routeIs('crm.reports.*')">
                                {{ __('Reportes') }}
                            </x-nav-link>
                        @endcan
                    </div>

                    <button type="button" x-on:click="scrollNav(1)" class="shrink-0 p-1 text-slate-400 hover:text-slate-700">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Teams Dropdown -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center gap-2 px-3 py-2 border border-slate-200 text-sm font-medium rounded-md text-slate-700 bg-white hover:border-slate-300 focus:outline-none focus:bg-slate-50 active:bg-slate-50 transition ease-in-out duration-150">
                                        @if (Auth::user()->currentTeam->logo_url)
                                            <img src="{{ Auth::user()->currentTeam->logo_url }}" alt="{{ Auth::user()->currentTeam->name }}" class="size-5 rounded object-cover">
                                        @else
                                            <span class="flex size-5 items-center justify-center rounded bg-accent font-mono text-[9px] font-semibold text-white">
                                                {{ Str::of(Auth::user()->currentTeam->name)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('') }}
                                            </span>
                                        @endif
                                        {{ Auth::user()->currentTeam->name }}

                                        <svg class="ms-2 -me-0.5 size-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-60">
                                    <!-- Team Management -->
                                    <div class="block px-4 py-2 font-mono text-xs uppercase tracking-wider text-slate-400">
                                        {{ __('Administrar Empresa') }}
                                    </div>

                                    <!-- Team Settings -->
                                    <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                        {{ __('Configuración de la Empresa') }}
                                    </x-dropdown-link>

                                    @can('manage', Auth::user()->currentTeam)
                                        <x-dropdown-link href="{{ route('crm.meta-ads.index') }}">
                                            {{ __('Meta Ads (Lead Ads)') }}
                                        </x-dropdown-link>
                                    @endcan

                                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                        <x-dropdown-link href="{{ route('teams.create') }}">
                                            {{ __('Crear Nueva Empresa') }}
                                        </x-dropdown-link>
                                    @endcan

                                    <!-- Team Switcher -->
                                    @if (Auth::user()->allTeams()->count() > 1)
                                        <div class="border-t border-slate-200"></div>

                                        <div class="block px-4 py-2 font-mono text-xs uppercase tracking-wider text-slate-400">
                                            {{ __('Cambiar de Empresa') }}
                                        </div>

                                        @foreach (Auth::user()->allTeams() as $team)
                                            <x-switchable-team :team="$team" />
                                        @endforeach
                                    @endif
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endif

                <!-- Settings Dropdown -->
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-slate-300 transition">
                                    <img class="size-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <button type="button" class="inline-flex items-center gap-2 pe-1 rounded-full focus:outline-none transition ease-in-out duration-150">
                                    <span class="flex size-8 items-center justify-center rounded-full bg-accent font-mono text-xs font-semibold text-white">
                                        {{ Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->map(fn ($part) => Illuminate\Support\Str::substr($part, 0, 1))->take(2)->implode('') }}
                                    </span>
                                    <span class="text-sm font-medium text-slate-700">{{ Auth::user()->name }}</span>

                                    <svg class="-me-0.5 size-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 font-mono text-xs uppercase tracking-wider text-slate-400">
                                {{ __('Administrar Cuenta') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Perfil') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('Tokens de API') }}
                                </x-dropdown-link>
                            @endif

                            @if (Auth::user()->is_admin)
                                <x-dropdown-link href="{{ route('admin.companies.create') }}">
                                    {{ __('Crear Empresa Nueva (Admin)') }}
                                </x-dropdown-link>

                                <x-dropdown-link href="{{ route('admin.settings.index') }}">
                                    {{ __('Configuración de la Plataforma (Admin)') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-slate-200"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}"
                                         @click.prevent="$root.submit();">
                                    {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none focus:bg-slate-100 focus:text-slate-500 transition duration-150 ease-in-out">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.companies.index') }}" :active="request()->routeIs('crm.companies.*')">
                {{ __('Empresas') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.contacts.index') }}" :active="request()->routeIs('crm.contacts.*')">
                {{ __('Contactos') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.deals.index') }}" :active="request()->routeIs('crm.deals.*')">
                {{ __('Negocios') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.proposals.index') }}" :active="request()->routeIs('crm.proposals.*')">
                {{ __('Propuestas') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.campaigns.index') }}" :active="request()->routeIs('crm.campaigns.*')">
                {{ __('Campañas') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.inbox.index') }}" :active="request()->routeIs('crm.inbox.*')">
                {{ __('Mensajes') }}
                @if ($needsReplyCount > 0)
                    <span class="ms-1.5 inline-flex items-center justify-center rounded-full bg-amber-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $needsReplyCount }}</span>
                @endif
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.message-templates.index') }}" :active="request()->routeIs('crm.message-templates.*')">
                {{ __('Mensajes Automáticos') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('crm.digital-employees.index') }}" :active="request()->routeIs('crm.digital-employees.*')">
                {{ __('Empleados Digitales') }}
            </x-responsive-nav-link>

            @can('manage', Auth::user()->currentTeam)
                <x-responsive-nav-link href="{{ route('crm.reports.index') }}" :active="request()->routeIs('crm.reports.*')">
                    {{ __('Reportes') }}
                </x-responsive-nav-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-200">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="shrink-0 me-3">
                        <img class="size-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div>
                    <div class="font-medium text-base text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                    {{ __('Perfil') }}
                </x-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                        {{ __('Tokens de API') }}
                    </x-responsive-nav-link>
                @endif

                @if (Auth::user()->is_admin)
                    <x-responsive-nav-link href="{{ route('admin.companies.create') }}" :active="request()->routeIs('admin.companies.create')">
                        {{ __('Crear Empresa Nueva (Admin)') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link href="{{ route('admin.settings.index') }}" :active="request()->routeIs('admin.settings.index')">
                        {{ __('Configuración de la Plataforma (Admin)') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}"
                                   @click.prevent="$root.submit();">
                        {{ __('Cerrar Sesión') }}
                    </x-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="border-t border-slate-200"></div>

                    <div class="block px-4 py-2 font-mono text-xs uppercase tracking-wider text-slate-400">
                        {{ __('Administrar Empresa') }}
                    </div>

                    <!-- Team Settings -->
                    <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')">
                        {{ __('Configuración de la Empresa') }}
                    </x-responsive-nav-link>

                    @can('manage', Auth::user()->currentTeam)
                        <x-responsive-nav-link href="{{ route('crm.meta-ads.index') }}" :active="request()->routeIs('crm.meta-ads.*')">
                            {{ __('Meta Ads (Lead Ads)') }}
                        </x-responsive-nav-link>
                    @endcan

                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                        <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                            {{ __('Crear Nueva Empresa') }}
                        </x-responsive-nav-link>
                    @endcan

                    <!-- Team Switcher -->
                    @if (Auth::user()->allTeams()->count() > 1)
                        <div class="border-t border-slate-200"></div>

                        <div class="block px-4 py-2 font-mono text-xs uppercase tracking-wider text-slate-400">
                            {{ __('Cambiar de Empresa') }}
                        </div>

                        @foreach (Auth::user()->allTeams() as $team)
                            <x-switchable-team :team="$team" component="responsive-nav-link" />
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>
</nav>
