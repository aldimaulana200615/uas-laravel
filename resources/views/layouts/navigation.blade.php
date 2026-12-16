<nav x-data="{ open: false }" class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-blue-900 border-b border-indigo-700 text-white shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo PerpusKu -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-extrabold text-xl tracking-tight text-white">
                        <span class="bg-amber-400 text-indigo-950 p-1.5 rounded-lg shadow">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </span>
                        <span>Perpus<span class="text-amber-400">Ku</span></span>
                    </a>
                </div>

                <!-- Navigation Links Desktop -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('*.dashboard') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                        Dashboard
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.buku.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.buku.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Buku
                        </a>
                        <a href="{{ route('admin.kategori.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.kategori.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.penerbit.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.penerbit.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Penerbit
                        </a>
                        <a href="{{ route('admin.anggota.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.anggota.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Anggota
                        </a>
                        <a href="{{ route('admin.peminjaman.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.peminjaman.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Sirkulasi Peminjaman
                        </a>
                    @else
                        <a href="{{ route('anggota.katalog') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('anggota.katalog') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Katalog Buku
                        </a>
                        <a href="{{ route('anggota.peminjaman.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('anggota.peminjaman.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                            Peminjaman Saya
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <span class="px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider rounded-full {{ Auth::user()->role === 'admin' ? 'bg-amber-400 text-indigo-950' : 'bg-emerald-400 text-emerald-950' }}">
                    {{ Auth::user()->role }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-white/20 text-sm leading-4 font-medium rounded-lg text-white bg-white/10 hover:bg-white/20 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Keluar (Log Out)
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-indigo-950 border-t border-indigo-800">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('*.dashboard') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                Dashboard
            </a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.buku.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('admin.buku.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Buku
                </a>
                <a href="{{ route('admin.kategori.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('admin.kategori.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Kategori
                </a>
                <a href="{{ route('admin.penerbit.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('admin.penerbit.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Penerbit
                </a>
                <a href="{{ route('admin.anggota.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('admin.anggota.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Anggota
                </a>
                <a href="{{ route('admin.peminjaman.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('admin.peminjaman.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Sirkulasi Peminjaman
                </a>
            @else
                <a href="{{ route('anggota.katalog') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('anggota.katalog') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Katalog Buku
                </a>
                <a href="{{ route('anggota.peminjaman.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('anggota.peminjaman.*') ? 'bg-white/15 text-amber-300 font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                    Peminjaman Saya
                </a>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-indigo-800 px-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-indigo-300">{{ Auth::user()->email }}</div>
                </div>
                <span class="px-2.5 py-0.5 text-xs font-bold uppercase rounded-full {{ Auth::user()->role === 'admin' ? 'bg-amber-400 text-indigo-950' : 'bg-emerald-400 text-emerald-950' }}">
                    {{ Auth::user()->role }}
                </span>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-indigo-100 hover:bg-white/10">
                    Profil Akun
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-3 py-2 rounded-lg text-base font-medium text-rose-300 hover:bg-white/10">
                        Keluar (Log Out)
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>