<nav x-data="{ open: false, toastMessage: '' }"
     @notify.window="toastMessage = $event.detail; setTimeout(() => toastMessage = '', 3000)"
     class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <!-- Pop-up Toast Notifikasi -->
    <div x-show="toastMessage !== ''" x-cloak x-transition
         class="fixed top-20 right-4 left-4 sm:left-auto sm:right-5 z-50 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-lg border border-slate-700">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span x-text="toastMessage"></span>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Kiri: Logo & Menu Kelas Saya -->
            <div class="flex items-center gap-6">
                <a href="{{ route('classrooms.index') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-slate-900 tracking-tight">KelasKita</span>
                </a>

                <div class="hidden sm:flex items-center">
                    <a href="{{ route('classrooms.index') }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request()->routeIs('classrooms.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900' }}">
                        Kelas Saya
                    </a>
                </div>
            </div>

            <!-- Kanan (Desktop): Dropdown Profil -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="52">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-full object-cover border border-slate-200">
                            @else
                                <span class="w-7 h-7 rounded-full {{ Auth::user()->role === 'pengajar' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }} font-bold text-xs flex items-center justify-center uppercase">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </span>
                            @endif
                            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            @if(Auth::user()->role === 'pengajar')
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-md bg-blue-100 text-blue-700">Pengajar</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-md bg-emerald-100 text-emerald-700">Murid</span>
                            @endif
                            <svg class="h-4 w-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil Saya</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Kanan (Mobile): Tombol Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" type="button" aria-label="Buka Menu"
                        class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 border border-slate-200 transition">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Dropdown Mobile (< 640px) -->
    <div x-show="open" x-cloak class="sm:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-3">
        <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
            @if(Auth::user()->avatar)
                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200">
            @else
                <span class="w-9 h-9 rounded-full {{ Auth::user()->role === 'pengajar' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }} font-bold text-xs flex items-center justify-center uppercase">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </span>
            @endif
            <div class="min-w-0">
                <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="space-y-1">
            <a href="{{ route('classrooms.index') }}"
               class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('classrooms.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50' }}">
                Kelas Saya
            </a>
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('profile.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50' }}">
                Profil Saya
            </a>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">
                Keluar
            </button>
        </form>
    </div>
</nav>