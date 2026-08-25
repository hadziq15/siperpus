 <nav x-data="{ mobileOpen: false }"
     class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80">

     {{-- Grid 3 kolom selalu aktif — mobile: hamburger | logo | (kosong),
             desktop (lg ke atas): logo | menu | profil --}}
     <div class="mx-auto grid h-16 max-w-7xl grid-cols-3 items-center px-4 sm:px-6 lg:px-8">

         {{-- Kolom kiri: hamburger (mobile) / logo (desktop) --}}
         <div class="flex items-center">
             {{-- Hamburger, hanya di bawah lg --}}
             <button @click="mobileOpen = !mobileOpen" type="button"
                 class="-ml-2 rounded-lg p-2 text-slate-600 transition-colors hover:bg-slate-100 lg:hidden"
                 aria-label="Buka menu navigasi">
                 <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round"
                         d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                 </svg>
                 <svg x-show="mobileOpen" style="display:none" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                 </svg>
             </button>

             {{-- Logo, hanya dari lg ke atas --}}
             <a href="{{ route('home') }}" class="hidden shrink-0 items-center gap-2 lg:flex">
                 <x-application-logo class="h-9 w-9 fill-current text-indigo-600" />
                 <span class="font-bold tracking-tight text-slate-800">SIPERPUS</span>
             </a>
         </div>

         {{-- Kolom tengah: logo (mobile, center) / menu navigasi (desktop) --}}
         <div class="flex items-center justify-center">
             {{-- Logo mobile --}}
             <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 lg:hidden">
                 <x-application-logo class="h-8 w-8 fill-current text-indigo-600" />
                 <span class="font-bold tracking-tight text-slate-800">SIPERPUS</span>
             </a>

             {{-- Menu navigasi desktop --}}
             <div class="hidden items-center gap-8 lg:flex">
                 <a href="{{ url('/koleksi-buku') }}"
                     class="text-sm font-medium transition-colors duration-200 {{ request()->is('koleksi-buku') ? 'text-indigo-700' : 'text-slate-600 hover:text-indigo-700' }}">
                     Koleksi Buku
                 </a>
                 @auth
                     <a href="{{ url('/riwayat') }}"
                         class="text-sm font-medium transition-colors duration-200 {{ request()->is('riwayat') ? 'text-indigo-700' : 'text-slate-600 hover:text-indigo-700' }}">
                         Riwayat
                     </a>
                 @endauth
             </div>
         </div>

         {{-- Kolom kanan: kosong di mobile (biar logo tetap center) / profil-login di desktop --}}
         <div class="flex items-center justify-end gap-2">
             @auth
                 <div class="relative hidden lg:block" x-data="{ open: false }" @click.outside="open = false">
                     <button @click="open = !open" type="button"
                         class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 sm:px-3">
                         <span
                             class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700">
                             {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                         </span>
                         <span class="hidden max-w-[10rem] truncate sm:block">{{ Auth::user()->name }}</span>
                         <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform" :class="open && 'rotate-180'"
                             viewBox="0 0 20 20" fill="currentColor">
                             <path fill-rule="evenodd"
                                 d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                 clip-rule="evenodd" />
                         </svg>
                     </button>

                     <div x-show="open" x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute right-0 z-10 mt-2 w-48 overflow-hidden rounded-lg border border-slate-200 bg-white py-1 shadow-lg"
                         style="display: none;">

                         @if (Auth::user()->role === 'admin')
                             <a href="{{ route('dashboard') }}"
                                 class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50">
                                 <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                     <path
                                         d="M3 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 12a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1v-4zM11 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V4zM11 12a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                                 </svg>
                                 Dashboard
                             </a>
                             <div class="my-1 border-t border-slate-100"></div>
                         @endif

                         <a href="{{ route('profile.edit') }}"
                             class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                             Profil
                         </a>
                         <form method="POST" action="{{ route('logout') }}">
                             @csrf
                             <button type="submit"
                                 class="block w-full px-4 py-2 text-left text-sm text-slate-700 hover:bg-slate-50">
                                 Keluar
                             </button>
                         </form>
                     </div>
                 </div>
             @else
                 <a href="{{ route('login') }}"
                     class="hidden rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-indigo-700 lg:block">
                     Login
                 </a>
                 <a href="{{ route('register') }}"
                     class="hidden rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-indigo-700 lg:block">
                     Register
                 </a>
             @endauth
         </div>
     </div>

     {{-- Panel mobile: profil di atas, menu navigasi di bawahnya --}}
     <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
         class="border-t border-slate-200 bg-white lg:hidden" style="display:none;">
         <div class="space-y-3 px-4 py-3 sm:px-6">

             @auth
                 {{-- FIX: sebelumnya "hidden lg:block" bikin blok ini tidak pernah tampil,
                         karena parent panel-nya sudah "lg:hidden". Cukup "relative" saja. --}}
                 <div class="relative" x-data="{ openProfileMobile: false }" @click.outside="openProfileMobile = false">

                     <button @click="openProfileMobile = !openProfileMobile" type="button"
                         class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 sm:px-3">

                         {{-- Avatar user --}}
                         <span
                             class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700">
                             {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                         </span>

                         {{-- Nama user --}}
                         <span class="max-w-[10rem] truncate">
                             {{ Auth::user()->name }}
                         </span>

                         {{-- Icon dropdown --}}
                         <svg class="ml-auto h-4 w-4 shrink-0 text-slate-400 transition-transform"
                             :class="openProfileMobile && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor">

                             <path fill-rule="evenodd"
                                 d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                 clip-rule="evenodd" />
                         </svg>
                     </button>

                     {{-- Dropdown profile --}}
                     <div x-show="openProfileMobile" x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="mt-1 w-full overflow-hidden rounded-lg border border-slate-200 bg-white py-1 shadow-lg"
                         style="display: none;">

                         {{-- Menu khusus admin --}}
                         @if (Auth::user()->role === 'admin')
                             <a href="{{ route('dashboard') }}"
                                 class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50">

                                 <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">

                                     <path
                                         d="M3 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 12a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1v-4zM11 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V4zM11 12a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                                 </svg>

                                 Dashboard
                             </a>

                             <div class="my-1 border-t border-slate-100"></div>
                         @endif

                         {{-- Profil --}}
                         <a href="{{ route('profile.edit') }}"
                             class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                             Profil
                         </a>

                         {{-- Logout --}}
                         <form method="POST" action="{{ route('logout') }}">
                             @csrf

                             <button type="submit"
                                 class="block w-full px-4 py-2 text-left text-sm text-slate-700 hover:bg-slate-50">
                                 Keluar
                             </button>
                         </form>
                     </div>
                 </div>

                 <div class="border-t border-slate-100"></div>
             @endauth

             {{-- Menu navigasi --}}
             <div class="space-y-1">
                 <a href="{{ url('/koleksi-buku') }}" @click="mobileOpen = false"
                     class="block rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('koleksi-buku') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                     Koleksi Buku
                 </a>
                 @auth
                     <a href="{{ url('/riwayat') }}" @click="mobileOpen = false"
                         class="block rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('riwayat') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                         Riwayat
                     </a>
                 @endauth
             </div>

             @guest
                 <a href="{{ route('login') }}" @click="mobileOpen = false"
                     class="block rounded-lg bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700">
                     Login
                 </a>

                 <a href="{{ route('register') }}" @click="mobileOpen = false"
                     class="block rounded-lg bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700">
                     Register
                 </a>
             @endguest
         </div>
     </div>
 </nav>
